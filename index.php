<?php
header('Content-Type: text/html; charset=UTF-8');
$db_user = 'u82414';
$db_pass = '7011793'; 
$db_name = 'u82414';
$db_host = 'localhost';

try {
    $db = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_PERSISTENT => true, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

$langs_stmt = $db->query("SELECT id, name FROM programming_languages ORDER BY name");
$all_languages = $langs_stmt->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$form_data = $_POST;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fullName = trim($_POST['fullName'] ?? '');
    if (empty($fullName)) {
        $errors['fullName'] = 'ФИО обязательно для заполнения';
    } elseif (mb_strlen($fullName) > 150) {
        $errors['fullName'] = 'ФИО не должно превышать 150 символов';
    } elseif (!preg_match('/^[а-яёА-ЯЁa-zA-Z\s\-]+$/u', $fullName)) {
        $errors['fullName'] = 'ФИО может содержать только буквы, пробелы и дефис';
    }

    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        $errors['email'] = 'Email обязателен для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email';
    }

    $phone = trim($_POST['phone'] ?? '');
    if (!empty($phone) && !preg_match('/^\+?[0-9\s\-\(\)]{10,20}$/', $phone)) {
        $errors['phone'] = 'Введите корректный номер телефона';
    }
    $birth = $_POST['birth'] ?? '';
    if (!empty($birth)) {
        $date_parts = explode('-', $birth);
        if (!checkdate($date_parts[1] ?? 0, $date_parts[2] ?? 0, $date_parts[0] ?? 0)) {
            $errors['birth'] = 'Введите корректную дату рождения';
        }
    }

    $gender = $_POST['gender'] ?? '';
    if (!in_array($gender, ['male', 'female'])) {
        $errors['gender'] = 'Выберите корректное значение пола';
    }
    $selected_langs = $_POST['langs'] ?? [];
    if (!is_array($selected_langs) || empty($selected_langs)) {
        $errors['langs'] = 'Выберите хотя бы один язык программирования';
    } else {
        $valid_ids = array_column($all_languages, 'id');
        foreach ($selected_langs as $lang_id) {
            if (!in_array((int)$lang_id, $valid_ids)) {
                $errors['langs'] = 'Выбран недопустимый язык программирования';
                break;
            }
        }
    }
    $bio = trim($_POST['bio'] ?? '');
    if (!isset($_POST['contract'])) {
        $errors['contract'] = 'Необходимо подтвердить ознакомление с контрактом';
    }
    
    if (!isset($_POST['consent'])) {
        $errors['consent'] = 'Необходимо согласие на обработку персональных данных';
    }
    if (empty($errors)) {
        try {
            $db->beginTransaction();
            $stmt = $db->prepare("
                INSERT INTO applications 
                (full_name, email, phone, birth_date, gender, bio, contract_agreed, data_consent)
                VALUES 
                (:full_name, :email, :phone, :birth_date, :gender, :bio, :contract, :consent)
            ");
            
            $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':phone' => $phone ?: null,
                ':birth_date' => $birth ?: null,
                ':gender' => $gender,
                ':bio' => $bio ?: null,
                ':contract' => 1,
                ':consent' => 1
            ]);
            $application_id = $db->lastInsertId();
            $lang_stmt = $db->prepare("
                INSERT INTO application_languages (application_id, language_id)
                VALUES (:app_id, :lang_id)
            ");
            
            foreach ($selected_langs as $lang_id) {
                $lang_stmt->execute([
                    ':app_id' => $application_id,
                    ':lang_id' => $lang_id
                ]);
            }
            $db->commit();

            header('Location: ?save=1');
            exit();
            
        } catch (PDOException $e) {
            $db->rollBack();
            $errors['database'] = 'Ошибка при сохранении в БД: ' . $e->getMessage();
        }
    }
}

$success_message = '';
if (isset($_GET['save']) && $_GET['save'] == 1) {
    $success_message = '✅ Данные успешно сохранены!';
}

include('form.php');
?>

