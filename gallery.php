<?php 
session_start(); 
include 'connect.php'; 

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $pib = mysqli_real_escape_string($conn, $_POST['pib']);
    $birthdate = $_POST['birthdate'];
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $join_date = date('Y-m-d'); 


    $sql = "INSERT INTO members (full_name, birth_date, rank_title, join_date, password, role) 
            VALUES ('$pib', '$birthdate', '$level', '$join_date', '1111', 'user')"; 

    if ($conn->query($sql) === TRUE) {
        $message = "<p style='color: green; font-weight: bold; background: #e6ffed; padding: 10px; border-radius: 5px;'>Заявку успішно надіслано! Тепер ви є у списку учасників.</p>";
    } else {
        $message = "<p style='color: red; background: #fff5f5; padding: 10px; border-radius: 5px;'>Помилка бази даних: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <title>Галерея та Набір | Шаховий Клуб</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <h1>♟️ Галерея та Набір</h1>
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
        <section style="background: #e2e3e5; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
          <strong>Адмін-меню:</strong> 
          <button onclick="location.href='upload_photo.php'" class="admin-button">
            Завантажити нове фото
          </button>
        </section>
      <?php endif; ?>

      <section id="gallery">
        <h2>Клубне Життя та Турніри</h2>
        <div class="gallery-grid">
          <div class="gallery-item">
            <img src="./uploads/1765948602_konstantinos-papadopoulos-IMOg9ErOOsU-unsplash.jpg" alt="Фінал" />
            <div class="caption">Фінал міського чемпіонату</div>
          </div>
          </div>
      </section>

      <hr />

      <section id="recruitment">
        <h2>Набір на Шахи</h2>
        <?php echo $message; ?> <form class="recruitment-form" method="POST" action="gallery.php">
          <label for="pib">П.І.Б. заявника:</label>
          <input type="text" id="pib" name="pib" required />

          <label for="birthdate">Дата народження:</label>
          <input type="date" id="birthdate" name="birthdate" required />

          <label for="level">Рівень гри:</label>
          <select id="level" name="level" required>
            <option value="">-- Оберіть рівень --</option>
            <option value="Початківець">Початківець</option>
            <option value="Любитель">Любитель</option>
            <option value="Розрядник">Маю розряд</option>
          </select>

          <label for="phone">Контактний телефон:</label>
          <input type="tel" id="phone" name="phone" placeholder="0991234567" required />

          <button type="submit">Надіслати Заявку</button>
        </form>
      </section>
    </div>

    <footer>
      <p>&copy; 2025 Шаховий Клуб "Королівський Гамбіт"</p>
    </footer>
  </body>
</html>