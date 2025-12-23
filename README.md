# Lead Management System

A full-stack Lead Management System with Laravel API and Node.js CRM microservice integration.

## Table of Contents
- [Setup Instructions](#setup-instructions)
  - [Prerequisites](#prerequisites)
  - [Backend (Laravel) Setup](#backend-laravel-setup)
  - [CRM Microservice (Node.js) Setup](#crm-microservice-nodejs-setup)
- [API Documentation](#api-documentation)
  - [Authentication](#authentication)
  - [Leads](#leads)
  - [CRM Integration](#crm-integration)

## Setup Instructions

### Prerequisites
- PHP >= 8.1
- Composer
- Node.js >= 16.x
- MySQL >= 5.7
- XAMPP/WAMP (for local development)

### Backend (Laravel) Setup

1. Navigate to the Laravel project directory:
   ```bash
   cd laravel-api
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Copy the environment file:
   ```bash
   cp .env.example .env
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Configure your database in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lead_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Run migrations and seed the database:
   ```bash
   php artisan migrate --seed
   ```

7. Generate encryption keys for Sanctum:
   ```bash
   php artisan passport:install
   ```

8. Start the Laravel development server:
   ```bash
   php artisan serve
   ```

### CRM Microservice (Node.js) Setup

1. Navigate to the CRM service directory:
   ```bash
   cd crm-service
   ```

2. Install Node.js dependencies:
   ```bash
   npm install
   ```

3. Start the CRM service:
   ```bash
   npm start
   ```
   The service will be available at `http://localhost:3000`

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
All endpoints except `/login` and `/refresh-token` require authentication via Bearer token.

#### Token Details
- **Access Token**: Valid for 24 hours
- **Refresh Token**: Valid for 7 days
- **Token Type**: Bearer

Include the access token in the `Authorization` header for protected endpoints:
```
Authorization: Bearer your_access_token_here
```

#### Login
```http
POST /login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "yourpassword"
}
```

Response:
```json
{
    "status": true,
    "access_token": "your_access_token_here",
    "refresh_token": "your_refresh_token_here",
    "token_type": "Bearer",
    "expires_in": 86400
}
```

#### Refresh Token
When your access token expires, you can get a new one using the refresh token:

```http
POST /refresh-token
Content-Type: application/json

{
    "refresh_token": "your_refresh_token_here"
}
```

Response:
```json
{
    "status": true,
    "access_token": "new_access_token_here",
    "refresh_token": "new_refresh_token_here",
    "token_type": "Bearer",
    "expires_in": 86400
}
```

Note: The refresh token will be invalidated after use, and a new one will be provided.

#### Logout
```http
POST /logout
Authorization: Bearer your_token_here
```

### Leads

#### Get All Leads
```http
GET /leads
Authorization: Bearer your_token_here
```

Query Parameters:
- `search` (optional): Search by name or email
- `source` (optional): Filter by lead source
- `page` (optional): Pagination page number

#### Create Lead
```http
POST /leads
Authorization: Bearer your_token_here
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "source": "website",
    "message": "Interested in your product"
}
```

#### Get Single Lead
```http
GET /leads/{id}
Authorization: Bearer your_token_here
```

### CRM Integration

Leads are automatically sent to the CRM microservice via a background job. The system will:
1. Queue the lead for processing
2. Attempt to send to CRM up to 3 times on failure
3. Log all CRM interactions in the `crm_logs` table

#### CRM Endpoint
```
POST http://localhost:3000/api/crm-leads
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "source": "website",
    "message": "Interested in your product"
}
```

## Environment Variables

### Laravel (laravel-api/.env)
```env
APP_NAME="Lead Management"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lead_management
DB_USERNAME=root
DB_PASSWORD=

CRM_SERVICE_URL=http://localhost:3000
```

### Node.js (crm-service/.env)
```env
PORT=3000
NODE_ENV=development
```

## Queue Processing

To process queued jobs (sending leads to CRM), run:

```bash
cd laravel-api
php artisan queue:work
```

## Testing

Run Laravel tests:
```bash
cd laravel-api
php artisan test
```

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
