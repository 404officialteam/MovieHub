<?php
$pageTitle = 'Admin Dashboard';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="display:flex; gap:2rem; align-items:flex-start;">
    <!-- Sidebar Admin Nav -->
    <aside style="width:240px; background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:1.2rem; flex-shrink:0;">
        <h4 style="font-family:var(--font-heading); color:var(--text-bright); margin-bottom:1rem; font-size:1.1rem; border-bottom:1px solid var(--border-color); padding-bottom:0.6rem;">
            <i class="fas fa-crown" style="color:var(--accent-gold);"></i> Admin Panel
        </h4>
        <nav style="display:flex; flex-direction:column; gap:0.4rem;">
            <a href="<?php echo SITE_URL; ?>/index.php?page=admin-dashboard" class="btn btn-secondary btn-sm" style="justify-content:flex-start; background:var(--primary); color:#fff;">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movies" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
                <i class="fas fa-film"></i> Manage Movies
            </a>
            <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-add" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
                <i class="fas fa-plus"></i> Add New Movie
            </a>
            <a href="<?php echo SITE_URL; ?>/index.php?page=home" class="btn btn-secondary btn-sm" style="justify-content:flex-start; margin-top:1rem; color:var(--accent);">
                <i class="fas fa-globe"></i> View Site
            </a>
        </nav>
    </aside>

    <!-- Dashboard Content -->
    <div style="flex:1;">
        <h1 style="font-family:var(--font-heading); font-size:2rem; font-weight:800; color:var(--text-bright); margin-bottom:1.5rem;">
            Dashboard Analytics Overview
        </h1>

        <!-- Stats Cards Grid -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:1.2rem; margin-bottom:2.5rem;">
            <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:1.5rem;">
                <div style="font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;"><i class="fas fa-film"></i> Total Movies</div>
                <div style="font-size:2rem; font-weight:800; color:var(--text-bright);"><?php echo number_format($stats['total_movies']); ?></div>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:1.5rem;">
                <div style="font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;"><i class="fas fa-eye"></i> Total Stream Views</div>
                <div style="font-size:2rem; font-weight:800; color:var(--primary);"><?php echo formatViews($stats['total_views']); ?></div>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:1.5rem;">
                <div style="font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;"><i class="fas fa-users"></i> Registered Users</div>
                <div style="font-size:2rem; font-weight:800; color:var(--accent);"><?php echo number_format($stats['total_users']); ?></div>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:1.5rem;">
                <div style="font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;"><i class="fas fa-comments"></i> User Comments</div>
                <div style="font-size:2rem; font-weight:800; color:var(--accent-gold);"><?php echo number_format($stats['total_comments']); ?></div>
            </div>
        </div>

        <!-- Recent Movies Table -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h3 style="font-family:var(--font-heading); color:var(--text-bright); font-size:1.2rem;">Recently Uploaded Movies</h3>
                <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Movie</a>
            </div>

            <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.9rem;">
                <thead>
                    <tr style="border-bottom:1px solid var(--border-color); color:var(--text-muted);">
                        <th style="padding:0.8rem;">Poster</th>
                        <th style="padding:0.8rem;">Title</th>
                        <th style="padding:0.8rem;">Year</th>
                        <th style="padding:0.8rem;">Rating</th>
                        <th style="padding:0.8rem;">Views</th>
                        <th style="padding:0.8rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMovies as $m): ?>
                        <tr style="border-bottom:1px solid var(--border-color);">
                            <td style="padding:0.8rem;">
                                <img src="<?php echo !empty($m['poster']) ? sanitize($m['poster']) : DEFAULT_POSTER; ?>" style="width:40px; height:55px; object-fit:cover; border-radius:4px;">
                            </td>
                            <td style="padding:0.8rem; font-weight:600; color:var(--text-bright);"><?php echo sanitize($m['title']); ?></td>
                            <td style="padding:0.8rem; color:var(--text-muted);"><?php echo $m['year']; ?></td>
                            <td style="padding:0.8rem; color:var(--accent-gold); font-weight:700;">⭐ <?php echo number_format($m['rating'], 1); ?></td>
                            <td style="padding:0.8rem; color:var(--text-muted);"><?php echo formatViews($m['views']); ?></td>
                            <td style="padding:0.8rem;">
                                <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-edit&id=<?php echo $m['id']; ?>" class="btn btn-secondary btn-sm" style="padding:0.3rem 0.6rem;"><i class="fas fa-pen"></i></a>
                                <a href="<?php echo SITE_URL; ?>/index.php?page=admin-movie-delete&id=<?php echo $m['id']; ?>" class="btn btn-secondary btn-sm" style="padding:0.3rem 0.6rem; color:var(--danger);" onclick="return confirm('Delete movie?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
