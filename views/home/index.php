<!DOCTYPE html>
<html lang="<?= $xoops_langcode ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Evoopz' ?></title>
    
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?= XOOPS_URL ?>/themes/default/css/style.css">
</head>
<body class="theme-default">
    
    <!-- Header -->
    <header class="xoops-header">
        <div class="container">
            <h1 class="site-title">
                <a href="<?= XOOPS_URL ?>"><?= $xoops_sitename ?? 'Evoopz' ?></a>
            </h1>
            
            <nav class="user-menu">
                <?php if (isset($xoops_user)): ?>
                    <span>Welcome, <?= $xoops_user->getVar('uname') ?></span>
                    <a href="<?= XOOPS_URL ?>/user.php">Profile</a>
                    <a href="<?= XOOPS_URL ?>/user.php?op=logout">Logout</a>
                <?php else: ?>
                    <a href="<?= XOOPS_URL ?>/user.php">Login</a>
                    <a href="<?= XOOPS_URL ?>/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="xoops-main">
        <div class="container">
            <!-- Page Header -->
            <div class="content">
                <h2><?= $page_title ?? 'Welcome' ?></h2>
                <p><?= $page_description ?? '' ?></p>
            </div>
            
            <!-- News Items -->
            <?php if (isset($news) && !empty($news)): ?>
                <div class="content">
                    <h3>Latest News</h3>
                    
                    <?php foreach ($news as $item): ?>
                        <article class="news-item">
                            <h4>
                                <a href="<?= XOOPS_URL ?>/news.php?id=<?= $item['id'] ?>">
                                    <?= htmlspecialchars($item['title']) ?>
                                </a>
                            </h4>
                            <p class="news-meta">
                                By <?= htmlspecialchars($item['author']) ?> • 
                                <?= $item['date'] ?> • 
                                <span class="category"><?= htmlspecialchars($item['category']) ?></span>
                            </p>
                            <div class="news-content">
                                <?= $item['content'] ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!-- Pagination -->
                <?php if (isset($pagination)): ?>
                    <nav class="pagination">
                        <?php if ($pagination['has_prev']): ?>
                            <a href="?page=<?= $pagination['prev_page'] ?>" class="btn btn-secondary">← Previous</a>
                        <?php endif; ?>
                        
                        <span class="page-info">
                            Page <?= $pagination['current'] ?> of <?= $pagination['total_pages'] ?>
                        </span>
                        
                        <?php if ($pagination['has_next']): ?>
                            <a href="?page=<?= $pagination['next_page'] ?>" class="btn btn-secondary">Next →</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="xoops-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= $xoops_sitename ?? 'Evoopz' ?>. All rights reserved.</p>
            <p>
                Powered by <a href="https://evoopz.org">Evoopz</a> - Evolved CMS
                <br>
                <small>MVC Architecture • Modern Templates • PDO Database</small>
            </p>
        </div>
    </footer>
    
    <!-- Theme JavaScript -->
    <script src="<?= XOOPS_URL ?>/themes/default/js/theme.js"></script>
</body>
</html>
