# HelloCard Backend API

**Author:** Oriane Barreau  
**Project:** DWWM Certification  
**Date:** November 2025

## 🎯 Overview

Professional PHP backend API for HelloCard business card generator.  
Implements MVC architecture with RESTful API design.

## 🏗️ Architecture

```
backend/
├── index.php                  # Entry point
├── .htaccess                  # URL rewriting & security
├── .env                       # Configuration (create from .env.example)
├── config/
│   ├── Database.php          # Singleton DB connection
│   ├── SessionConfig.php     # Secure session management
│   ├── Cors.php              # CORS headers
│   └── Router.php            # API routing
├── controllers/
│   ├── AuthController.php    # Authentication logic
│   └── CardController.php    # Business card CRUD
├── models/
│   ├── User.php              # User data access
│   └── Card.php              # Card data access
└── utils/
    ├── Response.php          # JSON response formatting
    └── Validator.php         # Input validation
```

## 🔐 Security Features

- ✅ **Password Hashing:** Bcrypt with cost factor 12
- ✅ **SQL Injection Prevention:** PDO prepared statements
- ✅ **XSS Prevention:** Input sanitization
- ✅ **CSRF Protection:** Token-based validation
- ✅ **Session Security:** HttpOnly, Secure, SameSite cookies
- ✅ **HTTPS Only:** Automatic redirection
- ✅ **Rate Limiting:** Login attempt tracking (planned)

## 📊 Database Schema

**Tables:** 12 tables with foreign key constraints

**Main entities:**
- `user_account` - User accounts with roles
- `business_card` - Business cards with templates
- `orders` - Card orders
- `invoices` - Generated invoices
- `template` - Card design templates
- `address` - User addresses
- `logs` - Activity tracking
- `login_attempts` - Security monitoring

## 🔌 API Endpoints

### Authentication
```
POST   /api/register        Register new user
POST   /api/login           User login
POST   /api/logout          User logout
```

### Business Cards
```
GET    /api/cards/my-cards  Get user's cards
GET    /api/cards/:id       Get specific card
POST   /api/cards/create    Create new card
PUT    /api/cards/:id       Update card
DELETE /api/cards/:id       Delete card
```

## 🚀 Installation

### 1. Database Setup
```sql
-- Import SQL schema
mysql -u baor1819_hellocard -p baor1819_hellocard < hellocard.sql
```

### 2. Configuration
```bash
# Create environment file
cp .env.example .env

# Edit with your credentials
nano .env
```

### 3. File Upload
```
Upload entire backend/ folder to:
/hellocard.ecographiste.fr/api/
```

### 4. Test
```bash
# Test endpoint
curl https://hellocard.ecographiste.fr/api/

# Expected response:
{"success":false,"error":"Route not found"}
```

## 📝 Usage Example

### Register User
```bash
curl -X POST https://hellocard.ecographiste.fr/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "SecurePass123",
    "first_name": "John",
    "last_name": "Doe",
    "gdpr_consent": true
  }'
```

### Login
```bash
curl -X POST https://hellocard.ecographiste.fr/api/login \
  -H "Content-Type: application/json" \
  -c cookies.txt \
  -d '{
    "email": "user@example.com",
    "password": "SecurePass123"
  }'
```

### Create Card
```bash
curl -X POST https://hellocard.ecographiste.fr/api/cards/create \
  -H "Content-Type: application/json" \
  -b cookies.txt \
  -d '{
    "card_name": "John Doe",
    "card_title": "Web Developer",
    "card_email": "john@example.com",
    "card_phone": "+33 6 12 34 56 78",
    "card_company": "TechCorp",
    "id_template": 1
  }'
```

## 🛠️ Development

### Code Style
- **Commenting:** Doxygen format (English)
- **UI Text:** French (user-facing)
- **Inline Comments:** English (technical documentation)

### Testing
```bash
# Test database connection
php -r "require 'config/Database.php'; Database::getInstance();"

# Test routing
php -S localhost:8000 index.php
```

## 📚 DWWM Competencies

This backend demonstrates:

- **C6:** Data access components (CRUD with PDO)
- **C7:** Backend development (MVC, security, API)
- **C5:** Database design (SQL schema, relationships)

## 🔄 Future Enhancements

- [ ] JWT authentication
- [ ] File upload handling
- [ ] Email service integration (Brevo)
- [ ] PDF generation for invoices
- [ ] Admin dashboard API
- [ ] Rate limiting middleware
- [ ] API documentation (Swagger/OpenAPI)
- [ ] Unit tests (PHPUnit)

## 📧 Contact

**Oriane Barreau**  
Email: contact@ecographiste.fr  
Formation: AFPA DWWM  
Alternance: Cybertek

---

**Note:** This is a certification project demonstrating professional backend development skills for the DWWM (Développeur Web et Web Mobile) diploma.
