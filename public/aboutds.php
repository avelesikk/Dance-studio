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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style-about.css">
    <script defer src="js/script.js"></script>
    <title>О нас</title>
</head>

<body>
    <header>
        <a href="index.php"><img src="images/logo.svg" alt="Логотип" class="logo"></a>
        <ul class="links">
            <li><a href="aboutds.php"><strong>О нас</strong></a></li>
            <li><a href="typesofdance.php">Направления</a></li>
            <li><a href="teach.php">Преподаватели </a></li>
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
    <div class="lending-img">
        <img src="images/image 5.png" alt="Конкурс-фото">
    </div>
    <div class="quotation">
        <p class="txt-q">“Умение танцевать даёт тебе величайшую из свобод: <br>выразить всего себя в полной мере таким,
            какой ты есть”</p>
        <p class="atr-q"> - Мелисса Хейден</p>
    </div>
    <div class="aboutus">
        <div class="img-about">
            <img src="images/image 6.png" alt="Светлана Гришина">
        </div>

        <div class="txt-about">
            <h2>Светлана Гришина</h2>
            <p style="padding-top: 15%;">Основатель танцевальной студии. </p>
            <br>

            <p>
                “Я танцую всю свою жизнь, дышу этим” - такими словами она описывает себя. Первые профессиональные шаги
                Светлана сделала в 12 лет вместе со своими подругами. На втором курсе колледжа возглавила творческое
                объединение. Поступила в Ленинградское хореографическое училище им. Вагановой. По окончании обучения
                переехала в Москву. Танцевала в Тодесе, группе Аллы Сигаловой и труппе Большого театра.
            </p>
            <br>
            <p>
                Набравшись опыта, в 2018 году открыла собственную танцевальную студию. </p>
        </div>

    </div>
    <div class="competitions">
        <h1 class="vector">Соревнования</h1>
        <div class="competition-container">
            <div class="vogue">
                <img src="images/image 8.png" alt="vogue">
                <p class="footnote">VOGUE. Московский фестиваль танца</p>
            </div>
            <div class="tango">
                <img src="images/image 7.png" alt="tango">
                <p class="footnote">ТАНГО. VII Международный чемпионат по бальным танцам </p>
            </div>
            <div class="balet">
                <img src="images/image 9.png" alt="balet">
                <p class="footnote">БАЛЛЕТ. Кастинг в главную труппу</p>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="mia">
            <p class="txt">более</p>
            <p class="num">1000</p>
            <p class="txt">занимающийхся</p>
        </div>
        <div class="mard">
            <p class="num">3</p>
            <p class="txt">ведущих <br> направления</p>
        </div>
        <div class="per15">
            <p class="num">15</p>
            <p class="txt">преподавателей</p>
        </div>
        <div class="year7">
            <p class="txt">возраст</p>
            <p class="num"> 7 - 40</p>
        </div>
    </div>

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