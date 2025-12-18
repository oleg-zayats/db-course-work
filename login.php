<?php
session_start();
include 'connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password = trim($_POST['password']);

    $sql = "SELECT member_id, full_name, role, password FROM members WHERE full_name = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        
        if ($password === $user['password']) { 
            
            $_SESSION['user_id'] = $user['member_id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            
            if ($user['role'] == 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Невірний пароль!";
        }
    } else {
        $error = "Користувача не знайдено! Перевірте правильність ПІБ.";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід у систему</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Авторизація</h2>
        <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="post" action="login.php">
            <input type="text" name="username" placeholder="ПІБ (як у базі)" required><br><br>
            <input type="password" name="password" placeholder="Пароль"><br><br>
            <button type="submit">Увійти</button>
        </form>
    </div>
</body>
</html>