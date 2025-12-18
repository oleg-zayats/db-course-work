<?php 
session_start(); 
include 'connect.php'; 
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8" />
    <title>Шаховий Клуб | Головна</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        <h1>♟️ Шаховий Клуб "Королівський Гамбіт"</h1>
        <nav>
            <a href="index.php">Головна</a>
            <a href="tournaments.php">Турніри</a>
            <a href="gallery.php">Галерея & Набір</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" style="color: #ff9999;">Вийти (<?php echo $_SESSION['user_name']; ?>)</a>
            <?php else: ?>
                <a href="login.php">Увійти</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="container">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <section style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ffeeba;">
                <h3 style="margin-top: 0;">🛠 Панель адміністратора</h3>
                <button onclick="location.href='add_news.php'" style="background-color: #e74c3c; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                    Додати новину
                </button>
                <a href="admin_page.php">
                    <button style="padding: 10px 20px; cursor: pointer;">Редагувати користувачів</button>
                </a>
            </section>
        <?php endif; ?>

        <section id="hero">
            <h2>Ласкаво просимо!</h2>
            <p style="text-align: center; font-size: 1.2em">
                Місце, де народжуються чемпіони та розвивається стратегічне мислення.
            </p>
            <a href="gallery.php#recruitment" class="cta-button">Приєднатися до клубу!</a>
        </section>

        <h2 style="color: white; text-align: center; margin-top: 40px;">Останні новини клубу</h2>
        <div class="news-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; padding: 20px;">
            <?php
            $sql_news = "SELECT * FROM news ORDER BY created_at DESC";
            $result_news = $conn->query($sql_news);

            if ($result_news && $result_news->num_rows > 0) {
                while($news_row = $result_news->fetch_assoc()) {
                    ?>
                    <div class="news-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c; color: #333;">
                        <h3 style="margin: 0 0 10px 0;"><?php echo htmlspecialchars($news_row['title']); ?></h3>
                        <small style="color: #888;">📅 <?php echo date('d.m.Y H:i', strtotime($news_row['created_at'])); ?></small>
                        <p style="margin-top: 10px; line-height: 1.5;"><?php echo nl2br(htmlspecialchars($news_row['content'])); ?></p>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align: center; grid-column: 1/-1;'>Новин поки немає.</p>";
            }
            ?>
        </div>

        <section id="about">
            <h2>Про Нас</h2>
            <p>Клуб "Королівський Гамбіт" заснований у 2018 році з метою популяризації шахів серед усіх вікових груп.</p>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 Шаховий Клуб "Королівський Гамбіт".</p>
    </footer>
</body>
</html>