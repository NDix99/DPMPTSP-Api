# 9. Frontend Integration

## Overview Frontend Integration

Laravel API Starter Kit dirancang untuk dapat diintegrasikan dengan berbagai jenis frontend framework. Dokumentasi ini menjelaskan cara mengintegrasikan API dengan React, Vue.js, Next.js, Svelte, dan framework frontend lainnya.

## CORS Configuration

### Backend CORS Setup

CORS sudah dikonfigurasi dalam starter kit untuk mendukung berbagai frontend development server:

**File**: `config/sanctum.php`
```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
    '%s%s',
    'localhost,localhost:3000,localhost:3001,localhost:5173,localhost:4173,127.0.0.1,127.0.0.1:8000,::1',
    Sanctum::currentApplicationUrlWithPort(),
))),
```

**File**: `app/Http/Middleware/Cors.php`
```php
public function handle(Request $request, Closure $next)
{
    $response = $next($request);

    $response->headers->set('Access-Control-Allow-Origin', '*');
    $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

    if ($request->getMethod() === 'OPTIONS') {
        $response->setStatusCode(200);
    }

    return $response;
}
```

## React.js Integration

### 1. Setup Axios

```bash
npm install axios
```

**File**: `src/services/api.js`
```javascript
import axios from 'axios';

const API_BASE_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api';

// Create axios instance
const api = axios.create({
    baseURL: API_BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Request interceptor to add auth token
api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor to handle errors
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            // Token expired or invalid
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

export default api;
```

### 2. Authentication Service

**File**: `src/services/authService.js`
```javascript
import api from './api';

class AuthService {
    async register(userData) {
        try {
            const response = await api.post('/register', userData);
            const { user, token } = response.data;
            
            this.setAuthData(user, token);
            return { success: true, user, token };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    async login(email, password) {
        try {
            const response = await api.post('/login', { email, password });
            const { user, token } = response.data;
            
            this.setAuthData(user, token);
            return { success: true, user, token };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    async logout() {
        try {
            await api.post('/logout');
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            this.clearAuthData();
        }
    }

    async getCurrentUser() {
        try {
            const response = await api.get('/user');
            return { success: true, user: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    setAuthData(user, token) {
        localStorage.setItem('token', token);
        localStorage.setItem('user', JSON.stringify(user));
    }

    clearAuthData() {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
    }

    getToken() {
        return localStorage.getItem('token');
    }

    getUser() {
        const user = localStorage.getItem('user');
        return user ? JSON.parse(user) : null;
    }

    isAuthenticated() {
        return !!this.getToken();
    }

    isAdmin() {
        const user = this.getUser();
        return user?.role === 'admin';
    }
}

export default new AuthService();
```

### 3. React Auth Hook

**File**: `src/hooks/useAuth.js`
```javascript
import { useState, useEffect, createContext, useContext } from 'react';
import authService from '../services/authService';

const AuthContext = createContext();

export const useAuth = () => {
    const context = useContext(AuthContext);
    if (!context) {
        throw new Error('useAuth must be used within an AuthProvider');
    }
    return context;
};

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        initializeAuth();
    }, []);

    const initializeAuth = async () => {
        const token = authService.getToken();
        if (token) {
            const result = await authService.getCurrentUser();
            if (result.success) {
                setUser(result.user);
            } else {
                authService.clearAuthData();
            }
        }
        setLoading(false);
    };

    const login = async (email, password) => {
        const result = await authService.login(email, password);
        if (result.success) {
            setUser(result.user);
        }
        return result;
    };

    const register = async (userData) => {
        const result = await authService.register(userData);
        if (result.success) {
            setUser(result.user);
        }
        return result;
    };

    const logout = async () => {
        await authService.logout();
        setUser(null);
    };

    const updateUser = (updatedUser) => {
        setUser(updatedUser);
        localStorage.setItem('user', JSON.stringify(updatedUser));
    };

    const value = {
        user,
        loading,
        login,
        register,
        logout,
        updateUser,
        isAuthenticated: !!user,
        isAdmin: user?.role === 'admin',
    };

    return (
        <AuthContext.Provider value={value}>
            {children}
        </AuthContext.Provider>
    );
};
```

### 4. React Components

