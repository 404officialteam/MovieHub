<?php
$pageTitle = sanitize($movie['title']) . ' (' . $movie['year'] . ')';
$pageDescription = sanitize($movie['description']);
$ogTags = renderOgTags($movie['title'], $movie['description'], $movie['poster'], SITE_URL . '/index.php?page=movie&slug=' . $movie['slug']);
$jsonLdSchema = getJsonLdSchema($movie);
require_once BASE_PATH . '/includes/header.php';
?>

<div class="movie-details-hero">
    <div class="details-poster">
        <img src="<?php echo !empty($movie['poster']) ? sanitize($movie['poster']) : DEFAULT_POSTER; ?>" alt="<?php echo sanitize($movie['title']); ?>">
    </div>
    <div class="details-content">
        <h1 style="font-family:var(--font-heading); font-size:2.4rem; font-weight:800; color:var(--text-bright); margin-bottom:0.5rem;">
            <?php echo sanitize($movie['title']); ?> <span style="font-size:1.5rem; color:var(--text-muted); font-weight:400;">(<?php echo $movie['year']; ?>)</span>
        </h1>
        
        <div style="display:flex; flex-wrap:wrap; gap:1rem; align-items:center; margin-bottom:1.5rem;">
            <span style="background:var(--accent-gold); color:#000; font-weight:800; padding:0.2rem 0.6rem; border-radius:6px; font-size:0.9rem;">
                IMDb <?php echo number_format($movie['rating'], 1); ?>
            </span>
            <span style="color:var(--text-muted); font-size:0.9rem;"><i class="far fa-clock"></i> <?php echo sanitize($movie['duration']); ?></span>
            <span style="color:var(--text-muted); font-size:0.9rem;"><i class="fas fa-globe"></i> <?php echo sanitize($movie['country']); ?></span>
            <span style="color:var(--text-muted); font-size:0.9rem;"><i class="fas fa-language"></i> <?php echo sanitize($movie['language']); ?></span>
            <span class="quality-badge" style="position:static;"><?php echo sanitize($movie['quality']); ?></span>
        </div>

        <!-- Genres List -->
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1.5rem;">
            <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=<?php echo $cat['slug']; ?>" class="btn btn-secondary btn-sm" style="border-radius:20px;">
                    <i class="<?php echo $cat['icon']; ?>"></i> <?php echo sanitize($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <p style="font-size:1rem; color:var(--text-muted); margin-bottom:2rem; line-height:1.7;">
            <?php echo sanitize($movie['description']); ?>
        </p>

        <div style="display:flex; gap:1rem; flex-wrap:wrap;">
            <a href="<?php echo SITE_URL; ?>/index.php?page=watch&slug=<?php echo $movie['slug']; ?>" class="btn btn-primary">
                <i class="fas fa-play"></i> Watch Now
            </a>
            <?php if (!empty($movie['trailer_url'])): ?>
                <button id="openTrailerBtn" class="btn btn-secondary" data-trailer="<?php echo sanitize($movie['trailer_url']); ?>">
                    <i class="fas fa-film"></i> Watch Trailer
                </button>
            <?php endif; ?>
            <button id="favoriteToggleBtn" class="btn btn-secondary <?php echo $isFavorite ? 'active' : ''; ?>" data-id="<?php echo $movie['id']; ?>">
                <i class="<?php echo $isFavorite ? 'fas' : 'far'; ?> fa-heart" style="<?php echo $isFavorite ? 'color:var(--accent);' : ''; ?>"></i> 
                <?php echo $isFavorite ? 'In Favorites' : 'Add to Favorites'; ?>
            </button>
        </div>
    </div>
</div>

<!-- Trailer Lightbox Modal -->
<div id="trailerModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.9); z-index:2000; align-items:center; justify-content:center; padding:2rem;">
    <div style="position:relative; width:100%; max-width:900px; background:#000; border-radius:var(--radius-lg); overflow:hidden;">
        <button id="closeTrailerBtn" style="position:absolute; top:15px; right:15px; background:rgba(255,255,255,0.2); border:none; color:#fff; width:36px; height:36px; border-radius:50%; cursor:pointer; z-index:10; font-size:1.2rem;">&times;</button>
        <div style="position:relative; padding-top:56.25%;">
            <iframe id="trailerIframe" style="position:absolute; inset:0; width:100%; height:100%; border:none;" allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- Recommended Movies -->
<?php if (!empty($relatedMovies)): ?>
<section style="margin-bottom:3rem;">
    <h2 class="section-title" style="margin-bottom:1.5rem;"><i class="fas fa-thumbs-up"></i> Recommended For You</h2>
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

<!-- Comments Section -->
<section style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:2rem;">
    <h3 style="font-family:var(--font-heading); font-size:1.4rem; color:var(--text-bright); margin-bottom:1.5rem; display:flex; align-items:center; gap:0.6rem;">
        <i class="fas fa-comments" style="color:var(--primary);"></i> User Comments (<?php echo count($comments); ?>)
    </h3>

    <?php if (isLoggedIn()): ?>
        <form action="<?php echo SITE_URL; ?>/api/comments.php" method="POST" style="margin-bottom:2rem;">
            <input type="hidden" name="movie_id" value="<?php echo $movie['id']; ?>">
            <div style="display:flex; gap:1rem;">
                <textarea name="comment" rows="3" placeholder="Share your thoughts on this movie..." required style="flex:1; background:var(--bg-secondary); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:1rem; color:#fff; font-family:inherit; outline:none;"></textarea>
            </div>
            <div style="text-align:right; margin-top:0.8rem;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i> Post Comment</button>
            </div>
        </form>
    <?php else: ?>
        <div style="background:var(--bg-glass); border:1px solid var(--border-color); padding:1rem; border-radius:var(--radius-md); text-align:center; margin-bottom:2rem;">
            Please <a href="<?php echo SITE_URL; ?>/index.php?page=login" style="color:var(--primary); font-weight:700;">Sign In</a> to join the conversation.
        </div>
    <?php endif; ?>

    <div style="display:flex; flex-direction:column; gap:1rem;">
        <?php foreach ($comments as $c): ?>
            <div style="display:flex; gap:1rem; background:var(--bg-secondary); border:1px solid var(--border-color); padding:1rem; border-radius:var(--radius-md);">
                <img src="<?php echo !empty($c['avatar']) ? sanitize($c['avatar']) : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=80&auto=format&fit=crop'; ?>" alt="Avatar" style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                <div style="flex:1;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.4rem;">
                        <span style="font-weight:700; color:var(--text-bright);"><?php echo sanitize($c['username']); ?></span>
                        <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo timeAgo($c['created_at']); ?></span>
                    </div>
                    <p style="font-size:0.95rem; color:var(--text-main);"><?php echo sanitize($c['comment']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
