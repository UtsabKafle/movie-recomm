# Movie Recommendation Software Using PHP and MySQL

**Course Code:** BIT356CO – Project VI
**Academic Year:** Year III, Semester II

## Project Overview

A web-based Movie Recommendation Software built with PHP and MySQL. The system helps users select movies based on their preferences including genre, IMDb rating, and duration.

## Features

- **Genre-based filtering** – Select from 10 genres (Action, Comedy, Drama, Horror, Sci-Fi, Romantic, Thriller, Animation, Documentary, Adventure)
- **Rating filter** – Set a minimum IMDb rating threshold (0.0–10.0)
- **Duration filter** – Filter by maximum movie duration
- **Dynamic recommendations** – Results are fetched from MySQL and displayed in a responsive grid
- **Admin panel** – Add and delete movies from the database
- **60+ pre-loaded movies** – Sample data across all genres

## Technologies Used

- PHP (server-side scripting)
- MySQL (database)
- HTML5, CSS3, JavaScript (front-end)
- Apache Web Server (XAMPP / WAMP / LAMP)

## Project Structure

```
├── index.php                 # Main page – genre selection and filters
├── recommend.php             # Recommendation engine – query and display results
├── admin.php                 # Admin page – add/delete movies
├── config/
│   └── db_config.php         # Database connection configuration
├── database/
│   └── setup.sql             # Database schema and seed data
├── assets/
│   ├── css/
│   │   └── style.css         # Application stylesheet
│   └── js/
│       └── script.js         # Client-side JavaScript
└── README.md
```

## Setup Instructions

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server (XAMPP, WAMP, or LAMP recommended)

### Installation

1. **Clone the repository** into your web server's document root:
   ```bash
   git clone <repository-url> /path/to/htdocs/movie-recommendation
   ```

2. **Create the database and load sample data:**
   - Open phpMyAdmin or a MySQL client
   - Run the SQL script located at `database/setup.sql`
   ```bash
   mysql -u root -p < database/setup.sql
   ```

3. **Configure database credentials:**
   - Open `config/db_config.php`
   - Update `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` if your MySQL credentials differ from the defaults

4. **Start your web server** (Apache + MySQL via XAMPP/WAMP/LAMP)

5. **Open in browser:**
   ```
   http://localhost/movie-recommendation/
   ```

## How It Works

1. **User visits the home page** (`index.php`) and sees genre buttons
2. **User selects a genre** – the button highlights and the genre ID is stored
3. **User adjusts filters** – minimum IMDb rating (slider) and maximum duration (dropdown)
4. **User clicks "Get Recommendations"** – form submits to `recommend.php`
5. **PHP processes the request** – builds a parameterized SQL query with the selected filters
6. **Matching movies are displayed** – results appear in a responsive card grid sorted by rating

## Database Schema

### `genres` table
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment ID |
| name | VARCHAR(50) | Genre name |

### `movies` table
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment ID |
| title | VARCHAR(255) | Movie title |
| genre_id | INT (FK) | References genres.id |
| duration | INT | Duration in minutes |
| imdb_rating | DECIMAL(3,1) | IMDb rating (0.0–10.0) |
| release_year | INT | Year of release |
| description | TEXT | Movie synopsis |

## Admin Panel

Access the admin panel at `admin.php` to:
- **Add new movies** with title, genre, duration, rating, year, and description
- **View all movies** in a sortable table
- **Delete movies** from the database
