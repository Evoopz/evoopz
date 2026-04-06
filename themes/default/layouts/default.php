<!DOCTYPE html>
<html lang="<?= $xoops_langcode ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $xoops_sitename ?> - <?= $xoops_pagetitle ?? 'Welcome' ?></title>
    
    <!-- Theme CSS -->
    <?php if ($theme_css_files ?? []): ?>
        <?php foreach ($theme_css_files as $css): ?>
            <link rel="stylesheet" href="<?= XOOPS_URL ?>/themes/default/css/<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Module CSS -->
    <?php if (isset($xoops_module) && $xoops_module->getVar('dirname')): ?>
        <link rel="stylesheet" href="<?= XOOPS_URL ?>/modules/<?= $xoops_module->getVar('dirname') ?>/style.css">
    <?php endif; ?>
    
    <!-- Custom CSS -->
    <?php if (isset($xoops_custom_css)): ?>
        <style><?= $xoops_custom_css ?></style>
    <?php endif; ?>
</head>
<body class="theme-default <?= $xoops_body_class ?? '' ?>">
    
    <!-- Header -->
    <header class="xoops-header">
        <div class="container">
            <h1 class="site-title">
                <a href="<?= XOOPS_URL ?>"><?= $xoops_sitename ?></a>
            </h1>
            
            <!-- User Menu -->
            <?php if (isset($xoops_user)): ?>
                <nav class="user-menu">
                    <span>Welcome, <?= $xoops_user->getVar('uname') ?></span>
                    <a href="<?= XOOPS_URL ?>/user.php">Profile</a>
                    <a href="<?= XOOPS_URL ?>/user.php?op=logout">Logout</a>
                </nav>
            <?php else: ?>
                <nav class="user-menu">
                    <a href="<?= XOOPS_URL ?>/user.php">Login</a>
                    <a href="<?= XOOPS_URL ?>/register.php">Register</a>
                </nav>
            <?php endif; ?>
        </div>
    </header>
    
    <!-- Main Navigation -->
    <?php if (isset($xoops_module) && $xoops_module->getVar('hasmain')): ?>
        <nav class="main-nav">
            <div class="container">
                <?php
                // This would be populated by the module system
                if (function_exists('xoops_mainmenu')) {
                    xoops_mainmenu();
                }
                ?>
            </div>
        </nav>
    <?php endif; ?>
    
    <!-- Content Area -->
    <main class="xoops-main">
        <div class="container">
            <!-- Breadcrumbs -->
            <?php if (isset($xoops_breadcrumbs)): ?>
                <nav class="breadcrumbs">
                    <?php foreach ($xoops_breadcrumbs as $i => $breadcrumb): ?>
                        <?php if ($i > 0): ?>
                            <span class="separator">›</span>
                        <?php endif; ?>
                        <a href="<?= $breadcrumb['url'] ?>"><?= $breadcrumb['name'] ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
            
            <!-- Module Content -->
            <div class="content">
                <?= $content ?? '' ?>
            </div>
        </div>
    </main>
    
    <!-- Side Blocks -->
    <?php if (isset($xoops_showblocks) && $xoops_showblocks): ?>
        <aside class="xoops-sidebar">
            <div class="container">
                <?php
                // Left blocks
                if (function_exists('xoops_show_left_blocks')) {
                    xoops_show_left_blocks();
                }
                ?>
            </div>
        </aside>
    <?php endif; ?>
    
    <!-- Footer -->
    <footer class="xoops-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= $xoops_sitename ?>. All rights reserved.</p>
            <p>
                Powered by <a href="https://xoops.org">XOOPS</a> - RebornX Edition
            </p>
        </div>
    </footer>
    
    <!-- Theme JavaScript -->
    <?php if ($theme_js_files ?? []): ?>
        <?php foreach ($theme_js_files as $js): ?>
            <script src="<?= XOOPS_URL ?>/themes/default/js/<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Module JavaScript -->
    <?php if (isset($xoops_module) && $xoops_module->getVar('dirname')): ?>
        <script src="<?= XOOPS_URL ?>/modules/<?= $xoops_module->getVar('dirname') ?>/script.js"></script>
    <?php endif; ?>
    
    <!-- Custom JavaScript -->
    <?php if (isset($xoops_custom_js)): ?>
        <script><?= $xoops_custom_js ?></script>
    <?php endif; ?>
</body>
</html>
