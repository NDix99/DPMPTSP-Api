# Frontend Integration Guide - CMS DPMPTSP

## Overview

Panduan lengkap untuk mengintegrasikan CMS Backend DPMPTSP dengan berbagai frontend framework.

---

## 🎯 Base Configuration

### API Base URL
```javascript
const API_BASE_URL = 'http://localhost:8000/api';
const CMS_BASE_URL = `${API_BASE_URL}/cms`;
const CMS_ADMIN_URL = `${API_BASE_URL}/cms/admin`;
```

### Authentication Headers
```javascript
const getAuthHeaders = (token) => ({
  'Authorization': `Bearer ${token}`,
  'Content-Type': 'application/json'
});
```

---

## 📱 React Integration

### 1. Setup Axios
```bash
npm install axios
```

```javascript
// src/services/api.js
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json'
  }
});

// Add token to requests
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
```

### 2. CMS Service
```javascript
// src/services/cmsService.js
import api from './api';

export const cmsService = {
  // Public endpoints
  getHomepage: () => api.get('/cms/homepage'),
  getNews: (page = 1) => api.get(`/cms/news?page=${page}`),
  getNewsDetail: (slug) => api.get(`/cms/news/${slug}`),
  getServices: () => api.get('/cms/service-categories-list'),
  getServiceDetail: (slug) => api.get(`/cms/service/${slug}`),
  search: (query) => api.get(`/cms/search?q=${query}`),
  submitContact: (data) => api.post('/cms/contact-messages', data),
  
  // Admin endpoints
  getDashboardStats: () => api.get('/cms/admin/statistics/dashboard'),
  createNews: (data) => api.post('/cms/admin/news', data),
  updateNews: (id, data) => api.put(`/cms/admin/news/${id}`, data),
  deleteNews: (id) => api.delete(`/cms/admin/news/${id}`),
  uploadImage: (file, folder) => {
    const formData = new FormData();
    formData.append('image', file);
    formData.append('folder', folder);
    return api.post('/cms/admin/upload/image', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
  }
};
```

### 3. React Components

#### Homepage Component
```jsx
// src/pages/Homepage.jsx
import { useState, useEffect } from 'react';
import { cmsService } from '../services/cmsService';

export default function Homepage() {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    loadHomepage();
  }, []);

  const loadHomepage = async () => {
    try {
      const response = await cmsService.getHomepage();
      setData(response.data);
    } catch (error) {
      console.error('Error loading homepage:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) return <div>Loading...</div>;

  return (
    <div>
      {/* Heroes */}
      <section className="heroes">
        {data.heroes.map(hero => (
          <div key={hero.id} className="hero-item">
            <h1>{hero.title}</h1>
            <p>{hero.subtitle}</p>
            <img src={hero.image} alt={hero.title} />
          </div>
        ))}
      </section>

      {/* Features */}
      <section className="features">
        {data.features.map(feature => (
          <div key={feature.id} className="feature-item">
            <i className={feature.icon}></i>
            <h3>{feature.title}</h3>
            <p>{feature.description}</p>
          </div>
        ))}
      </section>

      {/* Stats */}
      <section className="stats">
        {data.stats.map(stat => (
          <div key={stat.id} className="stat-item">
            <h2>{stat.value}{stat.suffix}</h2>
            <p>{stat.label}</p>
          </div>
        ))}
      </section>

      {/* Latest News */}
      <section className="news">
        <h2>Berita Terbaru</h2>
        {data.latest_news.map(news => (
          <article key={news.id}>
            <img src={news.featured_image} alt={news.title} />
            <h3>{news.title}</h3>
            <p>{news.excerpt}</p>
            <a href={`/news/${news.slug}`}>Baca Selengkapnya</a>
          </article>
        ))}
      </section>
    </div>
  );
}
```

