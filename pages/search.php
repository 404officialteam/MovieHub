<?php
$pageTitle = 'Search & Filter Movies';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:2rem; margin-bottom:2.5rem;">
    <h1 style="font-family:var(--font-heading); font-size:1.8rem; font-weight:700; color:var(--text-bright); margin-bottom:1.5rem; display:flex; align-items:center; gap:0.6rem;">
        <i class="fas fa-filter" style="color:var(--primary);"></i> Advanced Search & Filter
    </h1>

    <form action="<?php echo SITE_URL; ?>/index.php" method="GET" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; align-items:end;">
        <input type="hidden" name="page" value="search">
        
        <div>
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Keyword</label>
            <input type="text" name="q" value="<?php echo sanitize($query); ?>" placeholder="Title or keyword..." style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.6rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <div>
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Genre</label>
            <select name="genre" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.6rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
                <option value="">All Genres</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['slug']; ?>" <?php echo $genre === $cat['slug'] ? 'selected' : ''; ?>><?php echo sanitize($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Release Year</label>
            <input type="number" name="year" value="<?php echo sanitize($year); ?>" placeholder="e.g. 2024" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.6rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <div>
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Country</label>
            <input type="text" name="country" value="<?php echo sanitize($country); ?>" placeholder="e.g. USA, Japan" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.6rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-search"></i> Apply Filter</button>
        </div>
    </form>
</div>

<?php if (!empty($movies)): ?>
    <div class="movie-grid">
        <?php foreach ($movies as $m): ?>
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
<?php else: ?>
    <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:3rem; text-align:center; border-radius:var(--radius-lg);">
        <i class="fas fa-search" style="font-size:3rem; color:var(--text-muted); margin-bottom:1rem;"></i>
        <h3 style="color:var(--text-bright);">No matching movies found</h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;">Try adjusting your search criteria or keywords.</p>
    </div>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
