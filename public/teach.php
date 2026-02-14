<?php
session_start();
require_once 'db.php';

// Проверяем авторизован ли пользователь
$is_logged_in = isset($_SESSION['user_id']);
$user = null;

if ($is_logged_in) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM klient WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Ошибка загрузки пользователя: " . $e->getMessage());
    }
}
// Подключаемся к базе данных
require_once 'db.php';

// Получаем всех преподавателей из БД
try {
    $stmt = $pdo->query("SELECT * FROM teachers ORDER BY last_name, first_name, name");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    $teachers = [];
    $error_message = "Ошибка при загрузке списка преподавателей: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style-teach.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Преподаватели - Танцевальная студия</title>
   
    
</head>
<body>
    <header>
        <a href="index.php"><img src="images/logo.svg" alt="Логотип" class="logo"></a>
        <ul class="links">
            <li><a href="aboutds.php">О нас</a></li>
            <li><a href="typesofdance.php">Направления</a></li>
            <li><a href="teachers.php"><strong>Преподаватели</strong></a></li>
            <li><a href="subscrition.php">Абонементы</a></li>
            <?php if ($is_logged_in && $user): ?>
                    <li><a href="?logout=1" style="color: #ff6b6b;">Выйти</a></li>
                <?php else: ?>
                    <li><a href="auth.php">Войти</a></li>
                <?php endif; ?>
        </ul>
        <button class="burger" id="burger">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </header>

    <section class="teachers-page">
        <div class="container">
            <h1 class="page-title">Наши преподаватели</h1>
            
            <?php if (isset($error_message)): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="teachers-grid">
                <?php if (empty($teachers)): ?>
                    <p class="no-teachers">Пока нет преподавателей</p>
                <?php else: ?>
                    <?php foreach ($teachers as $teacher): ?>
                        <div class="teacher-card" data-teacher-id="<?=$teacher['id']?>">
                            <div class="teacher-img">
                                <?php if (!empty($teacher['picture'])): ?>
                                    <img src="uploads/teachers/<?= htmlspecialchars($teacher['picture']) ?>" 
                                         alt="<?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>"
                                         onerror="this.src='images/default-teacher.jpg'">
                                <?php else: ?>
                                    <img src="images/default-teacher.jpg" alt="Преподаватель">
                                <?php endif; ?>
                            </div>
                            <div class="teacher-info">
                                <h3><?= htmlspecialchars($teacher['last_name'] . ' ' . $teacher['first_name'] . ' ' . $teacher['name']) ?></h3>
                                <p class="teacher-age">Стаж: <?= htmlspecialchars($teacher['age']) ?> лет</p>
                                <p class="teacher-post">Должность: <?= htmlspecialchars($teacher['post']) ?></p>
                           
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="link-cntr">
            <div class="links-cntr1">
                <a href="#">Политика Конфиденциальности</a>
                <p>ИНН 1324364758</p>
            </div>
            <div class="img-footer">
                <img src="images/logo-footer.svg" alt="Логотип">
            </div>
            <div class="links-cntr2">
                <p>+7-900-970-4800</p>
                <p>г. Москва, ул. Ветреная, д. 13 корп. 1</p>
                <p>info@vihrstudio.ru</p>
            </div>
        </div>
        <div class="icons-links">
            <a href="https://vk.com/agneeau"><img src="images/vk_reproductor_2ow5urjj3v8n 1.png" alt="Вконтанке"></a>
            <a href="https://t.me/agneeau"><img src="images/telegram_uwxjj914cuk3 1.png" alt="Телеграмм"></a>
            <a href="#"><img src="images/youtube_evjp85nsf41x 1.png" alt="Ютуб"></a>
        </div>
    </footer>

</body>
</html>