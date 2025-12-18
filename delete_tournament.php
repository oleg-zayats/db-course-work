<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено! Ви не адміністратор.");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 
    $sql = "DELETE FROM tournaments WHERE tournament_id = $id";

    if ($conn->query($sql) === TRUE) {
        
        header("Location: tournaments.php");
        exit();
    } else {
        echo "Помилка при видаленні: " . $conn->error;
    }
} else {
    header("Location: tournaments.php"); 
}
?>