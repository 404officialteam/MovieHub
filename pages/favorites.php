<?php
$pageTitle = 'My Saved Favorites';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="margin-bottom:2rem;">
    <h1 class="section-title" style="font-size:2rem;">
        <i class="fas fa-heart" style="color:var(--accent);"></i> My Saved Favorites
    </h1>
    <p style="color:var(--text-muted); font-size:0.95rem;">Quick access to your personal movie watchlist.</p>
</div>

<?php if (!empty($favorites)): ?>
    <div class="movie-grid">
        <?php foreach ($favorites as $m): ?>
            <div class="movie-card">
                <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $m['slug']; ?>">
                    <div class="poster-wrapper">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($m['title']); ?>">
                        <span class="rating-badge"><i class="fas fa-star"></i> <?php echo number_format($m['rating'], 1); ?></span>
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
<?php else: ?>
    <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:3rem; text-align:center; border-radius:var(--radius-lg);">
        <i class="far fa-heart" style="font-size:3rem; color:var(--text-muted); margin-bottom:1rem;"></i>
        <h3 style="color:var(--text-bright);">Your Watchlist is empty</h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;">Explore movies and click "Add to Favorites" to save them here.</p>
        <a href="<?php echo SITE_URL; ?>/index.php?page=home" class="btn btn-primary">Discover Movies</a>
    </div>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
