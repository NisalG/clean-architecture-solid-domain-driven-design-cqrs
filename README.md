# Clean Architecture with SOLID, DDD & CQRS in Laravel

This repository demonstrates a practical implementation of **Clean Architecture**, **Domain-Driven Design (DDD)**, **SOLID principles**, and **CQRS** in a Laravel application.

## 🏗️ Architecture Overview

The project follows a layered architecture with clear separation of concerns:

- **Domain Layer**: Core business logic, entities, value objects, and domain services
- **Application Layer**: Use cases (Commands & Queries) coordinating domain objects
- **Interface Layer**: HTTP controllers, requests, and middlewares
- **Infrastructure Layer**: Framework-specific implementations (Eloquent, Services, presenters, etc.)

## 📁 Project Structure

```
app/
├── Application/                      # Application Layer (Use Cases)
│   ├── Commands/                    # Command Handlers (Write Operations)
│   │   └── Order/
│   │       ├── CreateOrder/
│   │       │   ├── CreateOrderCommand.php
│   │       │   └── CreateOrderHandler.php
│   ├── DTOs/                        # Data Transfer Objects
│   │   └── Order/
│   │       └── MoneyDTO.php
│   └── Queries/                     # Query Handlers (Read Operations)
│       └── Order/
│           ├── GetOrder/
│           │   ├── GetOrderQuery.php
│           │   ├── GetOrderHandler.php
│           │   └── GetOrderResponse.php
│
├── Domain/                          # Domain Layer (Business Logic)
│   └── Order/                       # Order Bounded Context
│       ├── Entities/                # Domain Entities
│       │   ├── Order.php            # Aggregate Root
│       │   └── OrderItem.php        # Entity
│       ├── Events/                  # Domain Events
│       │   └── OrderCreated.php
│       ├── Exceptions/              # Domain-specific exceptions
│       │   └── OrderModificationException.php
│       ├── Repositories/            # Repository Interfaces
│       │   └── OrderRepositoryInterface.php
│       ├── Services/                # Domain Services
│       │   └── OrderPricingService.php
│       └── ValueObjects/            # Value Objects
│           ├── CustomerName.php
│           ├── OrderId.php
│           ├── OrderItemId.php
│           └── OrderStatus.php
│
├── Http/                            # Interface Layer
│   ├── Controllers/
│   │   ├── Api/
│   │   │   └── OrderController.php
│   ├── Requests/                    # Form Requests
│       ├── CreateOrderRequest.php
│       └── UpdateOrderRequest.php
│
├── Infrastructure/                  # Infrastructure Layer
│   ├── Events/
│   │   └── LaravelDomainEventDispatcher.php
│   ├── Listeners/
│   │   └── SendOrderConfirmationEmail.php
│   ├── Presenters/                  # Presentation Logic
│   │   └── Api/
│   │       ├── OrderPresenter.php
│   │       └── ResponsePresenter.php
│   └── Repositories/                # Repository Implementations
│       └── Order/
│           └── EloquentOrderRepository.php
│
└── Providers/                       # Service Providers
```

## 🧩 SOLID Principles Implementation

### 1. Single Responsibility Principle (SRP)
"A class should have one, and only one, reason to change."
This principle states that a class should be responsible for a single part of the functionality, and that responsibility should be entirely encapsulated within the class. It's about cohesion - grouping together things that change for the same reason.
- **Domain Entities**: Pure business logic only (e.g., `Order.php`)
- **Application Handlers**: Single use case execution (e.g., `CreateOrderHandler.php`)
- **Infrastructure**: Framework-specific implementations (e.g., `EloquentOrderRepository.php`)

### 2. Open/Closed Principle (OCP)
"Software entities should be open for extension, but closed for modification."
You should be able to add new functionality without changing existing code. This is achieved through abstraction (interfaces, abstract classes) and polymorphism, allowing behavior to be extended without altering the source code.
- **Repository Interfaces**: `OrderRepositoryInterface.php` allows different implementations
- **Event System**: `DomainEventInterface.php` enables adding new events without modification

### 3. Liskov Substitution Principle (LSP)
"Subtypes must be substitutable for their base types without altering the correctness of the program."
Objects of a superclass should be replaceable with objects of its subclasses without breaking the application. Subclasses should honor the contracts and expectations set by their parent classes.
- **Value Objects**: Immutable and substitutable (e.g., `OrderStatus.php`)
- **Repository Implementations**: Follow interface contracts

### 4. Interface Segregation Principle (ISP)
"Many client-specific interfaces are better than one general-purpose interface."
Clients should not be forced to depend on interfaces they don't use. Instead of large, "fat" interfaces, create smaller, more specific ones so that implementing classes only need to be concerned with the methods that are of interest to them.
- **Focused Interfaces**: `OrderRepositoryInterface.php` contains only order-related methods
- **Segmented Services**: Domain services with specific responsibilities

### 5. Dependency Inversion Principle (DIP)
"Depend upon abstractions, not concretions."
High-level modules should not depend on low-level modules. Both should depend on abstractions. Abstractions should not depend on details. Details should depend on abstractions. This enables loose coupling and easier testing
- **Domain Depends on Abstractions**: `OrderRepositoryInterface.php` in Domain layer
- **Infrastructure Implements**: `EloquentOrderRepository.php` implements domain interfaces
- **Dependency Injection**: Used throughout the application

