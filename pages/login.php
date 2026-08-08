<?php
$pageTitle = 'Sign In';
require_once BASE_PATH . '/includes/header.php';
?>

<div style="max-width:440px; margin:3rem auto; background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:2.5rem; box-shadow:0 20px 40px rgba(0,0,0,0.5);">
    <div style="text-align:center; margin-bottom:2rem;">
        <div class="logo-icon" style="width:50px; height:50px; margin:0 auto 1rem; font-size:1.4rem;"><i class="fas fa-play"></i></div>
        <h1 style="font-family:var(--font-heading); font-size:1.8rem; font-weight:800; color:var(--text-bright);">Welcome Back</h1>
        <p style="color:var(--text-muted); font-size:0.9rem;">Sign in to your MovieHub account</p>
    </div>

    <?php if (!empty($error)): ?>
        <div style="background:rgba(239, 68, 68, 0.15); border:1px solid var(--danger); color:#fca5a5; padding:0.8rem 1rem; border-radius:var(--radius-sm); margin-bottom:1.5rem; font-size:0.9rem;">
            <i class="fas fa-triangle-exclamation"></i> <?php echo sanitize($error); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo SITE_URL; ?>/index.php?page=login" method="POST">
        <div style="margin-bottom:1.2rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.4rem; font-weight:600;">Username or Email</label>
            <input type="text" name="username" required placeholder="Enter username or email" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <div style="margin-bottom:1.5rem;">
            <div style="display:flex; justify-content:space-between; margin-bottom:0.4rem;">
                <label style="font-size:0.85rem; color:var(--text-muted); font-weight:600;">Password</label>
                <a href="#" style="font-size:0.8rem; color:var(--primary);" onclick="alert('Demo reset instructions sent!'); return false;">Forgot password?</a>
            </div>
            <input type="password" name="password" required placeholder="••••••••" style="width:100%; background:var(--bg-secondary); border:1px solid var(--border-color); padding:0.75rem 1rem; border-radius:var(--radius-sm); color:#fff; outline:none;">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:0.8rem;"><i class="fas fa-right-to-bracket"></i> Sign In</button>
    </form>

    <div style="text-align:center; margin-top:1.5rem; font-size:0.9rem; color:var(--text-muted);">
        Don't have an account? <a href="<?php echo SITE_URL; ?>/index.php?page=register" style="color:var(--primary); font-weight:700;">Create one</a>
    </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