**File**: `src/components/LoginForm.jsx`
```jsx
import React, { useState } from 'react';
import { useAuth } from '../hooks/useAuth';
import { useNavigate } from 'react-router-dom';

const LoginForm = () => {
    const [formData, setFormData] = useState({
        email: '',
        password: ''
    });
    const [errors, setErrors] = useState({});
    const [loading, setLoading] = useState(false);
    
    const { login } = useAuth();
    const navigate = useNavigate();

    const handleChange = (e) => {
        setFormData({
            ...formData,
            [e.target.name]: e.target.value
        });
        // Clear error when user starts typing
        if (errors[e.target.name]) {
            setErrors({
                ...errors,
                [e.target.name]: null
            });
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setErrors({});

        const result = await login(formData.email, formData.password);
        
        if (result.success) {
            navigate('/dashboard');
        } else {
            if (result.error.errors) {
                setErrors(result.error.errors);
            } else {
                setErrors({ general: result.error.message });
            }
        }
        
        setLoading(false);
    };

    return (
        <div className="login-form">
            <h2>Login</h2>
            
            {errors.general && (
                <div className="alert alert-error">
                    {errors.general}
                </div>
            )}

            <form onSubmit={handleSubmit}>
                <div className="form-group">
                    <label htmlFor="email">Email:</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value={formData.email}
                        onChange={handleChange}
                        required
                        className={errors.email ? 'error' : ''}
                    />
                    {errors.email && (
                        <span className="error-text">{errors.email[0]}</span>
                    )}
                </div>

                <div className="form-group">
                    <label htmlFor="password">Password:</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        value={formData.password}
                        onChange={handleChange}
                        required
                        className={errors.password ? 'error' : ''}
                    />
                    {errors.password && (
                        <span className="error-text">{errors.password[0]}</span>
                    )}
                </div>

                <button type="submit" disabled={loading}>
                    {loading ? 'Logging in...' : 'Login'}
                </button>
            </form>
        </div>
    );
};

export default LoginForm;
```

**File**: `src/components/ProtectedRoute.jsx`
```jsx
import React from 'react';
import { Navigate } from 'react-router-dom';
import { useAuth } from '../hooks/useAuth';

const ProtectedRoute = ({ children, adminOnly = false }) => {
    const { user, loading, isAuthenticated, isAdmin } = useAuth();

    if (loading) {
        return <div>Loading...</div>;
    }

    if (!isAuthenticated) {
        return <Navigate to="/login" replace />;
    }

    if (adminOnly && !isAdmin) {
        return <Navigate to="/unauthorized" replace />;
    }

    return children;
};

export default ProtectedRoute;
```

## Vue.js Integration

### 1. Setup Axios

```bash
npm install axios
```

**File**: `src/services/api.js`
```javascript
import axios from 'axios';

const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

const api = axios.create({
    baseURL: API_BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Request interceptor
api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => Promise.reject(error)
);

// Response interceptor
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

export default api;
```

### 2. Vue Composable

**File**: `src/composables/useAuth.js`
```javascript
import { ref, computed } from 'vue';
import api from '../services/api';

const user = ref(null);
const loading = ref(false);

export function useAuth() {
    const isAuthenticated = computed(() => !!user.value);
    const isAdmin = computed(() => user.value?.role === 'admin');

    const login = async (credentials) => {
        loading.value = true;
        try {
            const response = await api.post('/login', credentials);
            const { user: userData, token } = response.data;
            
            user.value = userData;
            localStorage.setItem('token', token);
            localStorage.setItem('user', JSON.stringify(userData));
            
            return { success: true, user: userData };
        } catch (error) {
            return { success: false, error: error.response.data };
        } finally {
            loading.value = false;
        }
    };

    const logout = async () => {
        try {
            await api.post('/logout');
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            user.value = null;
            localStorage.removeItem('token');
            localStorage.removeItem('user');
        }
    };

    const getCurrentUser = async () => {
        try {
            const response = await api.get('/user');
            user.value = response.data;
            localStorage.setItem('user', JSON.stringify(response.data));
            return response.data;
        } catch (error) {
            user.value = null;
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            throw error;
        }
    };

    const initializeAuth = async () => {
        const token = localStorage.getItem('token');
        if (token) {
            try {
                await getCurrentUser();
            } catch (error) {
                console.error('Failed to initialize auth:', error);
            }
        }
    };

    return {
        user: computed(() => user.value),
        loading: computed(() => loading.value),
        isAuthenticated,
        isAdmin,
        login,
        logout,
        getCurrentUser,
        initializeAuth,
    };
}
```

### 3. Vue Components

