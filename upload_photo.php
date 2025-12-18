<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $description = $conn->real_escape_string($_POST['description']);
    
    $target_dir = "uploads/"; 
    $file_name = time() . "_" . basename($_FILES["photo"]["name"]); 
    $target_file = $target_dir . $file_name;
    $upload_ok = true;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if($check === false) {
        $error = "Файл не є зображенням.";
        $upload_ok = false;
    }

    if ($upload_ok) {
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO gallery (image_path, description) VALUES ('$target_file', '$description')";
            if ($conn->query($sql) === TRUE) {
                header("Location: gallery.php?success=upload");
                exit();
            } else {
                $error = "Помилка БД: " . $conn->error;
            }
        } else {
            $error = "Вибачте, сталася помилка при завантаженні файлу.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завантажити фото</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .upload-card {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        input, textarea { width: 100%; margin: 10px 0; padding: 10px; box-sizing: border-box; }
        .btn-upload { background: #3498db; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="upload-card">
        <h2>📸 Нове фото для галереї</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Опис фото:</label>
            <input type="text" name="description" placeholder="Наприклад: Фінал міського чемпіонату" required>
            
            <label>Виберіть файл:</label>
            <input type="file" name="photo" accept="image/*" required>
            
            <button type="submit" class="btn-upload">Завантажити</button>
            <a href="gallery.php" style="display:block; text-align:center; margin-top:15px; color:#7f8c8d; text-decoration:none;">Скасувати</a>
        </form>
    </div>
</body>
</html>