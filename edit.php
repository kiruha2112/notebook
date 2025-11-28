<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

$pdo = getPDOConnection();

echo '<h2>Редактирование записи</h2>';

$message = '';

$stmt = $pdo->query("
    SELECT id, last_name, first_name
    FROM contacts
    ORDER BY last_name ASC, first_name ASC
");
$contacts = $stmt->fetchAll();

if (!$contacts) {
    echo '<p>Записей пока нет.</p>';
    return;
}

$currentId = (int)($_GET['id'] ?? $contacts[0]['id']);

$validIds = array_map(fn($c) => (int)$c['id'], $contacts);

if (!in_array($currentId, $validIds, true)) {
    $currentId = $validIds[0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = (int)($_POST['id'] ?? 0);

    if (in_array($postId, $validIds, true)) {
        $currentId = $postId;

        $fields = ['last_name','first_name','middle_name','gender','birthdate','phone','address','email','comment'];

        $values = [];
        foreach ($fields as $field) {
            $values[$field] = trim($_POST[$field] ?? '');
        }

        if ($values['last_name'] === '' || $values['first_name'] === '') {
            $message = '<p class="error">Ошибка: фамилия и имя обязательны.</p>';
        } else {
            $gender = ($values['gender'] === 'M' || $values['gender'] === 'F') ? $values['gender'] : null;

            try {
                $stmt = $pdo->prepare("
                    UPDATE contacts
                    SET
                        last_name   = :last_name,
                        first_name  = :first_name,
                        middle_name = :middle_name,
                        gender      = :gender,
                        birthdate   = :birthdate,
                        phone       = :phone,
                        address     = :address,
                        email       = :email,
                        comment     = :comment
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':last_name'   => $values['last_name'],
                    ':first_name'  => $values['first_name'],
                    ':middle_name' => $values['middle_name'],
                    ':gender'      => $gender,
                    ':birthdate'   => $values['birthdate'] ?: null,
                    ':phone'       => $values['phone'],
                    ':address'     => $values['address'],
                    ':email'       => $values['email'],
                    ':comment'     => $values['comment'],
                    ':id'          => $currentId,
                ]);

                $message = '<p class="success">Запись обновлена.</p>';
            } catch (PDOException $e) {
                $message = '<p class="error">Ошибка: не удалось обновить запись.</p>';
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
$stmt->execute([':id' => $currentId]);
$current = $stmt->fetch();

if (!$current) {
    echo '<p class="error">Запись не найдена.</p>';
    return;
}

echo '<div class="edit-list">';
foreach ($contacts as $c) {
    $cls = ((int)$c['id'] === $currentId) ? 'current-item' : '';
    $href = 'index.php?page=edit&id=' . (int)$c['id'];
    echo '<a class="' . $cls . '" href="' . $href . '">'
        . htmlspecialchars($c['last_name'] . ' ' . $c['first_name'])
        . '</a> ';
}
echo '</div>';

echo $message;
?>

<form method="post">
    <input type="hidden" name="id" value="<?php echo (int)$currentId; ?>">

    <?php
    $formFields = [
        'last_name'   => 'Фамилия*',
        'first_name'  => 'Имя*',
        'middle_name' => 'Отчество',
        'birthdate'   => 'Дата рождения',
        'phone'       => 'Телефон',
        'address'     => 'Адрес',
        'email'       => 'E-mail',
    ];

    foreach ($formFields as $name => $label) {
        $type = $name === 'birthdate' ? 'date' : 'text';
        echo '<div class="field">';
        echo '<label for="' . $name . '">' . $label . '</label>';
        echo '<input type="' . $type . '" name="' . $name . '" id="' . $name . '" value="' . htmlspecialchars($current[$name]) . '">';
        echo '</div>';
    }
    ?>

    <div class="field">
        <label for="gender">Пол</label>
        <select name="gender" id="gender">
            <option value="">-- не выбран --</option>
            <option value="M" <?php if ($current['gender'] === 'M') echo 'selected'; ?>>Мужской</option>
            <option value="F" <?php if ($current['gender'] === 'F') echo 'selected'; ?>>Женский</option>
        </select>
    </div>

    <div class="field">
        <label for="comment">Комментарий</label>
        <textarea name="comment" id="comment"><?php echo htmlspecialchars($current['comment']); ?></textarea>
    </div>

    <div class="field">
        <button type="submit">Сохранить</button>
    </div>
</form>
