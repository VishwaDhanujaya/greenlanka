<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Largest Root Balled Tree Supplier in Sri Lanka"; ?></title>
    <meta name="description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka is the pioneer and largest supplier of root-balled trees, planting pots, fertilizers, pebbles and stones in Sri Lanka. Over 25 years of service excellence."; ?>">
    
    <!-- Canonical & Social Metadata -->
    <link rel="canonical" href="https://www.greenlankagroup.com/<?php echo (basename($_SERVER['PHP_SELF'], '.php') == 'index') ? '' : basename($_SERVER['PHP_SELF'], '.php'); ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Largest Root Balled Tree Supplier in Sri Lanka"; ?>">
    <meta property="og:description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka is the pioneer and largest supplier of root-balled trees, planting pots, fertilizers, pebbles and stones in Sri Lanka."; ?>">
    <meta property="og:url" content="https://www.greenlankagroup.com/<?php echo (basename($_SERVER['PHP_SELF'], '.php') == 'index') ? '' : basename($_SERVER['PHP_SELF'], '.php'); ?>">
    <meta property="og:site_name" content="Green Lanka">
    <meta property="og:image" content="https://www.greenlankagroup.com/assets/images/common/logo.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Largest Root Balled Tree Supplier in Sri Lanka"; ?>">
    <meta name="twitter:description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka is the pioneer and largest supplier of root-balled trees, planting pots, fertilizers, pebbles and stones in Sri Lanka."; ?>">
    <meta name="twitter:image" content="https://www.greenlankagroup.com/assets/images/common/logo.jpg">
    
    <!-- AlpineJS for easy micro-interactions (collapsible menus, sliders, modals) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom Style Sheet -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="assets/images/common/logo.jpg">
</head>
<body class="flex flex-col min-h-screen">
