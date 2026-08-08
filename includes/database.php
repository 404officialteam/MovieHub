<?php
require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            if (DB_DRIVER === 'mysql') {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } else {
                // SQLite PDO Driver
                $dbDir = dirname(SQLITE_FILE);
                if (!is_dir($dbDir)) {
                    mkdir($dbDir, 0777, true);
                }
                $isNew = !file_exists(SQLITE_FILE);
                $this->pdo = new PDO("sqlite:" . SQLITE_FILE, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                $this->pdo->exec("PRAGMA foreign_keys = ON;");
                if ($isNew) {
                    $this->initSQLiteSchema();
                }
            }
        } catch (PDOException $e) {
            // Fallback to SQLite if MySQL fails
            if (DB_DRIVER === 'mysql') {
                try {
                    $dbDir = dirname(SQLITE_FILE);
                    if (!is_dir($dbDir)) {
                        mkdir($dbDir, 0777, true);
                    }
                    $isNew = !file_exists(SQLITE_FILE);
                    $this->pdo = new PDO("sqlite:" . SQLITE_FILE, null, null, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);
                    $this->pdo->exec("PRAGMA foreign_keys = ON;");
                    if ($isNew) {
                        $this->initSQLiteSchema();
                    }
                } catch (PDOException $ex) {
                    die("Database Connection Error: " . $ex->getMessage());
                }
            } else {
                die("Database Connection Error: " . $e->getMessage());
            }
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

    private function initSQLiteSchema() {
        $queries = [
            "CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                avatar TEXT DEFAULT '',
                role TEXT DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );",
            "CREATE TABLE IF NOT EXISTS movies (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                slug TEXT UNIQUE NOT NULL,
                description TEXT,
                poster TEXT,
                banner TEXT,
                year INTEGER,
                country TEXT,
                language TEXT,
                duration TEXT,
                quality TEXT DEFAULT 'HD',
                rating REAL DEFAULT 0.0,
                views INTEGER DEFAULT 0,
                embed_url TEXT,
                trailer_url TEXT,
                status TEXT DEFAULT 'published',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );",
            "CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT UNIQUE NOT NULL,
                icon TEXT DEFAULT 'fas fa-film'
            );",
            "CREATE TABLE IF NOT EXISTS movie_categories (
                movie_id INTEGER,
                category_id INTEGER,
                PRIMARY KEY (movie_id, category_id),
                FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
            );",
            "CREATE TABLE IF NOT EXISTS episodes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                movie_id INTEGER,
                episode INTEGER,
                title TEXT,
                embed_url TEXT,
                FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
            );",
            "CREATE TABLE IF NOT EXISTS comments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                movie_id INTEGER,
                user_id INTEGER,
                comment TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            );",
            "CREATE TABLE IF NOT EXISTS favorites (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER,
                movie_id INTEGER,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
                UNIQUE(user_id, movie_id)
            );",
            "CREATE TABLE IF NOT EXISTS watch_history (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER,
                movie_id INTEGER,
                watch_time DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
                UNIQUE(user_id, movie_id)
            );"
        ];

        foreach ($queries as $q) {
            $this->pdo->exec($q);
        }

        $this->seedInitialData();
    }

    private function seedInitialData() {
        // Create Admin & Demo Users
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $userPass = password_hash('user123', PASSWORD_DEFAULT);

        $stmtUser = $this->pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmtUser->execute(['admin', 'admin@moviehub.com', $adminPass, 'admin']);
        $stmtUser->execute(['demouser', 'user@moviehub.com', $userPass, 'user']);

        // Insert Categories
        $cats = [
            ['Action', 'action', 'fas fa-fire'],
            ['Comedy', 'comedy', 'fas fa-laugh'],
            ['Horror', 'horror', 'fas fa-ghost'],
            ['Anime', 'anime', 'fas fa-dragon'],
            ['TV Series', 'tv-series', 'fas fa-tv'],
            ['Sci-Fi', 'sci-fi', 'fas fa-rocket'],
            ['Drama', 'drama', 'fas fa-theater-masks'],
            ['Adventure', 'adventure', 'fas fa-compass']
        ];
        $stmtCat = $this->pdo->prepare("INSERT INTO categories (name, slug, icon) VALUES (?, ?, ?)");
        foreach ($cats as $c) {
            $stmtCat->execute($c);
        }

        // Insert Demo Movies (Legal Open Video Embeds)
        $movies = [
            [
                'Big Buck Bunny',
                'big-buck-bunny',
                'A large and lovable rabbit deals with bullying forest creatures in a visually stunning open-source animated comedy short film.',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Big_buck_bunny_poster_big.bip.png/800px-Big_buck_bunny_poster_big.bip.png',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Big_buck_bunny_poster_big.bip.png/1200px-Big_buck_bunny_poster_big.bip.png',
                2008, 'Netherlands', 'English', '10 min', '4K', 8.5, 14200,
                'https://www.youtube.com/embed/aqz-KE-bpKQ',
                'https://www.youtube.com/embed/aqz-KE-bpKQ',
                'published'
            ],
            [
                'Tears of Steel',
                'tears-of-steel',
                'Set in a dystopian future in Amsterdam, a group of warriors and scientists attempt to save the world from robotic destruction.',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0c/Tears_of_Steel_poster.jpg/800px-Tears_of_Steel_poster.jpg',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0c/Tears_of_Steel_poster.jpg/1200px-Tears_of_Steel_poster.jpg',
                2012, 'Netherlands', 'English', '12 min', '1080p', 7.9, 9800,
                'https://www.youtube.com/embed/R6MlUcmOul8',
                'https://www.youtube.com/embed/R6MlUcmOul8',
                'published'
            ],
            [
                'Sintel',
                'sintel',
                'A lonely young woman searches for her pet baby dragon who was stolen by a giant adult dragon, discovering resilience and heartache.',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8f/Sintel_poster.jpg/800px-Sintel_poster.jpg',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8f/Sintel_poster.jpg/1200px-Sintel_poster.jpg',
                2010, 'Netherlands', 'English', '15 min', '4K', 8.8, 22400,
                'https://www.youtube.com/embed/eRsGyueVLvQ',
                'https://www.youtube.com/embed/eRsGyueVLvQ',
                'published'
            ],
            [
                'Cosmos Laundromat',
                'cosmos-laundromat',
                'On a desolate island, a suicidal sheep named Franck meets a quirky salesman who offers him a trip through multiple parallel universes.',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Cosmos_Laundromat_-_First_Cycle_-_Poster.jpg/800px-Cosmos_Laundromat_-_First_Cycle_-_Poster.jpg',
                'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Cosmos_Laundromat_-_First_Cycle_-_Poster.jpg/1200px-Cosmos_Laundromat_-_First_Cycle_-_Poster.jpg',
                2015, 'Netherlands', 'English', '13 min', '4K', 8.2, 11300,
                'https://www.youtube.com/embed/Y-rmzh0gBl8',
                'https://www.youtube.com/embed/Y-rmzh0gBl8',
                'published'
            ],
            [
                'Cyberpunk Chronicles: Season 1',
                'cyberpunk-chronicles-season-1',
                'An epic sci-fi action series following futuristic mercenaries navigating neo-city criminal syndicates.',
                'https://images.unsplash.com/photo-1578632767115-351597cf2477?w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1578632767115-351597cf2477?w=1200&auto=format&fit=crop',
                2024, 'Japan', 'Japanese', '24 min', 'HD', 9.1, 35000,
                'https://www.youtube.com/embed/aqz-KE-bpKQ',
                'https://www.youtube.com/embed/aqz-KE-bpKQ',
                'published'
            ]
        ];

        $stmtMovie = $this->pdo->prepare("INSERT INTO movies (title, slug, description, poster, banner, year, country, language, duration, quality, rating, views, embed_url, trailer_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($movies as $m) {
            $stmtMovie->execute($m);
        }

        // Attach Movie Categories
        $map = [
            [1, 2], [1, 1], // Big Buck Bunny: Comedy, Action
            [2, 1], [2, 6], // Tears of Steel: Action, Sci-Fi
            [3, 8], [3, 4], // Sintel: Adventure, Anime
            [4, 6], [4, 2], // Cosmos Laundromat: Sci-Fi, Comedy
            [5, 4], [5, 5], [5, 1] // Cyberpunk Chronicles: Anime, TV Series, Action
        ];
        $stmtMap = $this->pdo->prepare("INSERT INTO movie_categories (movie_id, category_id) VALUES (?, ?)");
        foreach ($map as $mc) {
            $stmtMap->execute($mc);
        }

        // Add Episodes for TV Series
        $episodes = [
            [5, 1, 'Episode 1: Awakening in Neo Tokyo', 'https://www.youtube.com/embed/aqz-KE-bpKQ'],
            [5, 2, 'Episode 2: Shadow Syndicate', 'https://www.youtube.com/embed/R6MlUcmOul8'],
            [5, 3, 'Episode 3: The Protocol', 'https://www.youtube.com/embed/eRsGyueVLvQ'],
            [5, 4, 'Episode 4: Neon Horizon', 'https://www.youtube.com/embed/Y-rmzh0gBl8']
        ];
        $stmtEp = $this->pdo->prepare("INSERT INTO episodes (movie_id, episode, title, embed_url) VALUES (?, ?, ?, ?)");
        foreach ($episodes as $ep) {
            $stmtEp->execute($ep);
        }

        // Add Sample Comments
        $comments = [
            [1, 2, 'Awesome high quality animated movie! Love the rabbit!'],
            [3, 2, 'Sintel story is so emotional and dragon visuals are top notch!'],
            [5, 1, 'Can wait for season 2! Mindblowing cyberpunk animation.']
        ];
        $stmtCom = $this->pdo->prepare("INSERT INTO comments (movie_id, user_id, comment) VALUES (?, ?, ?)");
        foreach ($comments as $cm) {
            $stmtCom->execute($cm);
        }
    }
}
