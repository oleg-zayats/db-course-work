<?php
session_start(); 
include 'connect.php'; 

$sql_next = "SELECT title, start_time FROM tournaments WHERE start_time > NOW() ORDER BY start_time ASC LIMIT 1";
$result_next = $conn->query($sql_next);

$tournament_name = "Турнір ще не заплановано";
$tournament_start_time = null;

if ($result_next && $result_next->num_rows > 0) {
    $row = $result_next->fetch_assoc();
    $tournament_name = htmlspecialchars($row['title']);
    $tournament_start_time = $row['start_time'];
}

$sql_all = "SELECT * FROM tournaments ORDER BY start_date DESC"; 
$result_all = $conn->query($sql_all);

$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Турніри з Шахів</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        .tournament-container {
            text-align: center;
            padding: 50px 20px;
            background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), 
                        url('https://images.unsplash.com/photo-1529699211952-734e80c4d42b?q=80&w=2000');
            background-size: cover;
            border-radius: 12px;
            margin: 20px auto;
            max-width: 800px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        #countdown {
            font-size: 3em;
            color: #2ecc71;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        .admin-badge {
            background-color: #e74c3c;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8em;
            margin-left: 10px;
        }
        .tournaments-list {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; font-weight: bold; color: #2c3e50; }
        tr:hover { background-color: #f1f1f1; }
        
        /* Стиль для кнопки видалення */
        .btn-delete {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid #e74c3c;
            padding: 5px 10px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-delete:hover { background: #e74c3c; color: white; }
    </style>
</head>
<body>

<header>
    <nav>
        <a href="index.php">Головна</a>
        <a href="tournaments.php">Турніри</a>
        <a href="gallery.php">Галерея & Набір</a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <span style="margin-left: 20px;">
                👤 <?php echo $_SESSION['user_name']; ?>
                <?php if ($is_admin): ?>
                    <span class="admin-badge">Admin</span>
                <?php endif; ?>
                <a href="logout.php" style="color: #e74c3c; margin-left: 10px;">Вийти</a>
            </span>
        <?php else: ?>
            <a href="login.php" style="margin-left: 20px;">Увійти</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <?php if ($is_admin): ?>
        <div style="background: #fff3cd; padding: 15px; border: 1px solid #ffeeba; margin-bottom: 20px; border-radius: 8px; text-align: center;">
            <strong>Керування:</strong> 
            <button onclick="location.href='add_tournament.php'" style="cursor:pointer; padding:5px 10px;">➕ Додати турнір</button>
            <button onclick="location.href='admin_members.php'" style="cursor:pointer; padding:5px 10px;">👥 Список учасників</button>
        </div>
    <?php endif; ?>

    <div class="tournament-container">
        <h3>Найближча подія:</h3>
        <h1><?php echo $tournament_name; ?></h1>

        <?php if ($tournament_start_time): ?>
            <h2>До початку залишилось:</h2>
            <div id="countdown"></div>
            <a href="gallery.php#recruitment" class="cta-button" style="display:inline-block; margin-top:15px; padding:10px 20px; background:#e74c3c; color:white; text-decoration:none; border-radius:5px;">Зареєструватися</a>

            <script>
                const startTimeString = "<?php echo $tournament_start_time; ?>";
                const safeDateString = startTimeString.replace(" ", "T");
                const countDownDate = new Date(safeDateString).getTime();

                const x = setInterval(function() {
                    const now = new Date().getTime();
                    const distance = countDownDate - now;
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    const format = (n) => n < 10 ? "0" + n : n;

                    if (distance > 0) {
                        document.getElementById("countdown").innerHTML = days + "д " + format(hours) + "г " + format(minutes) + "хв " + format(seconds) + "с ";
                    } else {
                        clearInterval(x);
                        document.getElementById("countdown").innerHTML = "Турнір РОЗПОЧАВСЯ!";
                        document.getElementById("countdown").style.color = "#e74c3c";
                    }
                }, 1000);
            </script>
        <?php else: ?>
            <p>Наразі немає запланованих турнірів у майбутньому.</p>
        <?php endif; ?>
    </div>

    <div class="tournaments-list">
        <h2 style="text-align: center; color: #2c3e50;">📅 Календар усіх турнірів</h2>
        
        <?php if ($result_all && $result_all->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Назва</th>
                        <th>Початок</th>
                        <th>Завершення</th>
                        <th>Місце</th>
                        <?php if ($is_admin): ?> <th>Дії</th> <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_all->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                            <td><?php echo date("d.m.Y", strtotime($row['start_date'])); ?></td>
                            <td><?php echo date("d.m.Y", strtotime($row['end_date'])); ?></td>
                            <td><?php echo htmlspecialchars($row['location']); ?></td>
                            
                            <?php if ($is_admin): ?>
                                <td style="text-align: center;">
                                    <a href="delete_tournament.php?id=<?php echo $row['tournament_id']; ?>" 
                                       class="btn-delete"
                                       onclick="return confirm('Ви впевнені, що хочете видалити цей турнір?');">
                                       Видалити
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center; padding:20px;">Турнірів ще не додано.</p>
        <?php endif; ?>
    </div>
</div>

<footer>
    <p>&copy; 2025 Шаховий Клуб "Королівський Гамбіт". Всі права захищені.</p>
</footer>

</body>
</html>