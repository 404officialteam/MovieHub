<?php
$pageTitle = 'Manage Movies Catalog';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 style="font-family:var(--font-heading); font-size:2rem; font-weight:800; color:var(--text-bright);">
        <i class="fas fa-film" style="color:var(--primary);"></i> Movies Catalog Management
    </h1>
    <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-add" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Movie</a>
</div>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:1.5rem;">
    <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.9rem;">
        <thead>
            <tr style="border-bottom:1px solid var(--border-color); color:var(--text-muted);">
                <th style="padding:0.8rem;">ID</th>
                <th style="padding:0.8rem;">Poster</th>
                <th style="padding:0.8rem;">Title</th>
                <th style="padding:0.8rem;">Year</th>
                <th style="padding:0.8rem;">Quality</th>
                <th style="padding:0.8rem;">Rating</th>
                <th style="padding:0.8rem;">Views</th>
                <th style="padding:0.8rem;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movies as $m): ?>
                <tr style="border-bottom:1px solid var(--border-color);">
                    <td style="padding:0.8rem; color:var(--text-muted);"><?php echo $m['id']; ?></td>
                    <td style="padding:0.8rem;">
                        <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" style="width:40px; height:55px; object-fit:cover; border-radius:4px;">
                    </td>
                    <td style="padding:0.8rem; font-weight:600; color:var(--text-bright);"><?php echo sanitize($m['title']); ?></td>
                    <td style="padding:0.8rem; color:var(--text-muted);"><?php echo $m['year']; ?></td>
                    <td style="padding:0.8rem;"><span class="quality-badge" style="position:static;"><?php echo sanitize($m['quality']); ?></span></td>
                    <td style="padding:0.8rem; color:var(--accent-gold); font-weight:700;">⭐ <?php echo number_format($m['rating'], 1); ?></td>
                    <td style="padding:0.8rem; color:var(--text-muted);"><?php echo formatViews($m['views']); ?></td>
                    <td style="padding:0.8rem;">
                        <a href="<?php echo SITE_URL; ?>/index.php?page=movie&slug=<?php echo $m['slug']; ?>" class="btn btn-secondary btn-sm" style="padding:0.3rem 0.6rem;" target="_blank"><i class="fas fa-eye"></i></a>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-edit&id=<?php echo $m['id']; ?>" class="btn btn-secondary btn-sm" style="padding:0.3rem 0.6rem;"><i class="fas fa-pen"></i></a>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-delete&id=<?php echo $m['id']; ?>" class="btn btn-secondary btn-sm" style="padding:0.3rem 0.6rem; color:var(--danger);" onclick="return confirm('Delete movie?');"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
