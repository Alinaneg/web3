<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анкета</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if ($success_message): ?>
        <div class="message success" style="display: block; max-width: 750px; margin: 20px auto;">
            <?= $success_message ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="message error" style="display: block; max-width: 750px; margin: 20px auto;">
            <strong>❌ Ошибки заполнения:</strong>
            <ul style="margin-top: 10px; text-align: left;">
                <?php foreach ($errors as $field => $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="form-card">
        <h1 class="form-title">📋 Анкета</h1>
        
     <form method="POST" action="" novalidate>
            <div class="form-row">
                <div class="form-group">
                    <label for="fullName">ФИО *</label>
                    <input type="text" id="fullName" name="fullName" required
                           value="<?= htmlspecialchars($form_data['fullName'] ?? '') ?>"
                           class="<?= isset($errors['fullName']) ? 'error-field' : '' ?>">
                    <?php if (isset($errors['fullName'])): ?>
                        <small class="error-hint"><?= $errors['fullName'] ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($form_data['email'] ?? '') ?>"
                           class="<?= isset($errors['email']) ? 'error-field' : '' ?>">
                    <?php if (isset($errors['email'])): ?>
                        <small class="error-hint"><?= $errors['email'] ?></small>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (999) 123-45-67"
                           value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>"
                           class="<?= isset($errors['phone']) ? 'error-field' : '' ?>">
                    <?php if (isset($errors['phone'])): ?>
                        <small class="error-hint"><?= $errors['phone'] ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="birth">Дата рождения</label>
                    <input type="date" id="birth" name="birth"
                           value="<?= htmlspecialchars($form_data['birth'] ?? '') ?>"
                           class="<?= isset($errors['birth']) ? 'error-field' : '' ?>">
                    <?php if (isset($errors['birth'])): ?>
                        <small class="error-hint"><?= $errors['birth'] ?></small>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-group">
                <label>Пол</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="male" 
                               <?= (!isset($form_data['gender']) || $form_data['gender'] == 'male') ? 'checked' : '' ?>>
                        Мужской
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="female"
                               <?= (isset($form_data['gender']) && $form_data['gender'] == 'female') ? 'checked' : '' ?>>
                        Женский
                    </label>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <small class="error-hint"><?= $errors['gender'] ?></small>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="langs">Любимые языки программирования *</label>
                <select id="langs" name="langs[]" multiple size="4"
                        class="<?= isset($errors['langs']) ? 'error-field' : '' ?>">
                    <?php 
                    $selected_langs = $form_data['langs'] ?? [];
                    foreach ($all_languages as $lang): 
                    ?>
                        <option value="<?= $lang['id'] ?>" 
                            <?= in_array($lang['id'], $selected_langs) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lang['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="hint">Зажмите Ctrl/Cmd для выбора нескольких</small>
                <?php if (isset($errors['langs'])): ?>
                    <small class="error-hint"><?= $errors['langs'] ?></small>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="bio">Биография</label>
                <textarea id="bio" name="bio" rows="3" placeholder="Расскажите о себе..."><?= htmlspecialchars($form_data['bio'] ?? '') ?></textarea>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" id="contract" name="contract" required
                       <?= isset($form_data['contract']) ? 'checked' : '' ?>
                       class="<?= isset($errors['contract']) ? 'error-field' : '' ?>">
                <label for="contract">С контрактом ознакомлен(а) *</label>
            </div>
            <?php if (isset($errors['contract'])): ?>
                <small class="error-hint" style="display: block; margin-top: -10px; margin-bottom: 10px;"><?= $errors['contract'] ?></small>
            <?php endif; ?>
            
            <div class="checkbox-group">
                <input type="checkbox" id="consent" name="consent" required
                       <?= isset($form_data['consent']) ? 'checked' : '' ?>
                       class="<?= isset($errors['consent']) ? 'error-field' : '' ?>">
                <label for="consent">Я согласен на обработку персональных данных *</label>
            </div>
            <?php if (isset($errors['consent'])): ?>
                <small class="error-hint" style="display: block; margin-top: -10px; margin-bottom: 10px;"><?= $errors['consent'] ?></small>
            <?php endif; ?>
            
            <button type="submit" class="btn-submit">Отправить</button>
        </form>
    </div>
</body>

</html>