#### News List Component
```jsx
// src/pages/NewsList.jsx
import { useState, useEffect } from 'react';
import { cmsService } from '../services/cmsService';

export default function NewsList() {
  const [news, setNews] = useState([]);
  const [page, setPage] = useState(1);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    loadNews();
  }, [page]);

  const loadNews = async () => {
    try {
      const response = await cmsService.getNews(page);
      setNews(response.data.data);
    } catch (error) {
      console.error('Error loading news:', error);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="news-list">
      <h1>Berita</h1>
      {loading ? (
        <div>Loading...</div>
      ) : (
        <>
          <div className="news-grid">
            {news.map(item => (
              <article key={item.id} className="news-card">
                <img src={item.featured_image} alt={item.title} />
                <div className="news-content">
                  <span className="category">{item.category.name}</span>
                  <h2>{item.title}</h2>
                  <p>{item.excerpt}</p>
                  <div className="meta">
                    <span>{item.author}</span>
                    <span>{new Date(item.published_at).toLocaleDateString()}</span>
                  </div>
                  <a href={`/news/${item.slug}`}>Baca Selengkapnya →</a>
                </div>
              </article>
            ))}
          </div>
          
          <div className="pagination">
            <button onClick={() => setPage(p => p - 1)} disabled={page === 1}>
              Previous
            </button>
            <span>Page {page}</span>
            <button onClick={() => setPage(p => p + 1)}>
              Next
            </button>
          </div>
        </>
      )}
    </div>
  );
}
```

#### Admin Dashboard Component
```jsx
// src/pages/admin/Dashboard.jsx
import { useState, useEffect } from 'react';
import { cmsService } from '../../services/cmsService';

export default function AdminDashboard() {
  const [stats, setStats] = useState(null);

  useEffect(() => {
    loadStats();
  }, []);

  const loadStats = async () => {
    try {
      const response = await cmsService.getDashboardStats();
      setStats(response.data);
    } catch (error) {
      console.error('Error loading stats:', error);
    }
  };

  if (!stats) return <div>Loading...</div>;

  return (
    <div className="admin-dashboard">
      <h1>Dashboard CMS</h1>
      
      <div className="stats-grid">
        <div className="stat-card">
          <h3>Total Berita</h3>
          <p className="stat-value">{stats.total_news}</p>
        </div>
        <div className="stat-card">
          <h3>Berita Published</h3>
          <p className="stat-value">{stats.published_news}</p>
        </div>
        <div className="stat-card">
          <h3>Pesan Masuk</h3>
          <p className="stat-value">{stats.total_messages}</p>
        </div>
        <div className="stat-card">
          <h3>Pesan Belum Dibaca</h3>
          <p className="stat-value">{stats.unread_messages}</p>
        </div>
      </div>

      <div className="recent-section">
        <h2>Berita Terbaru</h2>
        <table>
          <thead>
            <tr>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Status</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            {stats.recent_news.map(news => (
              <tr key={news.id}>
                <td>{news.title}</td>
                <td>{news.category.name}</td>
                <td>{news.is_published ? 'Published' : 'Draft'}</td>
                <td>{new Date(news.created_at).toLocaleDateString()}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
```

---

## 🎨 Vue.js Integration

### 1. Setup
```bash
npm install axios
```

### 2. API Service
```javascript
// src/services/api.js
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api'
});

api.interceptors.request.use(config => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
```

### 3. Vue Component
```vue
<!-- src/views/Homepage.vue -->
<template>
  <div class="homepage">
    <section v-if="loading">Loading...</section>
    
    <section v-else>
      <!-- Heroes -->
      <div class="heroes">
        <div v-for="hero in data.heroes" :key="hero.id" class="hero">
          <h1>{{ hero.title }}</h1>
          <p>{{ hero.subtitle }}</p>
        </div>
      </div>

      <!-- Features -->
      <div class="features">
        <div v-for="feature in data.features" :key="feature.id" class="feature">
          <h3>{{ feature.title }}</h3>
          <p>{{ feature.description }}</p>
        </div>
      </div>

      <!-- Stats -->
      <div class="stats">
        <div v-for="stat in data.stats" :key="stat.id" class="stat">
          <h2>{{ stat.value }}{{ stat.suffix }}</h2>
          <p>{{ stat.label }}</p>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import api from '@/services/api';

export default {
  name: 'Homepage',
  data() {
    return {
      data: null,
      loading: true
    };
  },
  async mounted() {
    await this.loadHomepage();
  },
  methods: {
    async loadHomepage() {
      try {
        const response = await api.get('/cms/homepage');
        this.data = response.data;
      } catch (error) {
        console.error('Error:', error);
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>
```

