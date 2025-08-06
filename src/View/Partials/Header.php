<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Blog PHP MVC</title>
    <!-- Bootstrap CSS i ikony -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<header class="bg-primary text-white py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="display-6 mb-0">PHP Mini Blog</h1>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link text-white" href="/mini-blog-mvc/public/index.php">Home</a>
                </li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/mini-blog-mvc/public/index.php?action=create">Admin</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <span class="nav-link disabled text-muted">Admin</span>
                    </li>
                <?php endif; ?>
                <?php if (isset($_SESSION['userId'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/mini-blog-mvc/public/index.php?action=logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/mini-blog-mvc/public/index.php?action=login">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>
<main class="flex-grow-1 container py-4">
