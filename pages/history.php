<?php
$pageTitle = 'Watch History & Continue Watching';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="margin-bottom:2rem;">
    <h1 class="section-title" style="font-size:2rem;">
        <i class="fas fa-clock-rotate-left" style="color:var(--primary);"></i> Watch History & Continue Watching
    </h1>
    <p style="color:var(--text-muted); font-size:0.95rem;">Recently played movies and TV episodes.</p>
</div>

<?php if (!empty($history)): ?>
    <div class="movie-grid">
        <?php foreach ($history as $m): ?>
            <div class="movie-card">
                <a href="<?php echo SITE_URL; ?>/index.php?page=watch&slug=<?php echo $m['slug']; ?>">
                    <div class="poster-wrapper">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($m['title']); ?>">
                        <div class="play-overlay"><i class="fas fa-play"></i></div>
                    </div>
                    <div class="movie-info">
                        <h3 class="movie-title"><?php echo sanitize($m['title']); ?></h3>
                        <div class="movie-subinfo">
                            <span style="font-size:0.75rem; color:var(--text-muted);"><i class="far fa-clock"></i> Watched <?php echo timeAgo($m['watch_time']); ?></span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:3rem; text-align:center; border-radius:var(--radius-lg);">
        <i class="fas fa-history" style="font-size:3rem; color:var(--text-muted); margin-bottom:1rem;"></i>
        <h3 style="color:var(--text-bright);">No watch history yet</h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;">Start watching movies to track your progress automatically.</p>
        <a href="<?php echo SITE_URL; ?>/index.php?page=home" class="btn btn-primary">Start Watching</a>
    </div>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
