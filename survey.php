<?php
date_default_timezone_set('Europe/Kyiv');

$isSubmitted = false;
$submitTime = '';
$savedFileName = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['respondent_name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['respondent_email'] ?? ''));
    $favoriteDrink = htmlspecialchars(trim($_POST['favorite_drink'] ?? 'Не вказано'));
    $desserts = isset($_POST['desserts']) && is_array($_POST['desserts'])
        ? implode(', ', array_map('htmlspecialchars', $_POST['desserts']))
        : 'Не обрано';
    $visitFrequency = htmlspecialchars(trim($_POST['visit_frequency'] ?? 'Не вказано'));
    $suggestions = htmlspecialchars(trim($_POST['suggestions'] ?? 'Без побажань'));

    if ($name !== '' && $email !== '') {
        $isSubmitted = true;
        $submitTime = date('d.m.Y H:i:s');
        $fileTimestamp = date('Y-m-d_H-i-s');

        $surveyDir = __DIR__ . '/survey';
        if (!is_dir($surveyDir)) {
            mkdir($surveyDir, 0777, true);
        }

        $savedFileName = "survey_{$fileTimestamp}.txt";
        $filePath = $surveyDir . '/' . $savedFileName;

        $content = "=== ОПИТУВАННЯ ГОСТЕЙ КАВ'ЯРНІ COFFEE TIME ===\n";
        $content .= "Дата та час заповнення: {$submitTime}\n";
        $content .= "----------------------------------------------\n";
        $content .= "Ім'я респондента: {$name}\n";
        $content .= "Email респондента: {$email}\n\n";
        $content .= "1. Улюблений напій з меню: {$favoriteDrink}\n";
        $content .= "2. Які десерти чи перекуси цікавлять: {$desserts}\n";
        $content .= "3. Як часто плануєте відвідувати Coffee Time: {$visitFrequency}\n";
        $content .= "4. Побажання та відгуки:\n{$suggestions}\n";
        $content .= "==============================================\n";

        if (file_put_contents($filePath, $content) === false) {
            $errorMsg = 'Не вдалося записати файл у папку survey.';
            $isSubmitted = false;
        }
    } else {
        $errorMsg = 'Будь ласка, заповніть ім’я та email.';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Coffee Time — Опитування</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .survey-form .form-group {
            margin-bottom: 20px;
        }

        .survey-form .field-label {
            display: block;
            font-weight: 600;
            color: #4a3b32;
            margin-bottom: 8px;
        }

        .survey-form input[type="text"],
        .survey-form input[type="email"],
        .survey-form select,
        .survey-form textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 14px;
            border: 1px solid #e2ddd9;
            border-radius: 6px;
            background-color: #f9f7f3;
            color: #333;
            font-family: inherit;
            font-size: 1rem;
        }

        .survey-form input:focus,
        .survey-form select:focus,
        .survey-form textarea:focus {
            outline: none;
            border-color: #4a3b32;
            background-color: #fff;
        }

        .survey-form .choice-box {
            background-color: #f9f7f3;
            border: 1px solid #e2ddd9;
            border-radius: 6px;
            padding: 12px 15px;
        }

        .survey-form .choice-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            cursor: pointer;
        }

        .survey-form .choice-item:last-child {
            margin-bottom: 0;
        }

        .survey-form .submit-btn {
            background-color: #4a3b32;
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .survey-form .submit-btn:hover {
            background-color: #2c231d;
        }

        .survey-form .submit-btn:active {
            transform: scale(0.98);
        }

        .notice-success {
            background-color: #f1ede9;
            border-left: 4px solid #4a3b32;
            padding: 18px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .notice-error {
            background-color: #fdf2f2;
            border-left: 4px solid #b91c1c;
            color: #991b1b;
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <header class="header">
        <h1 class="site-title">☕ Coffee Time</h1>
        <p class="site-desc">Анкета для гостей кав'ярні</p>
    </header>

    <nav class="top-nav">
        <ul class="nav-menu">
            <li><a href="index.html" class="nav-link">Головна</a></li>
            <li><a href="about.html" class="nav-link">Про нас</a></li>
            <li><a href="menu.html" class="nav-link">Меню</a></li>
            <li><a href="contacts.html" class="nav-link">Контакти</a></li>
            <li><a href="survey.php" class="nav-link">Опитування</a></li>
        </ul>
    </nav>

    <div class="layout-main">

        <main class="content">
            <h2 class="section-title">Опитування відвідувачів</h2>
            <p>Розкажіть, що вам подобається у <strong>Coffee Time</strong> та яким ви хочете бачити наше меню.</p>

            <?php if ($errorMsg !== ''): ?>
                <div class="notice-error"><?= $errorMsg ?></div>
            <?php endif; ?>

            <?php if ($isSubmitted): ?>
                <div class="notice-success">
                    <h3>Дякуємо за участь, <?= $name ?>!</h3>
                    <p><strong>Дата та час заповнення:</strong> <?= $submitTime ?></p>
                    <p><strong>Збережений файл:</strong> <code>survey/<?= $savedFileName ?></code></p>
                </div>
                <p><a href="survey.php">Заповнити форму ще раз</a></p>
            <?php else: ?>
                <form action="survey.php" method="POST" class="survey-form">
                    <div class="form-group">
                        <label class="field-label" for="respondent_name">Ваше ім'я *</label>
                        <input type="text" id="respondent_name" name="respondent_name" required placeholder="Наприклад, Олександр">
                    </div>

                    <div class="form-group">
                        <label class="field-label" for="respondent_email">Ваш Email *</label>
                        <input type="email" id="respondent_email" name="respondent_email" required placeholder="name@example.com">
                    </div>

                    <div class="form-group">
                        <label class="field-label" for="favorite_drink">1. Який напій з меню ви обираєте найчастіше?</label>
                        <select id="favorite_drink" name="favorite_drink">
                            <option value="Еспресо">Еспресо</option>
                            <option value="Американо">Американо</option>
                            <option value="Капучино">Капучино</option>
                            <option value="Лате">Лате</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <span class="field-label">2. Які позиції з десертів та перекусів вас цікавлять?</span>
                        <div class="choice-box">
                            <label class="choice-item"><input type="checkbox" name="desserts[]" value="Чізкейк"> Чізкейк</label>
                            <label class="choice-item"><input type="checkbox" name="desserts[]" value="Шоколадний торт"> Шоколадний торт</label>
                            <label class="choice-item"><input type="checkbox" name="desserts[]" value="Круасан"> Круасан</label>
                            <label class="choice-item"><input type="checkbox" name="desserts[]" value="Маффін"> Маффін</label>
                            <label class="choice-item"><input type="checkbox" name="desserts[]" value="Сендвічі, тости та паніні"> Сендвічі, тости та паніні</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <span class="field-label">3. Як часто ви плануєте заходити до Coffee Time?</span>
                        <div class="choice-box">
                            <label class="choice-item"><input type="radio" name="visit_frequency" value="Щодня" checked> Щодня</label>
                            <label class="choice-item"><input type="radio" name="visit_frequency" value="Кілька разів на тиждень"> Кілька разів на тиждень</label>
                            <label class="choice-item"><input type="radio" name="visit_frequency" value="На вихідних"> На вихідних</label>
                            <label class="choice-item"><input type="radio" name="visit_frequency" value="Рідко / вперше"> Рідко / вперше</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="field-label" for="suggestions">4. Ваші побажання щодо кав'ярні, напоїв або графіку роботи</label>
                        <textarea id="suggestions" name="suggestions" rows="4" placeholder="Напишіть ваш коментар..."></textarea>
                    </div>

                    <button type="submit" class="submit-btn">Надіслати відповідь</button>
                </form>
            <?php endif; ?>
        </main>

    </div>

    <footer class="footer">
        <p>© 2026 Coffee Time</p>
        <p>Наша кава — ваш гарний настрій!</p>
    </footer>

</body>
</html>