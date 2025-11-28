<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

$pdo = getPDOConnection();

$message = '';

$formData = [
    'last_name'   => '',
    'first_name'  => '',
    'middle_name' => '',
    'gender'      => '',
    'birthdate'   => '',
    'phone'       => '',
    'address'     => '',
    'email'       => '',
    'comment'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $field => $value) {
        $formData[$field] = trim($_POST[$field] ?? '');
    }

    if ($formData['last_name'] === '' || $formData['first_name'] === '') {
        $message = '<p class="error">Ошибка: фамилия и имя обязательны.</p>';
    } else {
        $gender = ($formData['gender'] === 'M' || $formData['gender'] === 'F') ? $formData['gender'] : null;

        try {
            $stmt = $pdo->prepare("
                INSERT INTO contacts
                    (last_name, first_name, middle_name, gender, birthdate, phone, address, email, comment)
                VALUES
                    (:last_name, :first_name, :middle_name, :gender, :birthdate, :phone, :address, :email, :comment)
            ");

            $stmt->execute([
                ':last_name'   => $formData['last_name'],
                ':first_name'  => $formData['first_name'],
                ':middle_name' => $formData['middle_name'],
                ':gender'      => $gender,
                ':birthdate'   => $formData['birthdate'] ?: null,
                ':phone'       => $formData['phone'],
                ':address'     => $formData['address'],
                ':email'       => $formData['email'],
                ':comment'     => $formData['comment'],
            ]);

            $message = '<p class="success">Запись добавлена.</p>';

            foreach ($formData as $field => $value) {
                $formData[$field] = '';
            }

        } catch (PDOException $e) {
            $message = '<p class="error">Ошибка: запись не добавлена.</p>';
        }
    }
}
?>

<h2>Добавление записи</h2>

<?php echo $message; ?>

<form method="post">
    <?php
    $fields = [
        'last_name'   => ['label' => 'Фамилия*', 'type' => 'text'],
        'first_name'  => ['label' => 'Имя*', 'type' => 'text'],
        'middle_name' => ['label' => 'Отчество', 'type' => 'text'],
        'birthdate'   => ['label' => 'Дата рождения', 'type' => 'date'],
        'phone'       => ['label' => 'Телефон', 'type' => 'text'],
        'address'     => ['label' => 'Адрес', 'type' => 'text'],
        'email'       => ['label' => 'E-mail', 'type' => 'text'],
    ];

    foreach ($fields as $name => $info) {
        echo '<div class="field">';
        echo '<label for="' . $name . '">' . $info['label'] . '</label>';
        echo '<input type="' . $info['type'] . '" name="' . $name . '" id="' . $name . '" value="' . htmlspecialchars($formData[$name]) . '">';
        echo '</div>';
    }
    ?>

    <div class="field">
        <label for="gender">Пол</label>
        <select name="gender" id="gender">
            <option value="">-- не выбран --</option>
            <option value="M" <?php if ($formData['gender'] === 'M') echo 'selected'; ?>>Мужской</option>
            <option value="F" <?php if ($formData['gender'] === 'F') echo 'selected'; ?>>Женский</option>
        </select>
    </div>

    <div class="field">
        <label for="comment">Комментарий</label>
        <textarea name="comment" id="comment"><?php echo htmlspecialchars($formData['comment']); ?></textarea>
    </div>

    <div class="field">
        <button type="submit">Сохранить</button>
    </div>
</form>