**File**: `src/components/LoginForm.vue`
```vue
<template>
  <div class="login-form">
    <h2>Login</h2>
    
    <div v-if="error" class="alert alert-error">
      {{ error }}
    </div>

    <form @submit.prevent="handleLogin">
      <div class="form-group">
        <label for="email">Email:</label>
        <input
          id="email"
          v-model="form.email"
          type="email"
          required
          :class="{ error: errors.email }"
        />
        <span v-if="errors.email" class="error-text">
          {{ errors.email[0] }}
        </span>
      </div>

      <div class="form-group">
        <label for="password">Password:</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          required
          :class="{ error: errors.password }"
        />
        <span v-if="errors.password" class="error-text">
          {{ errors.password[0] }}
        </span>
      </div>

      <button type="submit" :disabled="loading">
        {{ loading ? 'Logging in...' : 'Login' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';

const router = useRouter();
const { login, loading } = useAuth();

const form = reactive({
  email: '',
  password: ''
});

const errors = ref({});
const error = ref('');

const handleLogin = async () => {
  errors.value = {};
  error.value = '';

  const result = await login(form);
  
  if (result.success) {
    router.push('/dashboard');
  } else {
    if (result.error.errors) {
      errors.value = result.error.errors;
    } else {
      error.value = result.error.message;
    }
  }
};
</script>
```

## Next.js Integration

### 1. Setup

```bash
npm install axios
```

**File**: `lib/api.js`
```javascript
import axios from 'axios';

const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

const api = axios.create({
    baseURL: API_BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Request interceptor
api.interceptors.request.use(
    (config) => {
        if (typeof window !== 'undefined') {
            const token = localStorage.getItem('token');
            if (token) {
                config.headers.Authorization = `Bearer ${token}`;
            }
        }
        return config;
    },
    (error) => Promise.reject(error)
);

export default api;
```

### 2. Auth Context

**File**: `contexts/AuthContext.js`
```javascript
import { createContext, useContext, useEffect, useState } from 'react';
import { useRouter } from 'next/router';
import api from '../lib/api';

const AuthContext = createContext();

export const useAuth = () => {
    const context = useContext(AuthContext);
    if (!context) {
        throw new Error('useAuth must be used within AuthProvider');
    }
    return context;
};

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);
    const router = useRouter();

    useEffect(() => {
        loadUser();
    }, []);

    const loadUser = async () => {
        const token = localStorage.getItem('token');
        if (token) {
            try {
                const response = await api.get('/user');
                setUser(response.data);
            } catch (error) {
                localStorage.removeItem('token');
                localStorage.removeItem('user');
            }
        }
        setLoading(false);
    };

    const login = async (email, password) => {
        try {
            const response = await api.post('/login', { email, password });
            const { user, token } = response.data;
            
            localStorage.setItem('token', token);
            localStorage.setItem('user', JSON.stringify(user));
            setUser(user);
            
            return { success: true };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    };

    const logout = async () => {
        try {
            await api.post('/logout');
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            setUser(null);
            router.push('/login');
        }
    };

    return (
        <AuthContext.Provider value={{
            user,
            loading,
            login,
            logout,
            isAuthenticated: !!user,
            isAdmin: user?.role === 'admin'
        }}>
            {children}
        </AuthContext.Provider>
    );
};
```

### 3. Protected Pages

**File**: `pages/dashboard.js`
```javascript
import { useEffect } from 'react';
import { useRouter } from 'next/router';
import { useAuth } from '../contexts/AuthContext';

export default function Dashboard() {
    const { user, loading, isAuthenticated } = useAuth();
    const router = useRouter();

    useEffect(() => {
        if (!loading && !isAuthenticated) {
            router.push('/login');
        }
    }, [loading, isAuthenticated, router]);

    if (loading) {
        return <div>Loading...</div>;
    }

    if (!isAuthenticated) {
        return null;
    }

    return (
        <div>
            <h1>Dashboard</h1>
            <p>Welcome, {user?.name}!</p>
        </div>
    );
}
```

## Svelte Integration

### 1. Setup

```bash
npm install axios
```

**File**: `src/lib/api.js`
```javascript
import axios from 'axios';

const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

const api = axios.create({
    baseURL: API_BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => Promise.reject(error)
);

export default api;
```

### 2. Auth Store

**File**: `src/stores/auth.js`
```javascript
import { writable } from 'svelte/store';
import api from '../lib/api';

function createAuthStore() {
    const { subscribe, set, update } = writable({
        user: null,
        loading: true,
        isAuthenticated: false
    });

    return {
        subscribe,
        
        async login(email, password) {
            try {
                const response = await api.post('/login', { email, password });
                const { user, token } = response.data;
                
                localStorage.setItem('token', token);
                localStorage.setItem('user', JSON.stringify(user));
                
                set({
                    user,
                    loading: false,
                    isAuthenticated: true
                });
                
                return { success: true };
            } catch (error) {
                return { success: false, error: error.response.data };
            }
        },

        async logout() {
            try {
                await api.post('/logout');
            } catch (error) {
                console.error('Logout error:', error);
            } finally {
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                set({
                    user: null,
                    loading: false,
                    isAuthenticated: false
                });
            }
        },

        async loadUser() {
            const token = localStorage.getItem('token');
            if (token) {
                try {
                    const response = await api.get('/user');
                    set({
                        user: response.data,
                        loading: false,
                        isAuthenticated: true
                    });
                } catch (error) {
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                    set({
                        user: null,
                        loading: false,
                        isAuthenticated: false
                    });
                }
            } else {
                set({
                    user: null,
                    loading: false,
                    isAuthenticated: false
                });
            }
        }
    };
}

export const auth = createAuthStore();
```

