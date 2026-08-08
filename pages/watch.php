<?php
$pageTitle = 'Watch ' . sanitize($movie['title']) . ($currentEpisode ? ' - Episode ' . $currentEpisode['episode'] : '');
require_once BASE_PATH . '/includes/header.php';
?>

<div style="margin-bottom:1.5rem;">
    <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $movie['slug']; ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-chevron-left"></i> Back to Movie Details
    </a>
</div>

<!-- Theater Responsive Video Player -->
<div class="video-player-container">
    <iframe id="videoPlayerIframe" src="<?php echo sanitize($activeEmbedUrl); ?>" allowfullscreen allow="autoplay; encrypted-media"></iframe>
</div>

<!-- Video Controls & Multi-Server Bar -->
<div class="server-bar">
    <div style="display:flex; align-items:center; gap:1rem;">
        <span style="font-weight:700; color:var(--text-bright); font-size:0.9rem;"><i class="fas fa-server"></i> Fast Mirror Servers:</span>
        <div class="server-list">
            <button class="server-btn active" data-url="<?php echo sanitize($activeEmbedUrl); ?>">Server 1 (HD)</button>
            <button class="server-btn" data-url="<?php echo sanitize($activeEmbedUrl); ?>">Server 2 (Auto)</button>
            <button class="server-btn" data-url="<?php echo sanitize($activeEmbedUrl); ?>">Server 3 (Backup)</button>
        </div>
    </div>

    <div style="display:flex; gap:0.5rem;">
        <button id="favoriteToggleBtn" class="btn btn-secondary btn-sm <?php echo $isFavorite ? 'active' : ''; ?>" data-id="<?php echo $movie['id']; ?>">
            <i class="<?php echo $isFavorite ? 'fas' : 'far'; ?> fa-heart"></i>
        </button>
    </div>
</div>

<!-- Episode List for Series -->
<?php if (!empty($episodes)): ?>
<section style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:1.5rem; margin-bottom:2.5rem;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
        <h3 style="font-family:var(--font-heading); font-size:1.2rem; color:var(--text-bright);"><i class="fas fa-list-ol"></i> Episodes</h3>
        <div style="display:flex; gap:0.5rem;">
            <?php 
            $currEpNum = $currentEpisode ? $currentEpisode['episode'] : 1;
            $prevEp = $currEpNum > 1 ? $currEpNum - 1 : 1;
            $nextEp = $currEpNum < count($episodes) ? $currEpNum + 1 : count($episodes);
            ?>
            <a href="<?php echo SITE_URL; ?>/index.php?page=watch&slug=<?php echo $movie['slug']; ?>&ep=<?php echo $prevEp; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-step-backward"></i> Prev Ep</a>
            <a href="<?php echo SITE_URL; ?>/index.php?page=watch&slug=<?php echo $movie['slug']; ?>&ep=<?php echo $nextEp; ?>" class="btn btn-secondary btn-sm">Next Ep <i class="fas fa-step-forward"></i></a>
        </div>
    </div>
    <div class="episode-grid">
        <?php foreach ($episodes as $ep): ?>
            <a href="<?php echo SITE_URL; ?>/index.php?page=watch&slug=<?php echo $movie['slug']; ?>&ep=<?php echo $ep['episode']; ?>" 
               class="episode-btn <?php echo ($currentEpisode && $currentEpisode['id'] == $ep['id']) ? 'active' : ''; ?>">
                Ep <?php echo $ep['episode']; ?>: <?php echo sanitize($ep['title']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Related Movies -->
<?php if (!empty($relatedMovies)): ?>
<section style="margin-bottom:3rem;">
    <h2 class="section-title" style="margin-bottom:1.5rem;"><i class="fas fa-film"></i> You Might Also Like</h2>
    <div class="movie-grid">
        <?php foreach ($relatedMovies as $m): ?>
            <div class="movie-card">
                <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $m['slug']; ?>">
                    <div class="poster-wrapper">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($m['title']); ?>">
                        <span class="rating-badge"><i class="fas fa-star"></i> <?php echo number_format($m['rating'], 1); ?></span>
                    </div>
                    <div class="movie-info">
                        <h3 class="movie-title"><?php echo sanitize($m['title']); ?></h3>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
