<?php
/**
 * header.php - the top part shared by every page:
 * the <head>, the navigation bar and the banner.
 *
 * Before including it, a page can set these variables:
 *   $pageTitle   - text for the browser tab
 *   $activePage  - 'records' or 'add' (highlights that menu link)
 *   $bannerLabel - tiny gold label above the title
 *   $bannerTitle - big title in the banner
 *   $bannerText  - small sentence under the title
 */
$pageTitle   = $pageTitle   ?? 'Library Book Inventory';
$activePage  = $activePage  ?? '';
$bannerLabel = $bannerLabel ?? 'Welcome';
$bannerTitle = $bannerTitle ?? 'Library Book Inventory';
$bannerText  = $bannerText  ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Library Book Inventory</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">&#128214; Library Book Inventory</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link <?= $activePage === 'records' ? 'active' : '' ?>" href="index.php">Book Records</a>
            <a class="nav-link <?= $activePage === 'add' ? 'active' : '' ?>" href="create.php">Add Book</a>
        </div>
    </div>
</nav>

<header class="shop-banner">
    <div class="container">
        <p class="eyebrow"><?= e($bannerLabel) ?></p>
        <h1><?= e($bannerTitle) ?></h1>
        <?php if ($bannerText !== ''): ?>
            <p class="banner-text"><?= e($bannerText) ?></p>
        <?php endif; ?>
    </div>
</header>

<main class="container page-content">