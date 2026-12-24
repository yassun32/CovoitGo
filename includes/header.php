<?php
// Default values keep every page safe even if a variable is omitted.
$pageTitle   = $pageTitle ?? 'CovoitGo — Covoiturage fiable et économique au Maroc';
$currentPage = $currentPage ?? '';
$extraCss    = $extraCss ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CovoitGo connecte conducteurs et passagers au Maroc pour des trajets interurbains simples, économiques et sûrs.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Google Fonts: Plus Jakarta Sans (headings) & Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Global design system -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Optional page-specific stylesheet (e.g. home.css or auth.css) -->
    <?php if (!empty($extraCss)): ?>
        <link rel="stylesheet" href="../assets/css/<?= htmlspecialchars($extraCss, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
</head>
<body>
    <a href="#main-content" class="skip-link">Aller au contenu principal</a>

    <header class="site-header" id="site-header">
        <div class="container header-inner">
            <!-- Brand Logo -->
            <a href="index.php" class="brand" aria-label="CovoitGo — Retour à l'accueil">
                <span class="brand-icon" aria-hidden="true">
                    <i data-lucide="car-front"></i>
                </span>
                <span class="brand-text">Covoit<span>Go</span></span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="nav-desktop" aria-label="Navigation principale">
                <a href="index.php" class="nav-link <?= $currentPage === 'home' ? 'is-active' : '' ?>" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?>>
                    Accueil
                </a>
                <a href="index.php#destinations" class="nav-link">Destinations</a>
                <a href="index.php#trajets" class="nav-link">Trajets</a>
                <a href="index.php#comment-ca-marche" class="nav-link">Comment ça marche</a>
                <a href="index.php#avantages" class="nav-link">Avantages</a>
            </nav>

            <!-- Desktop Actions -->
            <div class="header-actions">
                <a href="login.php" class="btn btn-ghost <?= $currentPage === 'login' ? 'is-active' : '' ?>" <?= $currentPage === 'login' ? 'aria-current="page"' : '' ?>>
                    Connexion
                </a>
                <a href="register.php" class="btn btn-primary <?= $currentPage === 'register' ? 'is-active' : '' ?>" <?= $currentPage === 'register' ? 'aria-current="page"' : '' ?>>
                    Inscription
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button
                type="button"
                class="menu-toggle"
                id="menu-toggle"
                aria-expanded="false"
                aria-controls="mobile-nav"
                aria-label="Ouvrir le menu de navigation"
            >
                <i data-lucide="menu" class="icon-menu" aria-hidden="true"></i>
                <i data-lucide="x" class="icon-close" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <nav class="nav-mobile" id="mobile-nav" aria-label="Navigation mobile" hidden>
            <div class="container nav-mobile-inner">
                <a href="index.php" class="nav-mobile-link <?= $currentPage === 'home' ? 'is-active' : '' ?>">Accueil</a>
                <a href="index.php#destinations" class="nav-mobile-link">Destinations</a>
                <a href="index.php#trajets" class="nav-mobile-link">Trajets</a>
                <a href="index.php#comment-ca-marche" class="nav-mobile-link">Comment ça marche</a>
                <a href="index.php#avantages" class="nav-mobile-link">Avantages</a>

                <div class="nav-mobile-actions">
                    <a href="login.php" class="btn btn-secondary btn-block">Connexion</a>
                    <a href="register.php" class="btn btn-primary btn-block">Inscription</a>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content">