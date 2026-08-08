# MovieHub - Streaming Web Application Platform

MovieHub is a modern, high-performance PHP movie and TV series streaming web application built with MVC architecture, responsive glassmorphic dark mode UI, multi-server video player, admin dashboard, authentication system, and dual MySQL/SQLite database engine support.

---

## 🌟 Key Features

### 🎬 Streaming & Video Player
- **Authorized Embed Player**: Responsive 16:9 iframe video container.
- **Multi-Server Switching**: Switch seamlessly between Server 1 (HD), Server 2, and Backup servers.
- **TV Series & Episodes Navigation**: Interactive episode selector with Next / Previous episode controls.
- **Trailer Modal Lightbox**: Watch official trailers in a popup modal.

### 🎨 Design & Aesthetics
- **Modern Glassmorphic Dark UI**: Vibrant violet/indigo accents with glass effects.
- **Dark / Light Theme Toggle**: Persistent client-side theme switcher.
- **Responsive Layout**: Fluid layout across desktop, tablet, and mobile browsers.

### 🔍 Discovery & Filtering
- **Live Autosuggest Search**: Real-time AJAX search query suggestions.
- **Multi-Criteria Filter**: Filter by keyword, category/genre, release year, country, and language.
- **Categories**: Action, Comedy, Horror, Anime, TV Series, Sci-Fi, Drama, Adventure.

### 👤 User Features
- **Authentication**: Sign Up, Sign In, Sign Out with hashed passwords (`password_hash`).
- **Profile Management**: Update email, username, avatar, and password.
- **My Favorites**: Personal saved movie watchlist.
- **Watch History & Continue Watching**: Automatically logs played movies & episodes with timestamps.
- **Comments System**: User discussion board with avatars on movie pages.

### 👑 Admin Control Panel
- **Analytics Overview**: Real-time metrics for total movies, stream views, users, and comments.
- **Movie Management (CRUD)**: Create, edit, list, and delete movies with auto-slug generation, poster/banner URLs, IMDb scores, and category tagging.

---

## 📂 Project Structure

```
MovieHub/
│
├── app/
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── MovieController.php
│   │   ├── CategoryController.php
│   │   ├── SearchController.php
│   │   ├── UserController.php
│   │   └── AdminController.php
│   ├── models/
│   │   ├── Movie.php
│   │   ├── Category.php
│   │   ├── User.php
│   │   ├── Episode.php
│   │   └── Comment.php
│   └── middleware/
│       ├── Auth.php
│       └── Admin.php
│
├── admin/
│   ├── dashboard.php
│   └── movies/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
│
├── database/
│   └── moviehub.sql
│
├── includes/
│   ├── config.php
│   ├── database.php
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   └── functions.php
│
├── pages/
│   ├── home.php
│   ├── movie.php
│   ├── watch.php
│   ├── category.php
│   ├── search.php
│   ├── login.php
│   ├── register.php
│   ├── profile.php
│   ├── favorites.php
│   └── history.php
│
├── api/
│   ├── search.php
│   ├── comments.php
│   └── favorites.php
│
├── index.php
├── .htaccess
├── robots.txt
├── sitemap.xml
└── README.md
```

---

## 🚀 Getting Started

### Option 1: Using Built-in PHP Web Server (Zero Setup)
1. Open a terminal inside the project directory:
   ```bash
   cd C:\Users\ASUS\.gemini\antigravity\scratch\MovieHub
   ```
2. Start the PHP web server:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and navigate to `http://localhost:8000`.
   *(The app automatically creates and seeds SQLite database `database/moviehub.sqlite` on first run).*

### Option 2: Deployment with XAMPP / Apache / MySQL
1. Copy the `MovieHub` directory to your web server root (e.g., `C:\xampp\htdocs\MovieHub`).
2. Open phpMyAdmin and create a database named `moviehub`.
3. Import `database/moviehub.sql`.
4. Open `includes/config.php` and set:
   ```php
   define('DB_DRIVER', 'mysql');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

---

## 🔑 Default Accounts

| Role | Username | Password |
|---|---|---|
| **Admin** | `admin` | `admin123` |
| **Demo User** | `demouser` | `user123` |