---

## ⚡ Next.js Integration

### 1. API Routes
```javascript
// lib/api.js
const API_BASE = 'http://localhost:8000/api';

export async function getHomepage() {
  const res = await fetch(`${API_BASE}/cms/homepage`);
  return res.json();
}

export async function getNews(page = 1) {
  const res = await fetch(`${API_BASE}/cms/news?page=${page}`);
  return res.json();
}

export async function getNewsDetail(slug) {
  const res = await fetch(`${API_BASE}/cms/news/${slug}`);
  return res.json();
}
```

### 2. Server-Side Rendering
```jsx
// pages/index.js
import { getHomepage } from '../lib/api';

export default function Home({ data }) {
  return (
    <div>
      <section className="heroes">
        {data.heroes.map(hero => (
          <div key={hero.id}>
            <h1>{hero.title}</h1>
            <p>{hero.subtitle}</p>
          </div>
        ))}
      </section>

      <section className="features">
        {data.features.map(feature => (
          <div key={feature.id}>
            <h3>{feature.title}</h3>
            <p>{feature.description}</p>
          </div>
        ))}
      </section>
    </div>
  );
}

export async function getServerSideProps() {
  const data = await getHomepage();
  return { props: { data } };
}
```

### 3. Dynamic Routes
```jsx
// pages/news/[slug].js
import { getNewsDetail } from '../../lib/api';

export default function NewsDetail({ news }) {
  return (
    <article>
      <img src={news.featured_image} alt={news.title} />
      <h1>{news.title}</h1>
      <div className="meta">
        <span>{news.category.name}</span>
        <span>{news.author}</span>
        <span>{new Date(news.published_at).toLocaleDateString()}</span>
      </div>
      <div dangerouslySetInnerHTML={{ __html: news.content }} />
    </article>
  );
}

export async function getServerSideProps({ params }) {
  const news = await getNewsDetail(params.slug);
  return { props: { news } };
}
```

---

## 🔍 Search Implementation

```javascript
// Search Component
import { useState } from 'react';
import { cmsService } from '../services/cmsService';

export default function Search() {
  const [query, setQuery] = useState('');
  const [results, setResults] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleSearch = async (e) => {
    e.preventDefault();
    if (!query.trim()) return;

    setLoading(true);
    try {
      const response = await cmsService.search(query);
      setResults(response.data);
    } catch (error) {
      console.error('Search error:', error);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="search">
      <form onSubmit={handleSearch}>
        <input
          type="text"
          value={query}
          onChange={(e) => setQuery(e.target.value)}
          placeholder="Cari berita atau layanan..."
        />
        <button type="submit">Cari</button>
      </form>

      {loading && <div>Searching...</div>}

      {results && (
        <div className="results">
          <h2>Hasil Pencarian</h2>
          
          {results.news.length > 0 && (
            <section>
              <h3>Berita</h3>
              {results.news.map(news => (
                <div key={news.id}>
                  <h4>{news.title}</h4>
                  <p>{news.excerpt}</p>
                </div>
              ))}
            </section>
          )}

          {results.services.length > 0 && (
            <section>
              <h3>Layanan</h3>
              {results.services.map(service => (
                <div key={service.id}>
                  <h4>{service.title}</h4>
                  <p>{service.description}</p>
                </div>
              ))}
            </section>
          )}
        </div>
      )}
    </div>
  );
}
```

---

## 📤 Image Upload Component

