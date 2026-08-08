<?php
$pageTitle = 'Home - Watch HD Movies & TV Series Online';
require_once BASE_PATH . '/includes/header.php';
?>

<!-- Hero Section Banner -->
<?php if (!empty($featured)): 
    $hero = $featured[0];
?>
<section class="hero-slider">
    <div class="hero-slide" style="background-image: url('<?php echo !empty($hero['banner']) ? sanitize($hero['banner']) : sanitize($hero['poster']); ?>');">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-fire"></i> Featured Movie</div>
            <h1 class="hero-title"><?php echo sanitize($hero['title']); ?></h1>
            <div class="hero-meta">
                <span class="rating"><i class="fas fa-star"></i> <?php echo number_format($hero['rating'], 1); ?></span>
                <span><i class="far fa-calendar"></i> <?php echo $hero['year']; ?></span>
                <span><i class="far fa-clock"></i> <?php echo sanitize($hero['duration']); ?></span>
                <span class="quality-tag"><?php echo sanitize($hero['quality']); ?></span>
            </div>
            <p class="hero-desc"><?php echo sanitize($hero['description']); ?></p>
            <div class="hero-buttons">
                <a href="<?php echo SITE_URL; ?>/index.php?page=watch&slug=<?php echo $hero['slug']; ?>" class="btn btn-primary">
                    <i class="fas fa-play"></i> Watch Now
                </a>
                <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $hero['slug']; ?>" class="btn btn-secondary">
                    <i class="fas fa-circle-info"></i> Details
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Trending Movies Section -->
<section>
    <div class="section-title-wrapper">
        <h2 class="section-title"><i class="fas fa-arrow-trend-up"></i> Trending Now</h2>
        <a href="<?php echo SITE_URL; ?>/index.php?page=search" class="btn btn-secondary btn-sm">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="movie-grid">
        <?php foreach ($trending as $m): ?>
            <div class="movie-card">
                <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $m['slug']; ?>">
                    <div class="poster-wrapper">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($m['title']); ?>" loading="lazy">
                        <span class="quality-badge"><?php echo sanitize($m['quality']); ?></span>
                        <span class="rating-badge"><i class="fas fa-star"></i> <?php echo number_format($m['rating'], 1); ?></span>
                        <div class="play-overlay"><i class="fas fa-play"></i></div>
                    </div>
                    <div class="movie-info">
                        <h3 class="movie-title"><?php echo sanitize($m['title']); ?></h3>
                        <div class="movie-subinfo">
                            <span><?php echo $m['year']; ?></span>
                            <span><i class="fas fa-eye"></i> <?php echo formatViews($m['views']); ?></span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Action Movies Grid -->
<?php if (!empty($actionMovies)): ?>
<section>
    <div class="section-title-wrapper">
        <h2 class="section-title"><i class="fas fa-fire"></i> Explosive Action</h2>
        <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=action" class="btn btn-secondary btn-sm">Explore Action</a>
    </div>
    <div class="movie-grid">
        <?php foreach ($actionMovies as $m): ?>
            <div class="movie-card">
                <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $m['slug']; ?>">
                    <div class="poster-wrapper">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($m['title']); ?>" loading="lazy">
                        <span class="quality-badge"><?php echo sanitize($m['quality']); ?></span>
                        <span class="rating-badge"><i class="fas fa-star"></i> <?php echo number_format($m['rating'], 1); ?></span>
                        <div class="play-overlay"><i class="fas fa-play"></i></div>
                    </div>
                    <div class="movie-info">
                        <h3 class="movie-title"><?php echo sanitize($m['title']); ?></h3>
                        <div class="movie-subinfo">
                            <span><?php echo $m['year']; ?></span>
                            <span><?php echo sanitize($m['duration']); ?></span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- TV Series Section -->
<?php if (!empty($tvSeries)): ?>
<section>
    <div class="section-title-wrapper">
        <h2 class="section-title"><i class="fas fa-tv"></i> Popular TV Series</h2>
        <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=tv-series" class="btn btn-secondary btn-sm">Explore Series</a>
    </div>
    <div class="movie-grid">
        <?php foreach ($tvSeries as $m): ?>
            <div class="movie-card">
                <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $m['slug']; ?>">
                    <div class="poster-wrapper">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($m['title']); ?>" loading="lazy">
                        <span class="quality-badge">Series</span>
                        <span class="rating-badge"><i class="fas fa-star"></i> <?php echo number_format($m['rating'], 1); ?></span>
                        <div class="play-overlay"><i class="fas fa-play"></i></div>
                    </div>
                    <div class="movie-info">
                        <h3 class="movie-title"><?php echo sanitize($m['title']); ?></h3>
                        <div class="movie-subinfo">
                            <span><?php echo $m['year']; ?></span>
                            <span><?php echo sanitize($m['country']); ?></span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
