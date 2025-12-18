<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $location = $conn->real_escape_string($_POST['location']);
    
    
    $raw_start_time = $_POST['start_time']; 
    
    
    $start_time = str_replace('T', ' ', $raw_start_time) . ":00";

    $sql = "INSERT INTO tournaments (title, start_date, end_date, location, start_time) 
            VALUES ('$title', '$start_date', '$end_date', '$location', '$start_time')";

    if ($conn->query($sql) === TRUE) {
        header("Location: tournaments.php");
        exit();
    } else {
        
        $error = "Помилка бази даних: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати новий турнір</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-card {
            max-width: 500px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-save { background: #2ecc71; color: white; border: none; padding: 12px; width: 100%; margin-top: 20px; cursor: pointer; border-radius: 5px; font-size: 16px; }
        .btn-save:hover { background: #27ae60; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>🏆 Новий турнір</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        
        <form method="POST">
            <label>Назва турніру:</label>
            <input type="text" name="title" placeholder="Наприклад: Зимовий Кубок 2026" required>
            
            <label>Дата початку:</label>
            <input type="date" name="start_date" required>
            
            <label>Дата завершення:</label>
            <input type="date" name="end_date" required>
            
            <label>Місце проведення:</label>
            <input type="text" name="location" placeholder="Міський Палац Культури" required>
            
            <label>Точний час початку (для таймера):</label>
            <input type="datetime-local" name="start_time" required>
            
            <button type="submit" class="btn-save">Зберегти турнір</button>
            <a href="tournaments.php" style="display:block; text-align:center; margin-top:15px; color:#7f8c8d; text-decoration:none;">Повернутися назад</a>
        </form>
    </div>
</body>
</html>