## ⚡ CQRS Implementation

The project implements Command Query Responsibility Segregation:

### Commands (Write Operations)
- **Location**: `app/Application/Commands/`
- **Examples**: 
  - `CreateOrderCommand.php` - Data transfer object for order creation
  - `CreateOrderHandler.php` - Handles order creation business logic

### Queries (Read Operations)
- **Location**: `app/Application/Queries/`
- **Examples**:
  - `GetOrderQuery.php` - Data transfer object for order retrieval
  - `GetOrderHandler.php` - Handles order retrieval logic
  - `GetOrderResponse.php` - Response structure for order data

### Separation Benefits
- **Optimized Reads**: Different models can be used for reading vs writing
- **Scalability**: Read and write operations can be scaled independently
- **Maintainability**: Clear separation of concerns for different operations

## 🔑 Key Terminology & File Mappings

| Term | File Example | Layer |
|------|-------------|-------|
| **Entity** | `Order.php` | Domain |
| **Value Object** | `OrderStatus.php` | Domain |
| **Aggregate Root** | `Order.php` | Domain |
| **Repository Interface** | `OrderRepositoryInterface.php` | Domain |
| **Repository Implementation** | `EloquentOrderRepository.php` | Infrastructure |
| **Command** | `CreateOrderCommand.php` | Application |
| **Command Handler** | `CreateOrderHandler.php` | Application |
| **Query** | `GetOrderQuery.php` | Application |
| **Query Handler** | `GetOrderHandler.php` | Application |
| **Domain Service** | `OrderPricingService.php` | Domain |
| **Domain Event** | `OrderCreated.php` | Domain |
| **Presenter** | `OrderPresenter.php` | Infrastructure |
| **Anti-Corruption Layer** | `PaymentService.php` | Infrastructure |

## 🐳 Docker Integration

The project is fully Dockerized with the following services:

### Docker Services
- **nginx**: Web server (port 8081)
- **php**: PHP-FPM application container
- **db**: MySQL database (port 3309)

### Docker Commands
```bash
# Build and start containers
docker-compose up --build

# Start containers in background
docker-compose up -d

# Stop containers
docker-compose down

# Run commands inside PHP container
docker-compose exec php php artisan migrate
docker-compose exec php composer install
docker-compose exec php php artisan test

# View logs
docker-compose logs -f php
```

### Database Access
- **Host**: localhost
- **Port**: 3309
- **Database**: clean-architecture-domain-driven-development
- **Username**: root
- **Password**: secret

## 📖 Swagger/OpenAPI Documentation

The project includes integrated Swagger documentation for all API endpoints.

### Access Swagger UI
After starting the Docker containers, access the API documentation at:
http://localhost:8081/api/documentation


### Swagger Setup
The project uses `darkaonline/l5-swagger` package for Laravel integration:

- **Configuration**: `config/l5-swagger.php`
- **API Annotations**: Controllers include OpenAPI annotations
- **Automatic Generation**: Documentation is auto-generated from code annotations

### Generate Documentation
```bash
# Generate Swagger docs
docker-compose exec php php artisan l5-swagger:generate

# After code changes, regenerate docs
docker-compose exec php php artisan l5-swagger:generate
```

### Example API Endpoints Documented
- `POST /api/orders` - Create a new order
- `GET /api/orders/{id}` - Get order details
- `PUT /api/orders/{id}` - Update an order
- `DELETE /api/orders/{id}` - Delete an order

## 🚀 Getting Started

### With Docker (Recommended)
1. **Clone the repository**
2. **Start containers**: `docker-compose up --build`
3. **Run migrations**: `docker-compose exec php php artisan migrate`
4. **Generate Swagger docs**: `docker-compose exec php php artisan l5-swagger:generate`
5. **Access application**: http://localhost:8081
6. **Access API docs**: http://localhost:8081/api/documentation

### Without Docker
1. **Clone the repository**
2. **Install dependencies**: `composer install`
3. **Set up environment**: Copy `.env.example` to `.env` and configure database
4. **Install Swagger**: `composer require darkaonline/l5-swagger`
5. **Publish config**: `php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"`
6. **Run migrations**: `php artisan migrate`
7. **Generate docs**: `php artisan l5-swagger:generate`
8. **Start server**: `php artisan serve`

## 🧪 Testing

Run the test suite to verify the implementation:

```bash
# Using Docker
docker-compose exec php php artisan test

# Run specific test suites
docker-compose exec php php artisan test --testsuite Unit
docker-compose exec php php artisan test --testsuite Feature

# Run with coverage report
docker-compose exec php php -d pcov.enabled=1 ./vendor/bin/phpunit --coverage-html coverage-report
```

## 📚 Documentation

- [API Documentation](http://localhost:8081/api/documentation)

## 🛠️ Tools & Technologies

- **PHP 8.2+** with Laravel 10+
- **MySQL** database
- **Docker** & **Docker Compose** for containerization
- **Nginx** web server
- **PHPUnit** for testing with PCOV coverage
- **Swagger/OpenAPI** for API documentation
- **L5-Swagger** for Laravel integration

## 🤝 Contributing

Contributions are welcome! Please read the contributing guidelines and ensure all tests pass before submitting pull requests.

## 📄 License

This project is open-source and available under the MIT License.


# ################################################################################################
# Laravel Default


<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
