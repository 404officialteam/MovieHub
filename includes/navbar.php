<?php
require_once __DIR__ . '/functions.php';
$user = currentUser();
?>
<header class="site-header">
    <div class="nav-container">
        <!-- Brand Logo -->
        <a href="<?php echo SITE_URL; ?>/index.php" class="brand-logo">
            <div class="logo-icon"><i class="fas fa-play"></i></div>
            <span class="logo-text">Movie<span>Hub</span></span>
        </a>

        <!-- Main Navigation Links -->
        <nav class="nav-links">
            <a href="<?php echo SITE_URL; ?>/index.php?page=home" class="nav-item <?php echo (!isset($_GET['page']) || $_GET['page'] === 'home') ? 'active' : ''; ?>">
                <i class="fas fa-house"></i> Home
            </a>
            
            <!-- Category Dropdown -->
            <div class="dropdown">
                <button class="dropdown-toggle nav-item">
                    <i class="fas fa-border-all"></i> Categories <i class="fas fa-chevron-down arrow"></i>
                </button>
                <div class="dropdown-menu mega-menu">
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=action"><i class="fas fa-fire"></i> Action</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=comedy"><i class="fas fa-laugh"></i> Comedy</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=horror"><i class="fas fa-ghost"></i> Horror</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=anime"><i class="fas fa-dragon"></i> Anime</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=tv-series"><i class="fas fa-tv"></i> TV Series</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=sci-fi"><i class="fas fa-rocket"></i> Sci-Fi</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=drama"><i class="fas fa-theater-masks"></i> Drama</a>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=adventure"><i class="fas fa-compass"></i> Adventure</a>
                </div>
            </div>

            <a href="<?php echo SITE_URL; ?>/index.php?page=search" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] === 'search') ? 'active' : ''; ?>">
                <i class="fas fa-filter"></i> Browse & Filter
            </a>
        </nav>

        <!-- Search Bar with Instant Autosuggest -->
        <div class="nav-search">
            <form action="<?php echo SITE_URL; ?>/index.php" method="GET" class="search-form">
                <input type="hidden" name="page" value="search">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="q" id="searchInput" placeholder="Search movies, TV shows..." value="<?php echo isset($_GET['q']) ? sanitize($_GET['q']) : ''; ?>" autocomplete="off">
            </form>
            <div id="searchSuggestions" class="search-suggestions"></div>
        </div>

        <!-- User & Theme Controls -->
        <div class="nav-actions">
            <!-- Dark / Light Theme Toggle -->
            <button id="themeToggleBtn" class="action-btn" title="Toggle Theme">
                <i class="fas fa-moon"></i>
            </button>

            <?php if ($user): ?>
                <div class="user-dropdown dropdown">
                    <button class="user-menu-btn dropdown-toggle">
                        <img src="<?php echo !empty($user['avatar']) ? sanitize($user['avatar']) : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop'; ?>" alt="Avatar" class="user-avatar">
                        <span class="user-name"><?php echo sanitize($user['username']); ?></span>
                        <i class="fas fa-chevron-down arrow"></i>
                    </button>
                    <div class="dropdown-menu user-menu">
                        <?php if ($user['role'] === 'admin'): ?>
                            <a href="<?php echo SITE_URL; ?>/index.php?page=admin-dashboard" class="menu-item admin-badge"><i class="fas fa-crown"></i> Admin Dashboard</a>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=profile" class="menu-item"><i class="fas fa-user-gear"></i> Profile & Settings</a>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=favorites" class="menu-item"><i class="fas fa-heart"></i> My Favorites</a>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=history" class="menu-item"><i class="fas fa-clock-rotate-left"></i> Watch History</a>
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=logout" class="menu-item logout"><i class="fas fa-right-from-bracket"></i> Sign Out</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/index.php?page=login" class="btn btn-secondary btn-sm">Sign In</a>
                <a href="<?php echo SITE_URL; ?>/index.php?page=register" class="btn btn-primary btn-sm">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</header>
