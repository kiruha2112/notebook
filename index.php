<?php
define('APP', true);

require_once 'config.php';
require_once 'menu.php';

$currentPage = $_GET['page'] ?? 'view';
$validPages  = ['view', 'add', 'edit', 'delete'];

if (!in_array($currentPage, $validPages, true)) {
    $currentPage = 'view';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
    <h1>Записная книжка</h1>

<?php

echo getMenu();
echo '<hr>';

switch ($currentPage) {
    case 'add':
        include 'add.php';
        break;

    case 'edit':
        include 'edit.php';
        break;

    case 'delete':
        include 'delete.php';
        break;

    default:
        require_once 'viewer.php';

        $sort      = $_GET['sort'] ?? 'created';
        $pageNumber = max(1, (int)($_GET['p'] ?? 1));

        echo renderViewer($sort, $pageNumber);
        break;
}
?>

</body>
</html>
