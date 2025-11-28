<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

function renderViewer($sort, $currentPage)
{
    $pdo = getPDOConnection();
    $perPage = 10;

    switch ($sort) {
        case 'last_name':
            $orderBy = 'last_name ASC, first_name ASC';
            break;
        case 'birthdate':
            $orderBy = 'birthdate ASC';
            break;
        default:
            $orderBy = 'id ASC';
            $sort = 'created';
            break;
    }

    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $totalRecords = (int)$stmt->fetchColumn();

    if ($totalRecords === 0) {
        return '<p>Записей пока нет.</p>';
    }

    $totalPages = (int)ceil($totalRecords / $perPage);

    $currentPage = max(1, min($currentPage, $totalPages));

    $offset = ($currentPage - 1) * $perPage;

    $sql = "SELECT * FROM contacts ORDER BY $orderBy LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $contacts = $stmt->fetchAll();

    ob_start();

    echo '<table border="1" cellpadding="5" cellspacing="0">';
    
    $headers = ['Фамилия', 'Имя', 'Отчество', 'Пол', 'Дата рождения', 'Телефон', 'Адрес', 'E-mail', 'Комментарий'];
    echo '<tr>';
    foreach ($headers as $header) {
        echo "<th>$header</th>";
    }
    echo '</tr>';

    foreach ($contacts as $contact) {
        echo '<tr>';
        foreach (['last_name','first_name','middle_name','gender','birthdate','phone','address','email'] as $field) {
            echo '<td>' . htmlspecialchars($contact[$field]) . '</td>';
        }
        echo '<td>' . nl2br(htmlspecialchars($contact['comment'])) . '</td>';
        echo '</tr>';
    }

    echo '</table>';

    if ($totalPages > 1) {
        echo '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $class = 'page-link' . ($i === $currentPage ? ' active' : '');
            $href = 'index.php?page=view&sort=' . $sort . '&p=' . $i;
            echo '<a class="' . $class . '" href="' . $href . '">' . $i . '</a>';
        }
        echo '</div>';
    }

    return ob_get_clean();
}
