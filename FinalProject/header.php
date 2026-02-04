<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and what role they have
$isLoggedIn = isset($_SESSION['user_id']) || isset($_SESSION['admin_id']);
$isAdmin = isset($_SESSION['admin_id']);
$username = $isAdmin ? ($_SESSION['admin_username'] ?? 'Admin') : ($_SESSION['username'] ?? 'Member');

// Get current page for active navigation highlight
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Community Management System</title>
    <link rel="stylesheet" href="/css/header.css">
</head>
<body>
    <div class="main-content">
        <header class="header">
            <div class="header-top">
                <div class="site-title">
                    <div class="logo-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <h1>Community Management System</h1>
                </div>

                <?php if ($isLoggedIn): ?>
                <div class="user-info">
                    <div class="user-badge <?php echo $isAdmin ? 'admin' : ''; ?>">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($username, 0, 1)); ?>
                        </div>
                        <div>
                            <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
                            <span class="role-badge"><?php echo $isAdmin ? 'Administrator' : 'Member'; ?></span>
                        </div>
                    </div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
                <?php endif; ?>
            </div>

            <nav>
                <ul>
                    <li>
                        <a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="about.php" class="<?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            About
                        </a>
                    </li>
                    <li>
                        <a href="trashshed.php" class="<?php echo ($currentPage == 'trashshed.php') ? 'active' : ''; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            Trash Schedule
                        </a>
                    </li>
                    <li>
                        <a href="Reports&Concern.php" class="<?php echo ($currentPage == 'Reports&Concern.php') ? 'active' : ''; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            Reports & Concerns
                        </a>
                    </li>
                    <li>
                        <a href="contact.php" class="<?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            Contact
                        </a>
                    </li>
                    
                    <?php if ($isAdmin): ?>
                    <li>
                        <a href="admin_dashboard.php" class="<?php echo ($currentPage == 'admin_dashboard.php') ? 'active' : ''; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            Admin Dashboard
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
</body>
</html>