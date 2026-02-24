#!/bin/bash

BASE_URL="http://localhost:8000/api"

echo "🧪 DPMPTSP CMS API Testing"
echo "================================"
echo ""

# Test 1: Homepage
echo "1️⃣  Testing Homepage Endpoint..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/homepage")
if [ $response -eq 200 ]; then
    echo "   ✅ Homepage: OK"
else
    echo "   ❌ Homepage: FAILED (HTTP $response)"
fi

# Test 2: News List
echo "2️⃣  Testing News List..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/news")
if [ $response -eq 200 ]; then
    echo "   ✅ News List: OK"
else
    echo "   ❌ News List: FAILED (HTTP $response)"
fi

# Test 3: About Page
echo "3️⃣  Testing About Page..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/about")
if [ $response -eq 200 ]; then
    echo "   ✅ About Page: OK"
else
    echo "   ❌ About Page: FAILED (HTTP $response)"
fi

# Test 4: Contact Page
echo "4️⃣  Testing Contact Page..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/contact")
if [ $response -eq 200 ]; then
    echo "   ✅ Contact Page: OK"
else
    echo "   ❌ Contact Page: FAILED (HTTP $response)"
fi

# Test 5: Service Categories
echo "5️⃣  Testing Service Categories..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/service-categories-list")
if [ $response -eq 200 ]; then
    echo "   ✅ Service Categories: OK"
else
    echo "   ❌ Service Categories: FAILED (HTTP $response)"
fi

# Test 6: Gallery
echo "6️⃣  Testing Gallery..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/gallery-list")
if [ $response -eq 200 ]; then
    echo "   ✅ Gallery: OK"
else
    echo "   ❌ Gallery: FAILED (HTTP $response)"
fi

# Test 7: Active Announcements
echo "7️⃣  Testing Active Announcements..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/announcements/active")
if [ $response -eq 200 ]; then
    echo "   ✅ Active Announcements: OK"
else
    echo "   ❌ Active Announcements: FAILED (HTTP $response)"
fi

# Test 8: Search
echo "8️⃣  Testing Search..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/search?q=test")
if [ $response -eq 200 ]; then
    echo "   ✅ Search: OK"
else
    echo "   ❌ Search: FAILED (HTTP $response)"
fi

# Test 9: Heroes
echo "9️⃣  Testing Heroes..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/heroes")
if [ $response -eq 200 ]; then
    echo "   ✅ Heroes: OK"
else
    echo "   ❌ Heroes: FAILED (HTTP $response)"
fi

# Test 10: Stats
echo "🔟 Testing Stats..."
response=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/cms/stats")
if [ $response -eq 200 ]; then
    echo "   ✅ Stats: OK"
else
    echo "   ❌ Stats: FAILED (HTTP $response)"
fi

echo ""
echo "================================"
echo "✅ Public API Testing Complete!"
echo ""
echo "💡 To test admin endpoints:"
echo "   1. Login: curl -X POST $BASE_URL/login -d '{\"email\":\"admin@example.com\",\"password\":\"password\"}'"
echo "   2. Use token in Authorization header"
echo ""
