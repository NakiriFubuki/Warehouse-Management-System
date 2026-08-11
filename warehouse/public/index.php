<?php
session_start();
require_once dirname(__DIR__) . '/lib/utils.php';
require_once dirname(__DIR__) . '/lib/auth.php';

$page = $_GET['page'] ?? 'items';
$title = 'Warehouse Management System';

// User Manual is public (no login required); other pages need login
if ($page !== 'manual') {
    require_login();
}

ob_start();
switch ($page) {
    case 'dashboard':
        require_admin();
        require_once dirname(__DIR__) . '/routes/dashboard.php';
        break;
    case 'items':
        require_once dirname(__DIR__) . '/routes/items.php';
        break;
    case 'movements':
        require_once dirname(__DIR__) . '/routes/movements.php';
        break;
    case 'reports':
        require_once dirname(__DIR__) . '/routes/reports.php';
        break;
    case 'view':
        require_once dirname(__DIR__) . '/routes/view.php';
        break;
    case 'manual':
        $title = 'User Manual - Warehouse Management System';
        require_once dirname(__DIR__) . '/routes/manual.php';
        break;
    default:
        echo '<p>Page not found</p>';
        break;
}
$content = ob_get_clean();

include dirname(__DIR__) . '/templates/header.php';
echo $content;
include dirname(__DIR__) . '/templates/footer.php';

