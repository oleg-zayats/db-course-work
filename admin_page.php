<?php
session_start();
include 'connect.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); 
    exit();
}

$sql = "SELECT member_id, full_name, birth_date, rank_title, join_date, role FROM members";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Панель Адміністратора</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; font-size: 14px; }
        .btn-edit { background-color: #28a745; }
        .btn-delete { background-color: #dc3545; margin-left: 5px; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="header-flex">
    <div>
        <h1>Вітаємо, Адміністраторе, <?php echo $_SESSION['user_name']; ?>!</h1>
        <div style="margin-top: 10px;">
            <a href="index.php" class="btn-home">🏠 В головне меню</a>
        </div>
    </div>
    <a href="logout.php" class="logout-link">Вийти</a>
</div>

    <hr>

    <h2>Керування учасниками (Таблиця members)</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ПІБ</th>
                <th>Дата народження</th>
                <th>Розряд</th>
                <th>Дата вступу</th>
                <th>Роль</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['member_id'] . "</td>";
                    echo "<td>" . $row['full_name'] . "</td>";
                    echo "<td>" . $row['birth_date'] . "</td>";
                    echo "<td>" . $row['rank_title'] . "</td>";
                    echo "<td>" . $row['join_date'] . "</td>";
                    echo "<td>" . $row['role'] . "</td>";
                    echo "<td>  
                            <a href='edit.php?id=" . $row['member_id'] . "' class='btn btn-edit'>Редагувати</a>
                            <a href='delete.php?id=" . $row['member_id'] . "' class='btn btn-delete' onclick='return confirm(\"Видалити цього користувача?\")'>Видалити</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Дані відсутні</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
</body>
</html>