### 3. Svelte Components

**File**: `src/components/LoginForm.svelte`
```svelte
<script>
    import { auth } from '../stores/auth';
    import { goto } from '$app/navigation';

    let email = '';
    let password = '';
    let errors = {};
    let loading = false;

    async function handleLogin() {
        loading = true;
        errors = {};

        const result = await auth.login(email, password);
        
        if (result.success) {
            goto('/dashboard');
        } else {
            if (result.error.errors) {
                errors = result.error.errors;
            } else {
                errors.general = result.error.message;
            }
        }
        
        loading = false;
    }
</script>

<div class="login-form">
    <h2>Login</h2>
    
    {#if errors.general}
        <div class="alert alert-error">
            {errors.general}
        </div>
    {/if}

    <form on:submit|preventDefault={handleLogin}>
        <div class="form-group">
            <label for="email">Email:</label>
            <input
                id="email"
                type="email"
                bind:value={email}
                required
                class:error={errors.email}
            />
            {#if errors.email}
                <span class="error-text">{errors.email[0]}</span>
            {/if}
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input
                id="password"
                type="password"
                bind:value={password}
                required
                class:error={errors.password}
            />
            {#if errors.password}
                <span class="error-text">{errors.password[0]}</span>
            {/if}
        </div>

        <button type="submit" disabled={loading}>
            {loading ? 'Logging in...' : 'Login'}
        </button>
    </form>
</div>
```

## Mobile App Integration

### React Native Example

```javascript
// services/api.js
import AsyncStorage from '@react-native-async-storage/async-storage';

class ApiService {
    constructor() {
        this.baseURL = 'http://localhost:8000/api';
    }

    async request(endpoint, options = {}) {
        const token = await AsyncStorage.getItem('token');
        
        const config = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(token && { Authorization: `Bearer ${token}` }),
            },
            ...options,
        };

        try {
            const response = await fetch(`${this.baseURL}${endpoint}`, config);
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Request failed');
            }

            return data;
        } catch (error) {
            throw error;
        }
    }

    async login(email, password) {
        const data = await this.request('/login', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });

        await AsyncStorage.setItem('token', data.token);
        await AsyncStorage.setItem('user', JSON.stringify(data.user));

        return data;
    }

    async logout() {
        try {
            await this.request('/logout', { method: 'POST' });
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            await AsyncStorage.removeItem('token');
            await AsyncStorage.removeItem('user');
        }
    }
}

export default new ApiService();
```

## Error Handling Best Practices

### 1. Global Error Handler

```javascript
// React example
const GlobalErrorHandler = ({ children }) => {
    useEffect(() => {
        const handleUnhandledRejection = (event) => {
            console.error('Unhandled promise rejection:', event.reason);
            
            if (event.reason?.response?.status === 401) {
                // Handle authentication errors
                authService.clearAuthData();
                window.location.href = '/login';
            }
        };

        window.addEventListener('unhandledrejection', handleUnhandledRejection);
        
        return () => {
            window.removeEventListener('unhandledrejection', handleUnhandledRejection);
        };
    }, []);

    return children;
};
```

### 2. Network Error Handling

```javascript
const handleApiError = (error) => {
    if (!error.response) {
        // Network error
        return {
            message: 'Network error. Please check your connection.',
            type: 'network'
        };
    }

    const { status, data } = error.response;

    switch (status) {
        case 401:
            return {
                message: 'Please log in to continue.',
                type: 'auth'
            };
        case 403:
            return {
                message: 'You do not have permission to perform this action.',
                type: 'permission'
            };
        case 422:
            return {
                message: 'Please check your input and try again.',
                type: 'validation',
                errors: data.errors
            };
        case 500:
            return {
                message: 'Server error. Please try again later.',
                type: 'server'
            };
        default:
            return {
                message: data.message || 'An error occurred.',
                type: 'unknown'
            };
    }
};
```

## Performance Optimization

### 1. Request Caching

