<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? sanitize($pageTitle) . ' - ' . SITE_NAME : SITE_NAME . ' - Watch Free Movies & TV Series Online'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? sanitize($pageDescription) : 'Stream HD movies and series with fast servers, dark mode, and zero hassle.'; ?>">
    
    <!-- SEO & Open Graph Tags -->
    <?php 
    if (isset($ogTags)) {
        echo $ogTags;
    }
    if (isset($jsonLdSchema)) {
        echo '<script type="application/ld+json">' . $jsonLdSchema . '</script>';
    }
    ?>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/navbar.php'; ?>
<main class="main-content">
