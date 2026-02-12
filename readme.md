# MY Film - Movie Database Application

A modern movie database application built with Laravel 5.8 that allows users to search, browse, and manage their favorite movies using the OMDb API.

##  Libraries & Technologies Used

### Backend
- **Laravel 5.8** - PHP web application framework
- **PHP 7.1+** - Server-side programming language
- **SQLite** - Lightweight database for data storage
- **cURL** - HTTP client for API requests

### Frontend
- **Bootstrap 4** - CSS framework for responsive design
- **Vanilla JavaScript** - For interactive features (live search, infinite scroll, lazy loading)
- **SCSS/Sass** - CSS preprocessor for styling
- **Google Fonts (Nunito)** - Typography

### Development Tools
- **Laravel Mix** - Asset compilation and bundling
- **Webpack** - Module bundler
- **NPM** - Package manager

### External APIs
- **OMDb API** - Movie database API for fetching movie information

## 🏗️ Architecture

### MVC Pattern
The application follows the **Model-View-Controller (MVC)** architectural pattern:

#### Models
- `User` - User authentication and favorites relationship
- `Favorite` - User's favorite movies storage

#### Controllers
- `MovieController` - Handles movie search, listing, and details
- `FavoriteController` - Manages favorite movies (add/remove/list)
- `Auth Controllers` - Handle authentication (login, register)

#### Views
- `layouts/app.blade.php` - Main application layout
- `auth/*` - Authentication views (login, register)
- `movies/*` - Movie listing and detail views
- `favorites/*` - Favorite movies views

### Services Layer
- `OmdbService` - Encapsulates OMDb API communication logic

### Key Design Patterns
1. **Service Pattern** - `OmdbService` separates API logic from controllers
2. **Repository Pattern** - Eloquent models act as repositories
3. **Middleware Pattern** - Authentication and localization middleware
4. **Blade Templating** - Component-based view rendering

## ✨ Features

### Core Features
- ✅ **User Authentication** - Username-based login system
- ✅ **Movie Search** - Live search with real-time results
- ✅ **Advanced Filtering** - Filter by type (Movie/Series/Episode)
- ✅ **Movie Details** - Comprehensive movie information display
- ✅ **Favorites System** - Add/remove movies to personal favorites
- ✅ **Infinite Scroll** - Automatic loading of more results
- ✅ **Lazy Loading** - Optimized image loading for performance
- ✅ **Multi-language Support** - English and Indonesian localization

### UI/UX Features
- 🎨 **Dark Theme** - Modern Netflix-inspired design
- 🌟 **Glassmorphism Effects** - Premium login card design
- ✨ **Smooth Animations** - Fade-in, slide-up, and hover effects
- 📱 **Responsive Design** - Works on all device sizes
- 🔍 **Live Search** - Results update as you type (500ms debounce)

## 📦 Installation

### Prerequisites
- PHP >= 7.1.3
- Composer
- Node.js & NPM
- SQLite

### Setup Steps

1. **Clone the repository**
```bash
cd /path/to/movie-app
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Update .env file**
```env
APP_NAME="MY Film"
DB_CONNECTION=sqlite
OMDB_API_KEY=fe78559f
```

6. **Create SQLite database**
```bash
touch database/database.sqlite
```

7. **Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

8. **Compile assets**
```bash
npm run dev
```

9. **Start the application**
```bash
php artisan serve
```

10. **Access the application**
```
http://127.0.0.1:8000
```

### Default Login Credentials
- **Username:** `aldmic`
- **Password:** `123abc123`

## 📸 Screenshots

### Login Page
![Login Page](public/screenshots/login.png)
*Modern glassmorphism login interface with animations*

### Movie List
![Movie List](public/screenshots/movie-list.png)
*Live search with type filtering and infinite scroll*

### Movie Details
![Movie Details](public/screenshots/movie-detail.png)
*Comprehensive movie information with favorite button*

### Favorites
![Favorites](public/screenshots/favorites.png)
*Personal collection of favorite movies*


##  Key Implementations

### Live Search
Real-time search functionality with 500ms debounce:
- Updates results as user types
- No need to click search button
- Integrates with type filter

### Infinite Scroll
Automatic pagination:
- Loads more results when scrolling to bottom
- Seamless user experience
- Optimized API calls

### Lazy Loading
Performance optimization:
- Images load only when visible
- Placeholder images during loading
- Intersection Observer API

### Security
- CSRF protection on all forms
- Authentication middleware on protected routes
- Password hashing with bcrypt
- SQL injection prevention via Eloquent ORM

## 📁 Project Structure

```
movie-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── MovieController.php
│   │   │   └── FavoriteController.php
│   │   └── Middleware/
│   │       └── SetLocale.php
│   ├── Services/
│   │   └── OmdbService.php
│   ├── User.php
│   └── Favorite.php
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   ├── movies/
│   │   ├── favorites/
│   │   └── layouts/
│   ├── sass/
│   │   ├── _variables.scss
│   │   └── app.scss
│   └── lang/
│       └── id.json
├── database/
│   ├── migrations/
│   └── seeds/
├── public/
│   ├── css/
│   ├── js/
│   └── screenshots/
└── routes/
    └── web.php
```

## 🔧 Configuration

### OMDb API
The application uses the OMDb API for movie data. Configure your API key in `.env`:
```env
OMDB_API_KEY=your_api_key_here
```

### Localization
Supported languages:
- English (en) - Default
- Indonesian (id)

Switch languages using the dropdown in the navigation bar.

## 🚀 Development

### Compile Assets (Development)
```bash
npm run dev
```

### Compile Assets (Production)
```bash
npm run production
```

### Watch for Changes
```bash
npm run watch
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📝 License

This project is developed as a technical test assignment.

## 👨‍💻 Developer

Created with ❤️ using Laravel 5.8 and modern web technologies.
