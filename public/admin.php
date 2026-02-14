<?php
session_start();
require_once 'db.php';
$admin_user = 'milka';
$admin_pass = '1488'; 

function is_authenticated() {
    return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['authenticated'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Неверные учетные данные!';
    }
}

// Если не аутентифицирован, показываем форму входа
if (!is_authenticated()) {
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель</title>
    <style>
    body.auth-page {
        background: #f6f6f6;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        font-family: Arial, sans-serif;
        margin-left: 10%;
    }
    
    .auth-container {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
    }
    
    .auth-container h1 {
        text-align: center;
        color: #333;
        margin-bottom: 1.5rem;
    }
    
    .auth-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .auth-form label {
        font-weight: 600;
        color: #555;
    }
    
    .auth-form input {
        padding: 0.8rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    
    .auth-form button {
        background-color: #919090;
        color: white;
        border: none;
        padding: 0.8rem;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
        margin-top: 0.5rem;
        width: 50%;
    }
    
    .auth-form button:hover {
        background-color: #000000;
    }
    
    .auth-error {
        color: #e74c3c;
        text-align: center;
        margin-bottom: 1rem;
        font-weight: 500;
    }
</style>
</head>
<body class="auth-page">
    <div class="auth-container">
        <h1>Авторизация</h1>
        <?php if ($error): ?>
            <p class="auth-error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <label for="username">Логин:</label>
            <input type="text" id="username" name="username" placeholder="Введите логин" required>

            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" placeholder="Введите пароль" required>

            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

// Код ниже выполняется только если пользователь аутентифицирован

// Обработка изменения статуса заявки
if (isset($_POST['update_status'])) {
    $client_id = $_POST['client_id'];
    $new_status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE client SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $client_id]);
        $success_message = "Статус заявки успешно обновлен!";
    } catch (PDOException $e) {
        $error_message = "Ошибка при обновлении статуса: " . $e->getMessage();
    }
}

// Обработка удаления преподавателя
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT picture FROM teachers WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        $teacher = $stmt->fetch();
        
        if ($teacher) {
            if (!empty($teacher['picture'])) {
                $image_path = 'uploads/teachers/' . $teacher['picture'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            
            $stmt = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
            $stmt->execute([$_GET['delete_id']]);
            $success_message = "Преподаватель успешно удален!";
        }
    } catch (PDOException $e) {
        $error_message = "Ошибка при удалении преподавателя: " . $e->getMessage();
    }
}

// Получаем всех преподавателей из БД
try {
    $stmt = $pdo->query("SELECT * FROM teachers ORDER BY last_name, first_name, name");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    $teachers = [];
}

// Получаем все заявки на абонементы
try {
    $clients = $pdo->query("SELECT * FROM client ");
    $clients = $clients->fetchAll();
} catch (PDOException $e) {
    $clients = [];
}

// Счетчики для заявок
$pending_count = 0;
$accepted_count = 0;
$rejected_count = 0;

foreach ($clients as $client) {
    switch ($client['status']) {
        case 'на рассмотрении':
            $pending_count++;
            break;
        case 'принято':
            $accepted_count++;
            break;
        case 'отклонено':
            $rejected_count++;
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            padding: 20px;
            border-radius: 10px;

        }
        
        /* Стили для заявок */
        .subscriptions-section {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .subscriptions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
   
        
        .stat-card {
            flex: 1;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: white;
            font-weight: bold;
        }
        
        .stat-pending { background: #ff9800; }
        .stat-accepted { background: #4caf50; }
        .stat-rejected { background: #f44336; }
        
        .subscriptions-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .subscriptions-table th,
        .subscriptions-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        .subscriptions-table th {
            background-color: #f2f2f2;
        }
        
        .status-pending { color: #ff9800; font-weight: bold; }
        .status-accepted { color: #4caf50; font-weight: bold; }
        .status-rejected { color: #f44336; font-weight: bold; }
        
        .status-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .status-select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .update-btn {
            background: black;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .update-btn:hover {
            background: #919090;;
        }

        /* Стили для преподавателей */
        .teachers-section {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
        }
        
        img {
            max-width: 50px;
            height: auto;
        }
        
        .success {
            color: green;
            padding: 10px;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        
        .error {
            color: red;
            padding: 10px;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        
        .btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: black;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn:hover {
            background-color: #919090;
        }
        
        .btn-danger {
            background-color: #dc3545;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .logout {
            color: #dc3545;
            text-decoration: none;
            font-weight: bold;
        }
        
        .logout:hover {
            text-decoration: underline;
        }
        
        .section-title {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Панель администратора</h1>
        <a href="?logout=1" class="logout">Выйти</a>
    </div>
    
    <?php if (isset($success_message)): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <!-- Секция заявок на абонементы -->
    <div class="subscriptions-section">
        <div class="subscriptions-header">
            <h2 class="section-title">Заявки на первое пробное занятие</h2>
        </div>
<!--         
        <div class="stats-cards">
            <div class="stat-card stat-pending">
                На рассмотрении: <?php echo $pending_count; ?>
            </div>
            <div class="stat-card stat-accepted">
                Принято: <?php echo $accepted_count; ?>
            </div>
            <div class="stat-card stat-rejected">
                Отклонено: <?php echo $rejected_count; ?>
            </div>
        </div> -->
        
        <?php if (empty($clients)): ?>
            <p>Нет заявок</p>
        <?php else: ?>
            <table class="subscriptions-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($client['id']); ?></td>
                        <td><?php echo htmlspecialchars($client['name']); ?></td>
                        <td><?php echo htmlspecialchars($client['email']); ?></td>
                        <td>
                            <span class="status-<?php echo str_replace(' ', '', $client['status']); ?>">
                                <?php echo htmlspecialchars($client['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" class="status-form">
                                <input type="hidden" name="client_id" value="<?php echo $client['id']; ?>">
                                <select name="status" class="status-select">
                                    <option value="на рассмотрении" <?php echo $client['status'] == 'на рассмотрении' ? 'selected' : ''; ?>>Новый</option>
                                    <option value="принято" <?php echo $client['status'] == 'принято' ? 'selected' : ''; ?>>Принято</option>
                                    <option value="отклонено" <?php echo $client['status'] == 'отклонено' ? 'selected' : ''; ?>>Отклонено</option>
                                </select>
                                <button type="submit" name="update_status" class="update-btn">Обновить</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Секция преподавателей -->
    <div class="teachers-section">
        <h2 class="section-title">Управление преподавателями</h2>
        
        <a href="add_teachers.php" class="btn">Добавить нового преподавателя</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Фамилия</th>
                    <th>Имя</th>
                    <th>Отчество</th>
                    <th>Возраст</th>
                    <th>Должность</th>
                    <th>Email</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($teachers)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Нет данных о преподавателях</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($teachers as $teacher): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($teacher['id']); ?></td>
                        <td>
                            <?php if (!empty($teacher['picture'])): ?>
                                <img src="uploads/teachers/<?php echo htmlspecialchars($teacher['picture']); ?>" 
                                     alt="Фото преподавателя">
                            <?php else: ?>
                                Нет фото
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($teacher['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['age']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['post']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                        <td>
                            <a href="?delete_id=<?php echo $teacher['id']; ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Вы уверены, что хотите удалить этого преподавателя?')">
                                Удалить
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>