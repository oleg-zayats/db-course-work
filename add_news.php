<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено. Тільки для адміністраторів.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO news (title, content, created_at) VALUES ('$title', '$content', '$date')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?success=1"); 
        exit();
    } else {
        $error = "Помилка: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати новину</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Створення нової новини</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        
        <form method="POST">
            <label>Заголовок:</label>
            <input type="text" name="title" required>
            
            <label>Текст новини:</label>
            <textarea name="content" rows="5" required></textarea>
            
            <button type="submit">Опублікувати</button>
            <a href="index.php" style="margin-left:10px;">Скасувати</a>
        </form>
    </div>
</body>
</html>