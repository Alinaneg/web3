<?php
// Отправляем браузеру правильную кодировку
header('Content-Type: text/html; charset=UTF-8');

// Параметры подключения к БД (для пользователя u82414)
$db_user = 'u82414';
$db_pass = '7011793'; // Замените на реальный пароль
$db_name = 'u82414';
$db_host = 'localhost';

try {
    // Подключаемся к БД
    $db = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8",
        $db_user,
        $db_pass,
        [PDO::ATTR_PERSISTENT => true, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}

// Массив для сбора ошибок валидации
$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // POST запрос - пока просто выводим полученные данные для отладки
    echo '<div style="background: #e3f2fd; padding: 20px; margin: 20px; border-radius: 10px;">';
    echo '<h3>📦 Получены POST-данные:</h3>';
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';
    
    // Показываем, как приходят множественные выбранные языки
    if (isset($_POST['langs']) && is_array($_POST['langs'])) {
        echo '<p><strong>Выбрано языков:</strong> ' . count($_POST['langs']) . '</p>';
        echo '<p><strong>Значения:</strong> ' . implode(', ', $_POST['langs']) . '</p>';
    }
    
    // Проверяем чекбоксы (они приходят только если отмечены)
    echo '<p><strong>contract:</strong> ' . (isset($_POST['contract']) ? '✅ отмечен' : '❌ не отмечен') . '</p>';
    echo '<p><strong>consent:</strong> ' . (isset($_POST['consent']) ? '✅ отмечен' : '❌ не отмечен') . '</p>';
    
    echo '</div>';
    
    // Здесь потом будем сохранять в БД
    // А пока не делаем редирект, чтобы видеть результат
    // exit();
}

// GET запрос или показ формы после POST (без редиректа)
// Если есть параметр save, показываем сообщение об успехе
if (!empty($_GET['save'])) {
    $success_message = '✅ Спасибо, данные сохранены.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анкета</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Временные стили для отладки */
        .debug-info {
            background: #e3f2fd;
            padding: 20px;
            margin: 20px auto;
            max-width: 750px;
            border-radius: 15px;
            border-left: 5px solid #2196f3;
            font-family: monospace;
        }
        .success-message {
            background: #c8e6c9;
            color: #1b5e20;
            padding: 15px;
            margin: 20px auto;
            max-width: 750px;
            border-radius: 15px;
            border-left: 5px solid #4caf50;
        }
        .error-message {
            background: #ffcdd2;
            color: #b71c1c;
            padding: 15px;
            margin: 20px auto;
            max-width: 750px;
            border-radius: 15px;
            border-left: 5px solid #f44336;
        }
    </style>
</head>
<body>
    <?php if ($success_message): ?>
        <div class="success-message"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="error-message">
            <strong>❌ Ошибки заполнения:</strong>
            <ul style="margin-top: 10px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="form-card">
        <h1 class="form-title">📋 Анкета</h1>
        
        <form method="POST" action="">
            <!-- Основные поля в два столбца -->
            <div class="form-row">
                <div class="form-group">
                    <label for="fullName">ФИО *</label>
                    <input type="text" id="fullName" name="fullName" required
                           value="<?= isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (999) 123-45-67"
                           value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="birth">Дата рождения</label>
                    <input type="date" id="birth" name="birth"
                           value="<?= isset($_POST['birth']) ? htmlspecialchars($_POST['birth']) : '' ?>">
                </div>
            </div>
            
            <!-- Пол -->
            <div class="form-group">
                <label>Пол</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="male" 
                               <?= (!isset($_POST['gender']) || $_POST['gender'] == 'male') ? 'checked' : '' ?>> Мужской
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="female"
                               <?= (isset($_POST['gender']) && $_POST['gender'] == 'female') ? 'checked' : '' ?>> Женский
                    </label>
                </div>
            </div>
            
            <!-- Языки программирования -->
            <div class="form-group">
                <label for="langs">Любимые языки программирования</label>
                <select id="langs" name="langs[]" multiple size="4">
                    <?php
                    $languages = ['Pascal', 'C', 'C++', 'JavaScript', 'PHP', 'Python', 'Java', 'Haskel', 'Clojure', 'Prolog', 'Scala', 'Go'];
                    $selected_langs = isset($_POST['langs']) && is_array($_POST['langs']) ? $_POST['langs'] : [];
                    
                    foreach ($languages as $lang):
                    ?>
                        <option value="<?= $lang ?>" <?= in_array($lang, $selected_langs) ? 'selected' : '' ?>><?= $lang ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="hint">Зажмите Ctrl/Cmd для выбора нескольких</small>
            </div>
            
            <!-- Биография -->
            <div class="form-group">
                <label for="bio">Биография</label>
                <textarea id="bio" name="bio" rows="3" placeholder="Расскажите о себе..."><?= isset($_POST['bio']) ? htmlspecialchars($_POST['bio']) : '' ?></textarea>
            </div>
            
            <!-- Чекбоксы -->
            <div class="checkbox-group">
                <input type="checkbox" id="contract" name="contract" required
                       <?= isset($_POST['contract']) ? 'checked' : '' ?>>
                <label for="contract">С контрактом ознакомлен(а) *</label>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" id="consent" name="consent" required
                       <?= isset($_POST['consent']) ? 'checked' : '' ?>>
                <label for="consent">Я согласен на обработку персональных данных *</label>
            </div>
            
            <button type="submit" class="btn-submit">Отправить</button>
        </form>
    </div>
</body>

</html>
