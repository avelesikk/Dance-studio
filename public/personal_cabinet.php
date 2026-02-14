<?php
session_start();
require_once 'db.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

// Получаем данные пользователя
try {
    $stmt = $pdo->prepare("SELECT * FROM klient WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        session_destroy();
        header('Location: auth.php');
        exit;
    }
} catch (PDOException $e) {
    die("Ошибка загрузки данных пользователя");
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Танцевальная студия</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            font-family: "Montserrat", sans-serif;
            color: #DEDEDE;
        }
        
        body {
            background-color: #040404;
            min-height: 100vh;
        }
        
        header {
    display: flex;
    justify-content: space-around;
    align-items: center;
    max-width: 80%;
    margin: 0 auto;
}
.logo{
    width: auto;
}
header ul {
    display: flex;
    gap: 75px;
    align-items: center;
    list-style: none;
}

header li {
    transition: 0.2s;
    text-align: center;
}

header a {
    text-decoration: none;
    text-transform: uppercase;
    color: #DEDEDE;
    font-size: 14px;
}
        
        .personal-cabinet {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .profile-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .profile-info {
            background: rgba(255,255,255,0.05);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }
        
        .info-grid {
            display: grid;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            padding: 15px;
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #a7a7a7;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #DEDEDE;
            font-size: 16px;
        }
        
        .actions {
            text-align: center;
            margin-top: 30px;
        }
        
       
    </style>
</head>
<body>
    <header>
        <a href="index.php"><img src="images/logo.svg" alt="Логотип" class="logo"></a>
        <ul class="links">
            <li><a href="aboutds.html">О нас</a></li>
            <li><a href="typesofdance.html">Направления</a></li>
            <li><a href="teach.php">Преподаватели</a></li>
            <li><a href="subscrition.php">Абонементы</a></li>
            <li><a href="index.php" style="color: #ff6b6b;">Выйти</a></li>
        </ul>
    </header>

    <div class="personal-cabinet">
        <div class="profile-header">
            <h1>Личный кабинет</h1>
            <p>Добро пожаловать, <?= htmlspecialchars($user['first_name']) ?>!</p>
        </div>
        
        <div class="profile-info">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Фамилия:</div>
                    <div class="info-value"><?= htmlspecialchars($user['last_name']) ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Имя:</div>
                    <div class="info-value"><?= htmlspecialchars($user['first_name']) ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Отчество:</div>
                    <div class="info-value"><?= htmlspecialchars($user['name']) ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Дата рождения:</div>
                    <div class="info-value"><?= htmlspecialchars($user['age']) ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Телефон:</div>
                    <div class="info-value"><?= htmlspecialchars($user['phone_number']) ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
                </div>
                
                <?php if ($user['subscription_number']): ?>
                <div class="info-item">
                    <div class="info-label">Номер абонемента:</div>
                    <div class="info-value"><?= htmlspecialchars($user['subscription_number']) ?></div>
                </div>
                <?php endif; ?>
                
        
            </div>
         
        </div>
    </div>
</body>
</html>