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
    <link rel="stylesheet" href="css/style-typeof.css">
    <script defer src="js/script.js"></script>
    <title>Направления</title>
</head>

<body>
    <header>
        <a href="index.php"><img src="images/logo.svg" alt="Логотип" class="logo"></a>
        <ul class="links">
            <li><a href="aboutds.php">О нас</a></li>
            <li><a href="typesofdance.php"><strong>Направления</strong></a></li>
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
    <div class="type-f">
        <p class="tlt">Современная хореография</p>
        <div class="cntr">
            <div class="text-type-f">
                <p class="caption">Для тех, кому важна Cвобода</p>
                <p class="inf-txt">Направление, раскрывающее потенциал. Почувствуй свободу движения в мягких движениях
                    своего
                    тела.</p>
                <ul class="styles">
                    <li>Модерн</li>
                    <li>Контемпорари</li>
                    <li>Vogue</li>
                    <li>Уличные танцы</li>
                </ul>
            </div>
            <div class="container-type-f">
                <div class="i2"><img src="images/image 10.png" alt="">

                </div>
                <div class="i1"><img src="images/image 12 (1).png" alt="">
                    <!-- <p class="footnote">Главный хореграф направления Терентьева Наталья</p> -->
                </div>
                <div class="i3"><img src="images/image 11.png" alt=""></div>
            </div>
        </div>
    </div>
    <div class="type-s">
        <p class="tlt">Балет</p>
        <div class="cntr2">
            <div class="container-type-s">
                <div class="img2"><img src="images/image 15.png" alt=""></div>
                <div class="img1"><img src="images/image 17 (1).png" alt=""></div>
                <div class="img3"><img src="images/image 16.png" alt=""></div>
            </div>
            <div class="text-type-s">
                <p class="caption">Красота. Изящество. Дисциплина.</p>
                <div class="balet-text">
                    <ul class="styles">
                        <li>Младшая группа: 7-12 лет</li>
                        <li>Средняя группа: 13-17 лет</li>
                        <li>Старшая группа: 18-25 лет</li>
                    </ul>
                    <p class="inf-txt">Балет- вид театрального искусства, где основным выразительным средством является
                        язык тела.
                        Балерина нежна, легка, грациозна и прекрасна. Но за этим стоит труд, долгие репетиции и травмы.
                        Выходу на
                        большую сцену предшествуют годы обучения, упорных тренировок. У каждой балерины свой трудный и
                        тяжелый путь,
                        и только преодолев его, открывается сцена.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="type-t">
        <p class="tlt">Бальные танцы</p>
        <div class="cntr3">
            <div class="container-type-t">
                <div class="imge2"><img src="images/3 1.png" alt=""></div>
                <div class="imge1"><img src="images/1 6 (1).png" alt="">
                    <!-- <p class="footnote">Хореографы направления Валерия и Виталий Демидовы</p> -->
                </div>
                <div class="imge3"><img src="images/2 19.png" alt=""></div>
            </div>
            <div class="text-type-t">
                <p class="caption">Закружиться в Танце </p>
                <p class="inf-txt">Cамый красивый вид спорта, в котором  сочетаются искусство, музыкальность,
                    утонченность и
                    физическая сила танцоров.</p>
                <ul class="styles">
                    <li>Танго</li>
                    <li>Вальс </li>
                    <li>Самба</li>
                    <li>Румба</li>
                    <li>Свадебные танцы</li>
                </ul>
            </div>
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