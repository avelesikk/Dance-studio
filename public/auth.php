<?php
session_start();
require_once 'db.php';

// Если пользователь уже авторизован, перенаправляем в личный кабинет
if (isset($_SESSION['user_id'])) {
    header('Location: personal_cabinet.php');
    exit;
}

$error_message = '';
$success_message = '';
$active_tab = $_GET['tab'] ?? 'login'; // По умолчанию активна вкладка входа

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM klient WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: personal_cabinet.php');
            exit;
        } else {
            $error_message = "Неверный email или пароль!";
            $active_tab = 'login';
        }
        
    } catch (PDOException $e) {
        $error_message = "Ошибка при входе в систему!";
        $active_tab = 'login';
    }
}

// Обработка формы регистрации
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $last_name = $_POST['last_name'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    // Проверка совпадения паролей
    if ($password !== $password_confirm) {
        $error_message = "Пароли не совпадают!";
        $active_tab = 'register';
    } else {
        try {
            // Проверяем, нет ли уже пользователя с таким email
            $stmt = $pdo->prepare("SELECT id FROM klient WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error_message = "Пользователь с таким email уже зарегистрирован!";
                $active_tab = 'register';
            } else {
                // Хэшируем пароль
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Сохраняем пользователя в БД
                $stmt = $pdo->prepare("INSERT INTO klient (first_name, name, last_name, age, phone_number, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $name, $last_name, $age, $phone_number, $email, $hashed_password]);
                
                $success_message = "Регистрация прошла успешно! Теперь вы можете войти в систему.";
                $active_tab = 'login';
            }
            
        } catch (PDOException $e) {
            $error_message = "Ошибка при регистрации: " . $e->getMessage();
            $active_tab = 'register';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход и регистрация - Танцевальная студия</title>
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
        
        .auth-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }
        
        .auth-box {
            background: rgba(255,255,255,0.05);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
            width: 100%;
            max-width: 500px;
            backdrop-filter: blur(10px);
        }
        
        .auth-tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .auth-tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            background: none;
            border: none;
            color: #DEDEDE;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .auth-tab.active {
            color: white;
            border-bottom: 2px solid rgba(203, 194, 173, 0.72);;
        }
        
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
        }
        
        .auth-form h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            color: #DEDEDE;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #DEDEDE;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: #DEDEDE;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .auth-btn {
            width: 100%;
            padding: 15px;
            background: rgba(203, 194, 173, 0.72);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            transition: background 0.3s;
        }
        
        /* .auth-btn:hover {
            background: #0056b3;
        } */
        
        .error-message {
            color: #ff6b6b;
            background: rgba(255,107,107,0.1);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success-message {
            color: #51cf66;
            background: rgba(81,207,102,0.1);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php"><img src="images/logo.svg" alt="Логотип" class="logo"></a>
        <ul class="links">
            <li><a href="aboutds.php">О нас</a></li>
            <li><a href="typesofdance.php">Направления</a></li>
            <li><a href="teach.php">Преподаватели</a></li>
            <li><a href="subscrition.php">Абонементы</a></li>
            <li><a href="auth.php"><strong>Войти</strong></a></li>
        </ul>
    </header>

    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-tabs">
                <button class="auth-tab <?php echo $active_tab === 'login' ? 'active' : ''; ?>" data-tab="login">Вход</button>
                <button class="auth-tab <?php echo $active_tab === 'register' ? 'active' : ''; ?>" data-tab="register">Регистрация</button>
            </div>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <!-- Форма входа -->
            <form class="auth-form <?php echo $active_tab === 'login' ? 'active' : ''; ?>" id="login-form" method="POST">
                <input type="hidden" name="login" value="1">
                <h2>Вход в систему</h2>
                
                <div class="form-group">
                    <label for="login-email">Email:</label>
                    <input type="email" id="login-email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="login-password">Пароль:</label>
                    <input type="password" id="login-password" name="password" required>
                </div>
                
                <button type="submit" class="auth-btn">Войти</button>
            </form>

            <!-- Форма регистрации -->
            <form class="auth-form <?php echo $active_tab === 'register' ? 'active' : ''; ?>" id="register-form" method="POST">
                <input type="hidden" name="register" value="1">
                <h2>Регистрация</h2>
                
                <div class="form-group">
                    <label for="reg-lastname">Фамилия:</label>
                    <input type="text" id="reg-lastname" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-firstname">Имя:</label>
                    <input type="text" id="reg-firstname" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-middlename">Отчество:</label>
                    <input type="text" id="reg-middlename" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-birthdate">Дата рождения:</label>
                    <input type="date" id="reg-birthdate" name="age" value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-phone">Телефон:</label>
                    <input type="tel" id="reg-phone" name="phone_number" value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-email">Email:</label>
                    <input type="email" id="reg-email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-password">Пароль:</label>
                    <input type="password" id="reg-password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-password-confirm">Подтвердите пароль:</label>
                    <input type="password" id="reg-password-confirm" name="password_confirm" required>
                </div>
                
                <button type="submit" class="auth-btn">Зарегистрироваться</button>
            </form>
        </div>
    </div>

    <script>
        // Переключение между вкладками
        document.querySelectorAll('.auth-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Убираем активный класс у всех вкладок и форм
                document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
                
                // Добавляем активный класс текущей вкладке и форме
                this.classList.add('active');
                const tabName = this.getAttribute('data-tab');
                document.getElementById(tabName + '-form').classList.add('active');
            });
        });

        // Проверка совпадения паролей при регистрации
        document.getElementById('register-form').addEventListener('submit', function(e) {
            const password = document.getElementById('reg-password').value;
            const passwordConfirm = document.getElementById('reg-password-confirm').value;
            
            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Пароли не совпадают!');
            }
        });
    </script>
</body>
</html>