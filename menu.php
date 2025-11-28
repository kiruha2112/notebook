<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

function getMenu()
{
    $currentPage = $_GET['page'] ?? 'view';
    $currentSort = $_GET['sort'] ?? 'created';

    $pages = [
        'view'   => 'Просмотр',
        'add'    => 'Добавление записи',
        'edit'   => 'Редактирование записи',
        'delete' => 'Удаление записи',
    ];

    if (!array_key_exists($currentPage, $pages)) {
        $currentPage = 'view';
    }

    ob_start();

    echo '<div class="menu">';
    foreach ($pages as $key => $label) {
        $class = 'menu-link' . ($currentPage === $key ? ' active' : '');
        echo '<a class="' . $class . '" href="index.php?page=' . $key . '">' . htmlspecialchars($label) . '</a>';
    }
    echo '</div>';

    if ($currentPage === 'view') {
        $sortItems = [
            'created'   => 'По дате добавления',
            'last_name' => 'По фамилии',
            'birthdate' => 'По дате рождения',
        ];

        echo '<div class="submenu">';
        foreach ($sortItems as $key => $label) {
            $class = 'submenu-link' . ($currentSort === $key ? ' active' : '');
            echo '<a class="' . $class . '" href="index.php?page=view&sort=' . $key . '">' . htmlspecialchars($label) . '</a>';
        }
        echo '</div>';
    }

    return ob_get_clean();
}
