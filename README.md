# Kalau Aku Kaya - Investment Portfolio Management System

## 📋 Overview

**Kalau Aku Kaya** is a Laravel-based REST API designed for investment portfolio management and financial asset tracking. The system allows users to manage their investment accounts, track holdings across different asset types, and monitor dividend/income distributions.

## 🏗️ Architecture

- **Framework**: Laravel 12.x
- **PHP Version**: 8.2+
- **Database**: SQLite (for development)
- **Authentication**: Laravel Sanctum (API token-based)
- **API Design**: RESTful API with resource controllers

## 🚀 Key Features

### Investment Management
- ~~**Multi-Asset Portfolio Tracking**: Support for various asset types including stocks, bonds, ETFs, mutual funds, real estate, commodities, and cryptocurrency~~
- **Account Management**: Create and manage multiple investment accounts with different currencies
- **Holdings Tracking**: Track investment amounts by month and year
- **Distribution Management**: Monitor income distributions and bonus payments with rates and dates

### Authentication & Security
- User registration and login system
- API token-based authentication using Laravel Sanctum
- Protected routes for all financial data operations

### API Endpoints
- **Authentication**: `/api/auth/register`, `/api/auth/login`, `/api/auth/logout`
- **Accounts**: Full CRUD operations for investment accounts
- **Holdings**: View and manage investment holdings (with bulk creation support)
- **Assets**: Manage different types of investment assets
- **Distributions**: Track dividend and income distributions

## 📊 Data Models

### Core Entities

1. **User**: System users with authentication
2. **Account**: Investment accounts with principal, dividend, and investment values
3. **Asset**: Investment assets with categorized types (stocks, bonds, ETFs, etc.)
4. **Holding**: Monthly investment amounts linked to accounts
5. **Distribution**: Dividend/income distributions with rates and dates

### Asset Types (Enum)
- Cash
- Stocks
- Bonds
- Real Estate
- Commodities
- Mutual Funds
- Fixed ETF
- Variable ETF
- Cryptocurrency

### Distribution Types (Enum)
- Income
- Bonus

## 🛠️ Technical Stack

### Backend
- **Laravel Framework**: 12.x
- **PHP**: 8.2+
- **Authentication**: Laravel Sanctum
- **Database ORM**: Eloquent
- **API Resources**: Laravel API Resources for data transformation

### Development Tools
- **Testing**: PHPUnit
- **Code Style**: Laravel Pint
- **Development Environment**: Laravel Sail (Docker)
- **Frontend Build**: Vite

### Database
- **Development**: SQLite
- **Migrations**: Complete database schema with proper relationships
- **Seeders**: Sample data for development and testing

## 📁 Project Structure

```
app/
├── Enums/              # Asset and distribution type enumerations
├── Http/
│   ├── Controllers/    # API controllers for all resources
│   ├── Requests/       # Form request validation
│   └── Resources/      # API resource transformers
├── Models/             # Eloquent models for all entities
├── Policies/           # Authorization policies
└── Traits/             # Reusable traits (API responses)

database/
├── migrations/         # Database schema migrations
├── seeders/           # Database seeders
└── factories/         # Model factories for testing

routes/
├── api.php            # API routes definition
└── web.php            # Web routes

tests/
├── Feature/           # Feature tests
└── Unit/              # Unit tests
```

## 🔗 API Relationships

- **Users** can have multiple **Accounts**
- **Accounts** belong to specific **Assets** and contain multiple **Holdings**
- **Assets** can have multiple **Distributions** (dividends/bonuses)
- **Holdings** track monthly investment amounts per account
- All financial data is user-scoped for security

## 💡 Use Cases

This API is ideal for:
- Personal investment portfolio tracking
- Financial planning applications
- Investment advisory platforms
- Dividend income monitoring
- Multi-currency investment management
- Historical investment performance analysis

## 🔐 Security Features

- Token-based API authentication
- User-scoped data access
- Protected routes for all financial operations
- Proper authorization policies

## 📈 Development Status

The project includes:
- ✅ Complete database schema with migrations
- ✅ All core models with relationships
- ✅ RESTful API endpoints
- ✅ Authentication system
- ✅ Database seeders for development
- ✅ Basic testing structure

## 🚦 Getting Started

1. **Installation**: `composer install`
2. **Environment**: Copy `.env.example` to `.env`
3. **Database**: `php artisan migrate:fresh --seed`
4. **Development Server**: `php artisan serve`

The API will be available at `http://localhost:8000/api/`

---

*Last Updated: September 6, 2025*