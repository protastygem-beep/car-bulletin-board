# Car Bulletin Board API

REST API service for managing car advertisements.

## Tech Stack
- PHP 8.3
- Yii2 Framework
- PostgreSQL

## Architecture
The project follows a multi-layered architecture:
- **Domain/Entities**: Business objects (`Car`, `CarOption`).
- **Domain/Repositories**: Interfaces for data access.
- **Domain/Services**: Business logic.
- **Infrastructure/Repositories**: Database-specific implementations (PostgreSQL).
- **Infrastructure/Mappers**: Conversion between database rows and domain entities.

SOLID principles and Dependency Injection are used throughout the project.

## Installation

1. Clone the repository:
   ```bash
   git clone <repo-url>
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Database Setup:
   - Create a PostgreSQL database and a separate schema (e.g., `api`).
   - Update `config/db.php` with your credentials.
   - Run migrations:
     ```bash
     php yii migrate
     ```

4. Run the server:
   ```bash
   php yii serve
   ```

## API Endpoints

### POST /car/create
Creates a new car advertisement.
**Body:**
```json
{
  "title": "Toyota Camry",
  "description": "Excellent condition",
  "price": 25000,
  "photo_url": "http://example.com/photo.jpg",
  "contacts": "+79001234567",
  "options": {
    "brand": "Toyota",
    "model": "Camry",
    "year": 2020,
    "body": "sedan",
    "mileage": 50000
  }
}
```

### GET /car/{id}
Returns details of a specific advertisement.

### GET /car/list?page={n}
Returns a paginated list of all advertisements.
