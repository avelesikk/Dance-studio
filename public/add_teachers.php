<?php
session_start();
require_once 'db.php';

// Проверка аутентификации
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: admin.php');
    exit;
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $first_name = $_POST['first_name'] ?? '';
        $name = $_POST['name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $age = $_POST['age'] ?? '';
        $post = $_POST['post'] ?? '';
        $email = $_POST['email'] ?? '';
        
        // Обработка загрузки изображения
        $picture = '';
        if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/teachers/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array(strtolower($file_extension), $allowed_extensions)) {
                $filename = uniqid() . '.' . $file_extension;
                $destination = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['picture']['tmp_name'], $destination)) {
                    $picture = $filename;
                }
            } else {
                $error_message = "Недопустимый формат файла. Разрешены: JPG, JPEG, PNG, GIF";
            }
        }
        
        if (!$error_message) {
            // ИСПРАВЛЕННЫЙ ЗАПРОС - БЕЗ ПОЛЯ PASSWORD
            $stmt = $pdo->prepare("INSERT INTO teachers (first_name, name, last_name, age, post, picture, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$first_name, $name, $last_name, $age, $post, $picture, $email]);
            
            $success_message = "Преподаватель успешно добавлен!";
            
            // Очищаем поля формы после успешного добавления
            $_POST = [];
        }
        
    } catch (PDOException $e) {
        $error_message = "Ошибка при добавлении преподавателя: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить преподавателя</title>
    
     <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #007bff;
        }
        button {
            background-color: black;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        button:hover {
            background-color: #919090;
        }
        .success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: black;
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid #000000;
            border-radius: 4px;
        }
        .back-link:hover {
            background-color: #919090;
            color: white;
            border: none;
        }
        .button-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Добавить нового преподавателя</h1>
        
        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="last_name">Фамилия</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="first_name">Имя</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="name">Отчество</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="age">Стаж</label>
                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="post">Должность</label>
                <input type="text" id="post" name="post" value="<?php echo htmlspecialchars($_POST['post'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="picture">Фотография:</label>
                <input type="file" id="picture" name="picture" accept="image/*">
                <small style="color: #666; display: block; margin-top: 5px;">Разрешены форматы: JPG, JPEG, PNG, GIF</small>
            </div>
            
            <div class="button-group">
                <button type="submit">Добавить преподавателя</button>
                <a href="admin.php" class="back-link">← Назад</a>
            </div>
        </form>
    </div>
</body>
</html>