```jsx
import { useState } from 'react';
import { cmsService } from '../services/cmsService';

export default function ImageUpload({ onUploadSuccess, folder = 'news' }) {
  const [uploading, setUploading] = useState(false);
  const [preview, setPreview] = useState(null);

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setPreview(URL.createObjectURL(file));
    }
  };

  const handleUpload = async (e) => {
    const file = e.target.files[0];
    if (!file) return;

    setUploading(true);
    try {
      const response = await cmsService.uploadImage(file, folder);
      onUploadSuccess(response.data.path);
      alert('Upload berhasil!');
    } catch (error) {
      console.error('Upload error:', error);
      alert('Upload gagal!');
    } finally {
      setUploading(false);
    }
  };

  return (
    <div className="image-upload">
      <input
        type="file"
        accept="image/*"
        onChange={handleUpload}
        disabled={uploading}
      />
      {uploading && <div>Uploading...</div>}
      {preview && <img src={preview} alt="Preview" style={{ maxWidth: '200px' }} />}
    </div>
  );
}
```

---

## 🎯 Best Practices

### 1. Error Handling
```javascript
try {
  const response = await cmsService.getNews();
  setData(response.data);
} catch (error) {
  if (error.response) {
    // Server responded with error
    console.error('Server error:', error.response.data);
  } else if (error.request) {
    // No response received
    console.error('Network error');
  } else {
    console.error('Error:', error.message);
  }
}
```

### 2. Loading States
```jsx
const [loading, setLoading] = useState(true);
const [error, setError] = useState(null);

if (loading) return <LoadingSpinner />;
if (error) return <ErrorMessage error={error} />;
return <Content data={data} />;
```

### 3. Caching
```javascript
// Use React Query or SWR
import useSWR from 'swr';

function Homepage() {
  const { data, error } = useSWR('/cms/homepage', cmsService.getHomepage);
  
  if (error) return <div>Error loading data</div>;
  if (!data) return <div>Loading...</div>;
  
  return <div>{/* Render data */}</div>;
}
```

---

## 📱 Mobile App Integration (React Native)

```javascript
// services/api.js
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://your-api-domain.com/api'
});

export const cmsService = {
  getHomepage: () => api.get('/cms/homepage'),
  getNews: (page) => api.get(`/cms/news?page=${page}`),
  // ... other methods
};

// Component
import { useEffect, useState } from 'react';
import { View, Text, FlatList, Image } from 'react-native';
import { cmsService } from './services/api';

export default function Homepage() {
  const [data, setData] = useState(null);

  useEffect(() => {
    loadData();
  }, []);

  const loadData = async () => {
    const response = await cmsService.getHomepage();
    setData(response.data);
  };

  return (
    <View>
      <FlatList
        data={data?.heroes}
        renderItem={({ item }) => (
          <View>
            <Image source={{ uri: item.image }} />
            <Text>{item.title}</Text>
          </View>
        )}
      />
    </View>
  );
}
```

---

## 🔐 Authentication Flow

```javascript
// Login
const login = async (email, password) => {
  const response = await api.post('/login', { email, password });
  const { token, user } = response.data;
  
  localStorage.setItem('token', token);
  localStorage.setItem('user', JSON.stringify(user));
  
  return { token, user };
};

// Logout
const logout = () => {
  localStorage.removeItem('token');
  localStorage.removeItem('user');
};

// Check auth
const isAuthenticated = () => {
  return !!localStorage.getItem('token');
};

// Protected route
function ProtectedRoute({ children }) {
  if (!isAuthenticated()) {
    return <Navigate to="/login" />;
  }
  return children;
}
```

---

## 📊 Performance Tips

1. **Lazy Loading**: Load images lazily
2. **Pagination**: Implement infinite scroll
3. **Caching**: Use React Query or SWR
4. **Code Splitting**: Split routes
5. **Image Optimization**: Use WebP format
6. **CDN**: Serve static assets from CDN

---

## 🎉 Ready to Build!

Backend CMS sudah siap, tinggal integrasikan dengan frontend pilihan Anda!

**Happy Coding! 🚀**
