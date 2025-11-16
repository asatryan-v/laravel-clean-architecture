# 📘 Laravel Clean Architecture Example
*A production-ready Laravel REST API built with clean architecture, service layer, repositories, DTOs, API resources, and feature tests.*

---

## Features

This project demonstrates **modern Laravel best practices**, including:

- **Clean Architecture** (Controller → Service → Repository → Model)
- **DTO (Data Transfer Objects)** for request handling
- **Feature Tests** with `RefreshDatabase`
- **REST API** using API Resources
- **Form Requests** for validation
- **Repository Pattern**
- **Soft Deletes**
- **Dependency Injection everywhere**
- Laravel 10+ / 11 / 12 compatible
- Clean, readable, GitHub-ready project structure

---

## Project Structure

app/

├── DTO/

├── Http/

│ ├── Controllers/

│ ├── Requests/

│ ├── Resources/

├── Models/

├── Repositories/

└── Services/

Each layer has a single responsibility and is fully testable.

---

## Installation

Clone the repository:

```bash
  git clone https://github.com/asatryan-v/laravel-clean-architecture.git
cd laravel-clean-architecture-example

Install dependencies:
composer install

Copy environment files:
cp .env.example .env
php artisan key:generate

Run migrations:
php artisan migrate

Start local server:
php artisan serve


Running Tests
php artisan test

Tests include:
Task creation test
Validation test
Update test
Delete test
Mark as completed test


API Endpoints
GET/api/tasksList 
POST/api/tasksCreate 
PUT/api/tasks/{task}
DELETE/api/tasks/{task}
POST/api/tasks/{task}/completeMark 

🧱 Tech Stack
Laravel (latest version)
PHPUnit for testing
MySQL/Postgres/SQLite compatible
DTO pattern
Repository pattern
Service Layer pattern

Code Philosophy

This example follows:
SOLID principles
Separation of concerns
Testability
Clean & maintainable architecture
Framework-independent domain logic
All business logic lives in Services, while Repositories handle persistence and Controllers only orchestrate the flow.



