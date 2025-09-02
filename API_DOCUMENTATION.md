# 📚 API Documentation - Posts Management System

## 🔗 Base URL
```
http://localhost:8000/api
```

## 🔐 Authentication
This API uses **Laravel Sanctum** for authentication. Include the token in the Authorization header:
```
Authorization: Bearer {your-token}
```

---

## 🚀 **Authentication Endpoints**

### 1. **Login** 
**POST** `/login`

**Request Body:**
```json
{
    "email": "test@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "Test User",
        "email": "test@example.com",
        "created_at": "2025-08-18 15:54:02",
        "posts_count": 3
    },
    "token": "1|abc123def456..."
}
```

---

## 👤 **User Endpoints**

### 2. **Get Current User** 
**GET** `/user` 🔒 *Requires Authentication*

**Response:**
```json
{
    "id": 1,
    "name": "Test User",
    "email": "test@example.com",
    "created_at": "2025-08-18 15:54:02",
    "posts_count": 3
}
```

### 3. **Get All Users** 
**GET** `/users`

**Response:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com",
            "created_at": "2025-08-18 15:54:02",
            "posts_count": 3
        }
    ],
    "links": {...},
    "meta": {...}
}
```

### 4. **Get Single User** 
**GET** `/users/{id}`

**Response:**
```json
{
    "id": 1,
    "name": "Test User",
    "email": "test@example.com",
    "created_at": "2025-08-18 15:54:02",
    "posts_count": 3
}
```

---

## 📝 **Posts Endpoints**

### 5. **Get All Posts** 
**GET** `/posts`

**Response:**
```json
{
    "data": [
        {
            "id": 5,
            "title": "title 5",
            "description": "hello everyone",
            "user_id": "1",
            "user": {
                "id": 1,
                "name": "Test User",
                "email": "test@example.com",
                "created_at": "2025-08-18 15:54:02"
            },
            "created_at": "2025-08-18 16:57:42",
            "created_at_human": "23 minutes ago",
            "updated_at": "2025-08-18 17:20:29",
            "updated_at_human": "22 seconds ago"
        }
    ],
    "links": {...},
    "meta": {...}
}
```

### 6. **Get Single Post** 
**GET** `/posts/{id}`

**Response:**
```json
{
    "id": 5,
    "title": "title 5",
    "description": "hello everyone",
    "user_id": "1",
    "user": {
        "id": 1,
        "name": "Test User",
        "email": "test@example.com",
        "created_at": "2025-08-18 15:54:02"
    },
    "created_at": "2025-08-18 16:57:42",
    "created_at_human": "23 minutes ago",
    "updated_at": "2025-08-18 17:20:29",
    "updated_at_human": "22 seconds ago"
}
```

### 7. **Create Post** 🔒 *Requires Authentication*
**POST** `/posts`

**Request Body:**
```json
{
    "title": "My New Post",
    "description": "This is a detailed description of my post."
}
```

**Note:** `created_by` and `user_id` are automatically set from the authenticated user.

**Response:**
```json
{
    "status": true,
    "message": "Post created successfully",
    "data": {
        "id": 6,
        "title": "My New Post",
        "description": "This is a detailed description of my post.",
        "user_id": "1",
        "user": {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com",
            "created_at": "2025-08-18 15:54:02"
        },
        "created_at": "2025-08-18 17:30:00",
        "created_at_human": "just now",
        "updated_at": "2025-08-18 17:30:00",
        "updated_at_human": "just now"
    }
}
```

### 8. **Update Post** 🔒 *Requires Authentication*
**PUT** `/posts/{id}`

**Request Body:**
```json
{
    "title": "Updated Post Title",
    "description": "Updated description."
}
```

**Response:** Same as Create Post

### 9. **Delete Post** 🔒 *Requires Authentication*
**DELETE** `/posts/{id}`

**Response:**
```json
{
    "message": "Post deleted successfully"
}
```

### 10. **Get My Posts** 🔒 *Requires Authentication*
**GET** `/my-posts`

**Response:** Same format as Get All Posts, but filtered for authenticated user

---

## 🔧 **Example Usage with cURL**

### Login:
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"test@example.com","password":"password"}'
```

### Create Post:
```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{"title":"New Post","description":"Post description here"}'
```

---

## 🛡️ **Security Features**

- ✅ **Laravel Sanctum** authentication
- ✅ **User ownership** validation for posts
- ✅ **CSRF protection** for web routes
- ✅ **Input validation** on all endpoints
- ✅ **Foreign key constraints** in database

---

## 📊 **Database Relationships**

- **User** `hasMany` **Posts**
- **Post** `belongsTo` **User**
- Foreign key: `posts.user_id` → `users.id`

---

## 🎯 **Status Codes**

- `200` - Success
- `201` - Created
- `401` - Unauthorized
- `403` - Forbidden (not owner)
- `404` - Not Found
- `422` - Validation Error
