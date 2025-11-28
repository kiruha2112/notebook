<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

$pdo = getPDOConnection();

echo '<h2>Удаление записи</h2>';

$message = '';

if (isset($_GET['id'])) {
    $recordId = (int)$_GET['id'];

    $stmt = $pdo->prepare("SELECT last_name FROM contacts WHERE id = :id");
    $stmt->execute([':id' => $recordId]);
    $record = $stmt->fetch();

    if ($record) {
        $lastName = $record['last_name'];

        $delStmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
        $delStmt->execute([':id' => $recordId]);

        $message = '<p class="success">Запись с фамилией '
            . htmlspecialchars($lastName)
            . ' удалена.</p>';
    } else {
        $message = '<p class="error">Запись не найдена.</p>';
    }
}

echo $message;

$stmt = $pdo->query("
    SELECT id, last_name, first_name, middle_name
    FROM contacts
    ORDER BY last_name ASC, first_name ASC
");
$contacts = $stmt->fetchAll();

if (!$contacts) {
    echo '<p>Записей пока нет.</p>';
    return;
}

echo '<ul>';
foreach ($contacts as $contact) {
    $href = 'index.php?page=delete&id=' . (int)$contact['id'];
    $fullName = trim($contact['last_name'] . ' ' . $contact['first_name'] . ' ' . $contact['middle_name']);
    echo '<li><a href="' . $href . '">' . htmlspecialchars($fullName) . '</a></li>';
}
echo '</ul>';