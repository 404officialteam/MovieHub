<?php
$pageTitle = 'Add New Movie';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="max-width:850px; margin:0 auto; background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:2rem;">
    <h1 style="font-family:var(--font-heading); font-size:1.8rem; font-weight:800; color:var(--text-bright); margin-bottom:1.5rem;">
        <i class="fas fa-plus-circle" style="color:var(--primary);"></i> Add New Movie
    </h1>

    <?php if (!empty($error)): ?>
        <div style="background:rgba(239, 68, 68, 0.15); border:1px solid var(--danger); color:#fca5a5; padding:0.8rem 1rem; border-radius:var(--radius-sm); margin-bottom:1.5rem;">
            <i class="fas fa-triangle-exclamation"></i> <?php echo sanitize($error); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo SITE_URL; ?>/index.php?page=admin-movie-add" method="POST">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.2rem; margin-bottom:1.2rem;">
            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Title</label>
                <input type="text" name="title" required placeholder="Movie title" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Slug (URL Identifier)</label>
                <input type="text" name="slug" placeholder="movie-title-slug" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>
        </div>

        <div style="margin-bottom:1.2rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Description</label>
            <textarea name="description" rows="4" placeholder="Synopsis & overview..." style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; font-family:inherit; outline:none;"></textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.2rem; margin-bottom:1.2rem;">
            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Poster Image URL</label>
                <input type="url" name="poster" placeholder="https://..." style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Banner Backdrop URL</label>
                <input type="url" name="banner" placeholder="https://..." style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1rem; margin-bottom:1.2rem;">
            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Release Year</label>
                <input type="number" name="year" value="<?php echo date('Y'); ?>" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Quality</label>
                <select name="quality" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
                    <option value="4K">4K Ultra HD</option>
                    <option value="1080p" selected>1080p Full HD</option>
                    <option value="720p">720p HD</option>
                    <option value="CAM">CAM</option>
                </select>
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Duration</label>
                <input type="text" name="duration" placeholder="e.g. 120 min" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">IMDb Rating</label>
                <input type="number" step="0.1" name="rating" value="8.0" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.2rem; margin-bottom:1.2rem;">
            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Country</label>
                <input type="text" name="country" placeholder="e.g. USA, UK" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Language</label>
                <input type="text" name="language" placeholder="e.g. English, Japanese" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>
        </div>

        <div style="margin-bottom:1.2rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Authorized Embed Video Player URL</label>
            <input type="url" name="embed_url" required placeholder="https://www.youtube.com/embed/..." style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <div style="margin-bottom:1.5rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Trailer Video URL</label>
            <input type="url" name="trailer_url" placeholder="https://www.youtube.com/embed/..." style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <div style="margin-bottom:1.8rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.6rem;">Categories & Genres</label>
            <div style="display:flex; flex-wrap:wrap; gap:0.8rem;">
                <?php foreach ($categories as $cat): ?>
                    <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.9rem; background:var(--bg-secondary); padding:0.4rem 0.8rem; border-radius:var(--radius-sm); border:1px solid var(--border-color); cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="<?php echo $cat['id']; ?>">
                        <?php echo sanitize($cat['name']); ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Save Movie Record</button>
        <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movies" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
