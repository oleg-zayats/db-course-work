<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id']; 
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $birth_date = $_POST['birth_date'];
    $rank_title = mysqli_real_escape_string($conn, $_POST['rank_title']);
    $role = $_POST['role'];

    $update_sql = "UPDATE members SET 
                    full_name = '$full_name', 
                    birth_date = '$birth_date', 
                    rank_title = '$rank_title', 
                    role = '$role' 
                  WHERE member_id = $id";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: admin_page.php?msg=updated"); 
        exit();
    } else {
        $message = "Помилка при оновленні: " . $conn->error;
    }
}

$sql = "SELECT * FROM members WHERE member_id = $id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if (!$user) {
    die("Користувача не знайдено.");
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування користувача</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background-color: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
        .btn-cancel { background-color: #6c757d; color: white; text-align: center; text-decoration: none; display: block; padding: 10px; border-radius: 4px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Редагування даних</h2>
        <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
        
        <form method="post">
            <label>ПІБ:</label>
            <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required>

            <label>Дата народження:</label>
            <input type="date" name="birth_date" value="<?php echo $user['birth_date']; ?>" required>

            <label>Розряд:</label>
            <input type="text" name="rank_title" value="<?php echo $user['rank_title']; ?>">

            <label>Роль:</label>
            <select name="role">
                <option value="user" <?php if($user['role'] == 'user') echo 'selected'; ?>>User</option>
                <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
            </select>

            <button type="submit" class="btn-save">Зберегти зміни</button>
            <a href="admin_page.php" class="btn-cancel">Скасувати</a>
        </form>
    </div>
</body>
</html>