```javascript
// Simple cache implementation
class ApiCache {
    constructor(ttl = 5 * 60 * 1000) { // 5 minutes default
        this.cache = new Map();
        this.ttl = ttl;
    }

    get(key) {
        const item = this.cache.get(key);
        if (!item) return null;

        if (Date.now() > item.expiry) {
            this.cache.delete(key);
            return null;
        }

        return item.data;
    }

    set(key, data) {
        this.cache.set(key, {
            data,
            expiry: Date.now() + this.ttl
        });
    }

    clear() {
        this.cache.clear();
    }
}

const apiCache = new ApiCache();

// Usage in API service
async function getUsers() {
    const cacheKey = 'users';
    const cached = apiCache.get(cacheKey);
    
    if (cached) {
        return cached;
    }

    const response = await api.get('/users');
    apiCache.set(cacheKey, response.data);
    
    return response.data;
}
```

### 2. Request Debouncing

```javascript
// Debounce search requests
import { debounce } from 'lodash';

const debouncedSearch = debounce(async (query) => {
    if (query.length < 3) return;
    
    try {
        const response = await api.get(`/users?search=${query}`);
        setSearchResults(response.data.data);
    } catch (error) {
        console.error('Search error:', error);
    }
}, 300);

// Usage in component
const handleSearchChange = (e) => {
    const query = e.target.value;
    setSearchQuery(query);
    debouncedSearch(query);
};
```

## Security Considerations

### 1. Token Storage

```javascript
// Secure token storage options

// Option 1: localStorage (simple but less secure)
localStorage.setItem('token', token);

// Option 2: httpOnly cookies (more secure)
// Set cookie from backend with httpOnly flag

// Option 3: Secure storage for mobile
// React Native: @react-native-keychain/react-native-keychain
import * as Keychain from 'react-native-keychain';

await Keychain.setInternetCredentials('api_token', 'token', token);
const credentials = await Keychain.getInternetCredentials('api_token');
```

### 2. Input Sanitization

```javascript
// Sanitize user input
const sanitizeInput = (input) => {
    return input
        .replace(/[<>]/g, '') // Remove potential HTML tags
        .trim(); // Remove whitespace
};

// Validate email format
const isValidEmail = (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
};
```

## Testing Frontend Integration

### 1. API Mocking

```javascript
// Mock API responses for testing
import { rest } from 'msw';
import { setupServer } from 'msw/node';

const server = setupServer(
    rest.post('/api/login', (req, res, ctx) => {
        return res(
            ctx.json({
                user: { id: 1, name: 'Test User', email: 'test@example.com', role: 'user' },
                token: 'mock-token',
                token_type: 'Bearer'
            })
        );
    }),

    rest.get('/api/user', (req, res, ctx) => {
        const authHeader = req.headers.get('Authorization');
        if (!authHeader || !authHeader.startsWith('Bearer ')) {
            return res(ctx.status(401), ctx.json({ message: 'Unauthenticated' }));
        }

        return res(
            ctx.json({
                id: 1,
                name: 'Test User',
                email: 'test@example.com',
                role: 'user'
            })
        );
    })
);

beforeAll(() => server.listen());
afterEach(() => server.resetHandlers());
afterAll(() => server.close());
```

### 2. Integration Tests

```javascript
// React Testing Library example
import { render, screen, fireEvent, waitFor } from '@testing-library/react';
import { AuthProvider } from '../contexts/AuthContext';
import LoginForm from '../components/LoginForm';

test('user can login successfully', async () => {
    render(
        <AuthProvider>
            <LoginForm />
        </AuthProvider>
    );

    fireEvent.change(screen.getByLabelText(/email/i), {
        target: { value: 'test@example.com' }
    });
    
    fireEvent.change(screen.getByLabelText(/password/i), {
        target: { value: 'password' }
    });

    fireEvent.click(screen.getByRole('button', { name: /login/i }));

    await waitFor(() => {
        expect(screen.getByText(/welcome/i)).toBeInTheDocument();
    });
});
```

## Best Practices Summary

### 1. API Integration
- Use interceptors untuk token management
- Implement proper error handling
- Cache responses when appropriate
- Use environment variables untuk API URLs

### 2. State Management
- Centralize auth state
- Persist user data securely
- Handle loading states properly
- Implement optimistic updates

### 3. Security
- Store tokens securely
- Validate input on frontend
- Implement proper logout
- Handle token expiration

### 4. Performance
- Debounce search requests
- Implement request caching
- Use pagination untuk large datasets
- Optimize bundle size

### 5. User Experience
- Show loading indicators
- Provide clear error messages
- Implement offline handling
- Use proper form validation

Lanjutkan ke dokumentasi terakhir untuk mempelajari deployment dan production setup.