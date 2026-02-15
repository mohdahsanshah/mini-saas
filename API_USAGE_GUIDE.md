# Complete API Structure & Usage Guide

## Base URL
```
http://localhost:8000/api
```

## Authentication
All authenticated endpoints require:
```
Header: Authorization: Bearer {token}
```

---

## 1. PUBLIC ENDPOINTS

### Register Company
```
POST /api/company/register
Content-Type: application/json

{
  "company_name": "Acme Corp",
  "company_email": "company@acme.com",
  "admin_name": "John Doe",
  "admin_email": "john@acme.com",
  "admin_password": "password123"
}

Response (201):
{
  "success": true,
  "message": "Company Registered successfully",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### Login
```
POST /api/login
Content-Type: application/json

{
  "user_email": "john@acme.com",
  "user_password": "password123"
}

Response (200):
{
  "success": true,
  "message": "Login successfully",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

---

## 2. AUTHENTICATED ENDPOINTS

### List Plans
```
GET /api/plans
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "message": "Plans fetched successfully",
  "data": [
    {
      "id": 1,
      "name": "Basic",
      "price": "9.99",
      "duration_days": 30
    },
    {
      "id": 2,
      "name": "Pro",
      "price": "29.99",
      "duration_days": 30
    }
  ]
}
```

### Subscribe to Plan (Admin Only)
```
POST /api/subscribe
Authorization: Bearer {token}
Content-Type: application/json

{
  "plan_id": 1
}

Response (201):
{
  "success": true,
  "message": "Subscription created successfully",
  "data": {
    "subscription_id": 1,
    "company_id": 1,
    "plan_id": 1,
    "start_date": "2026-02-15T10:30:00",
    "end_date": "2026-03-17T10:30:00",
    "status": "active"
  }
}
```

### Get Features
```
GET /api/features
Authorization: Bearer {token}

Response (200) - Active Subscription:
{
  "success": true,
  "message": "Features fetched successfully",
  "features": [
    "user_management",
    "reports",
    "analytics"
  ]
}

Response (403) - Expired Subscription:
{
  "success": false,
  "error": "Subscription expired",
  "features": []
}
```

### List Company Users (Admin & Manager)
```
GET /api/company/users
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "message": "users fetched successfully",
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@acme.com",
      "role": "admin"
    },
    {
      "id": 2,
      "name": "Jane Smith",
      "email": "jane@acme.com",
      "role": "manager"
    }
  ]
}
```

### Create New User (Admin Only)
```
POST /api/company/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Bob Wilson",
  "email": "bob@acme.com",
  "password": "secure123",
  "role": "staff"
}

Response (201):
{
  "success": true,
  "message": "user created successfully",
  "data": {
    "id": 3,
    "name": "Bob Wilson",
    "email": "bob@acme.com",
    "role": "staff",
    "company_id": 1
  }
}
```

---

## Error Responses

### 401 Unauthorized (Invalid/Missing Token)
```json
{
  "message": "Unauthenticated"
}
```

### 403 Forbidden (Insufficient Role)
```json
{
  "success": false,
  "message": "Unauthorized access"
}
```

### 404 Not Found (Plan/Resource Not Found)
```json
{
  "success": false,
  "message": "Something went wrong",
  "error": "..."
}
```

### 400 Bad Request (Validation Failed)
```json
{
  "success": false,
  "message": "Something went wrong",
  "error": "..."
}
```

---

## Database Requirements

### Plans Table (Must Have Sample Data)
```sql
INSERT INTO plans (name, price, duration_days, created_at, updated_at) VALUES
('Basic', 9.99, 30, NOW(), NOW()),
('Pro', 29.99, 30, NOW(), NOW()),
('Enterprise', 99.99, 365, NOW(), NOW());
```

---

## Middleware & Authorization

| Endpoint | Middleware | Role Required |
|----------|-----------|---|
| GET /api/plans | auth:sanctum | None |
| POST /api/subscribe | auth:sanctum, role:admin | Admin |
| GET /api/features | auth:sanctum | None |
| GET /api/company/users | auth:sanctum, role:admin,manager | Admin or Manager |
| POST /api/company/users | auth:sanctum, role:admin | Admin |

---

## Key Implementation Notes

1. **Subscription Logic**: When a user subscribes, the subscription automatically sets:
   - start_date = current date/time
   - end_date = start_date + plan.duration_days
   - status = 'active'

2. **Feature Access**: Features are only accessible with an active subscription. The system automatically checks if end_date has passed and marks subscription as expired.

3. **Role System**:
   - **Admin**: Full access to all features
   - **Manager**: Can only view users (read-only)
   - **Staff**: Limited access, cannot manage users

4. **Error Handling**: All endpoints return consistent JSON format with success flag and appropriate HTTP status codes.
