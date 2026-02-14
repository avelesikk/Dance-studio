<?php
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['FormSubscription'])) {
    $time = $_POST['time'];
    $stile = $_POST['stile']; 
    $level = $_POST['level']; 
    
    // Автоматический расчет цены на основе выбранного срока
    $price = 0;
    switch($time) {
        case '1 месяц (5 занятий)':
            $price = 5000;
            break;
        case '3 месяца (15 занятий)':
            $price = 15000;
            break;
        case '6 месяцев (35 занятий)':
            $price = 25000;
            break;
        default:
            $price = 0;
    }
    
    // Получаем текущую дату для поля data_subs
    $data_subs = date('Y-m-d H:i:s');
    
    // Статус по умолчанию - "на рассмотрении"
    $status = 'на рассмотрении';
    
    $mysqli = new mysqli("MySQL-8.0", "root", '', 'i90097mv_ds');
    if($mysqli->connect_errno){
        echo "Извините, возникла проблема на сайте";
        echo "Ошибка: не удалось создать соединение с базой MySQL по данной причине: "; 
        echo "Номер ошибки: " . $mysqli->connect_errno . " ";
        echo "Ошибка:" . $mysqli->connect_errno . " " ;
        exit;
    }

    // Экранируем данные
    $time = $mysqli->real_escape_string($time);
    $stile = $mysqli->real_escape_string($stile);
    $level = $mysqli->real_escape_string($level);
    $data_subs = $mysqli->real_escape_string($data_subs);
    $status = $mysqli->real_escape_string($status);
    
    // Добавляем поле status в запрос
    $query = "INSERT INTO subscriptions (time, stile, level, price, data_subs, status) VALUES ('$time', '$stile', '$level', '$price', '$data_subs', '$status')";
    $result = $mysqli->query($query);
    
    if(!$result){
        die('Error : ('.$mysqli->errno.')' . $mysqli->error);
    } else {
        // Сообщение об успехе с информацией о цене и статусе
        $success_message = "Абонемент успешно оформлен!";
    }
    
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style-sub-form.css">
    <script defer src="js/script.js"></script>
    <title>Оформление Абонемента</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #000000;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        }

        .container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
        }

        .back {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .back a {
            text-decoration: none;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lbl {
            color: #ffffff;
            margin-left: 10px;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 32px;
            color: #ffffff;
        }

        .dance-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '';
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            border-right: 2px solid #4e4e4e;
            border-bottom: 2px solid #4e4e4e;
            transform: translateY(-50%) rotate(45deg);
            pointer-events: none;
            transition: all 0.3s ease;
        }

        select {
            border: none;
            outline: none;
            border-bottom: 3px solid #4e4e4e;
            color: #fff;
            font-size: 20px;
            font-weight: 500;
            padding: 15px;
            background: none;
            margin: 20px;
            width: 500px;
            appearance: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        select:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: #4e4e4e;
        }

        select:focus {
            outline: none;
            border-color: #4e4e4e;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 2px rgba(255, 0, 128, 0.2);
        }

        select option {
            background: #1a1a1a;
            color: #ffffff;
            padding: 10px;
        }

        .price-display {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;

        }

        .price-label {
            font-size: 18px;
            color: #a7a7a7;
            margin-bottom: 10px;
        }

        .price-value {
            font-size: 32px;
            font-weight: bold;
            color: #4e4e4e;
        }

        .status-info {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid rgba(255, 193, 7, 0.3);
            border-radius: 10px;
            color: #ffc107;
        }

        .submit-btn {
            border: none;
            background-color: #4e4e4e;
            border-radius: 25px;
            width: 500px;
            padding: 15px;
            color: #fff;
            text-transform: uppercase;
            margin: 20px;
            transition: 0.3s;
            z-index: 100;
            font-size: 18px;
            cursor: pointer;
        }

        .submit-btn:hover {
            -webkit-box-shadow: 1px 0px 25px 10px rgba(78, 78, 78, 0.2);
            -moz-box-shadow: 1px 0px 25px 10px rgba(78, 78, 78, 0.2);
            box-shadow: 1px 0px 25px 10px rgba(78, 78, 78, 0.2);
            cursor: pointer;
        }

        .submit-btn:active {
            cursor: pointer;
            scale: 0.95;
            opacity: 0.7;
        }

        .submit-btn:disabled {
            background-color: #333;
            cursor: not-allowed;
            opacity: 0.5;
        }

        .success-message {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.5);
            color: #4CAF50;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error-message {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.5);
            color: #f44336;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        @media (max-width: 600px) {
            select, .submit-btn {
                width: 100%;
                margin: 10px 0;
            }
            
            .container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="back">
            <a href="subscrition.php">
                <img src="images/back-vector.svg" alt="back">
                <p class="lbl">Назад</p>
            </a>
        </div>
        
        <h1>Оформление Абонемента</h1>
        
        <?php if (isset($success_message)): ?>
            <div class="success-message">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <div class="dance-card">
            <form id="danceForm" method="POST" action="">
                <input type="hidden" name="FormSubscription" value="1">
                
                <div class="form-group">
                    <div class="select-wrapper">
                        <select id="danceDirection" required name="stile">
                            <option value="">Выберите направление танцев:</option>
                            <option value="Современная хореография">Современная хореография</option>
                            <option value="Балет">Балет</option>
                            <option value="Бальные танцы">Бальные танцы</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="select-wrapper">
                        <select id="dancelevel" required name="level">
                            <option value="">Укажите уровень ваших навыков:</option>
                            <option value="Начинающий">Начинающий</option>
                            <option value="Уверенный">Уверенный</option>
                            <option value="Профессиональный">Профессиональный</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="select-wrapper">
                        <select id="subscriptionTime" required name="time">
                            <option value="">Выберете срок абонемента:</option>
                            <option value="1 месяц (5 занятий)">1 месяц (5 занятий)</option>
                            <option value="3 месяца (15 занятий)">3 месяца (15 занятий)</option>
                            <option value="6 месяцев (35 занятий)">6 месяцев (35 занятий)</option>
                        </select>
                    </div>
                </div>

                <!-- Блок отображения цены -->
                <div class="price-display">
                    <div class="price-label">Стоимость абонемента:</div>
                    <div class="price-value" id="priceValue">0 руб.</div>
                </div>

                <!-- Информация о статусе -->
                <!-- <div class="status-info">
                    После оформления заявки статус будет: <strong>на рассмотрении</strong><br>
                    <small>Мы свяжемся с вами для подтверждения заявки</small>
                </div> -->
                
                <button type="submit" class="submit-btn" id="submitBtn">Оформить абонемент</button>
            </form>
        </div>
    </div>

    <script>
        // Функция для расчета цены
        function calculatePrice(selectedTime) {
            let price = 0;
            switch(selectedTime) {
                case '1 месяц (5 занятий)':
                    price = 5000;
                    break;
                case '3 месяца (15 занятий)':
                    price = 15000;
                    break;
                case '6 месяцев (35 занятий)':
                    price = 25000;
                    break;
                default:
                    price = 0;
            }
            return price;
        }

        // Функция для форматирования цены
        function formatPrice(price) {
            return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' руб.';
        }

        // Обновление отображения цены при изменении срока
        document.getElementById('subscriptionTime').addEventListener('change', function() {
            const selectedTime = this.value;
            const price = calculatePrice(selectedTime);
            document.getElementById('priceValue').textContent = formatPrice(price);
            
            // Активируем/деактивируем кнопку отправки
            const submitBtn = document.getElementById('submitBtn');
            if (selectedTime && document.getElementById('danceDirection').value && document.getElementById('dancelevel').value) {
                submitBtn.disabled = false;
            } else {
                submitBtn.disabled = true;
            }
        });

        // Также обновляем цену при изменении других полей (для активации кнопки)
        document.getElementById('danceDirection').addEventListener('change', updateSubmitButton);
        document.getElementById('dancelevel').addEventListener('change', updateSubmitButton);

        function updateSubmitButton() {
            const timeSelected = document.getElementById('subscriptionTime').value;
            const directionSelected = document.getElementById('danceDirection').value;
            const levelSelected = document.getElementById('dancelevel').value;
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = !(timeSelected && directionSelected && levelSelected);
        }

        // Валидация формы перед отправкой
        document.getElementById('danceForm').addEventListener('submit', function(e) {
            const direction = document.getElementById('danceDirection').value;
            const level = document.getElementById('dancelevel').value;
            const time = document.getElementById('subscriptionTime').value;
            
            if (!direction || !level || !time) {
                e.preventDefault();
                alert('Пожалуйста, заполните все поля!');
                return false;
            }
            
            // Показываем подтверждение с ценой
            const price = calculatePrice(time);
            const confirmed = confirm(`Вы уверены, что хотите оформить абонемент?\n\nНаправление: ${direction}\nУровень: ${level}\nСрок: ${time}\nСтоимость: ${formatPrice(price)}\n\nСтатус заявки: на рассмотрении`);
            
            if (!confirmed) {
                e.preventDefault();
                return false;
            }
            
            return true;
        });

        // Инициализация при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            updateSubmitButton();
        });
    </script>
</body>
</html>