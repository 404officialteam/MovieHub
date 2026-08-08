<?php
$pageTitle = 'My Profile & Account Settings';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="max-width:800px; margin:2rem auto;">
    <h1 style="font-family:var(--font-heading); font-size:2rem; font-weight:800; color:var(--text-bright); margin-bottom:1.5rem; display:flex; align-items:center; gap:0.8rem;">
        <i class="fas fa-user-gear" style="color:var(--primary);"></i> Account Settings
    </h1>

    <?php if (!empty($message)): ?>
        <div style="background:rgba(16, 185, 129, 0.15); border:1px solid var(--success); color:#a7f3d0; padding:0.8rem 1rem; border-radius:var(--radius-sm); margin-bottom:1.5rem;">
            <i class="fas fa-circle-check"></i> <?php echo sanitize($message); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div style="background:rgba(239, 68, 68, 0.15); border:1px solid var(--danger); color:#fca5a5; padding:0.8rem 1rem; border-radius:var(--radius-sm); margin-bottom:1.5rem;">
            <i class="fas fa-triangle-exclamation"></i> <?php echo sanitize($error); ?>
        </div>
    <?php endif; ?>

    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:2rem; margin-bottom:2rem;">
        <h3 style="font-family:var(--font-heading); font-size:1.3rem; color:var(--text-bright); margin-bottom:1.5rem;">Edit Profile</h3>
        
        <form action="<?php echo SITE_URL; ?>/index.php?page=profile" method="POST">
            <input type="hidden" name="update_profile" value="1">

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Username</label>
                <input type="text" name="username" value="<?php echo sanitize($user['username']); ?>" required style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Email Address</label>
                <input type="email" name="email" value="<?php echo sanitize($user['email']); ?>" required style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div style="margin-bottom:1.5rem;">
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Avatar Image URL</label>
                <input type="url" name="avatar" value="<?php echo sanitize($user['avatar']); ?>" placeholder="https://example.com/avatar.jpg" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </form>
    </div>

    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:2rem;">
        <h3 style="font-family:var(--font-heading); font-size:1.3rem; color:var(--text-bright); margin-bottom:1.5rem;">Change Password</h3>
        
        <form action="<?php echo SITE_URL; ?>/index.php?page=profile" method="POST">
            <input type="hidden" name="change_password" value="1">

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">Current Password</label>
                <input type="password" name="current_password" required style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <div style="margin-bottom:1.5rem;">
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem;">New Password</label>
                <input type="password" name="new_password" required style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
            </div>

            <button type="submit" class="btn btn-secondary"><i class="fas fa-key"></i> Update Password</button>
        </form>
    </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
