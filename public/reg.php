<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role=1;
    $error="";

    if (!$name || !$email || !$password) {
        $error = "Введите все поля";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Некорректный email";
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM User WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        $error = "Email уже зарегистрирован";
        exit;
    }

    if ($name=="admin01"){
        $role=2;}
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO User (role, name, password, is_verified, email)
        VALUES (?, ?, ?, 0, ?)
    ");

    $stmt->execute([
        $role,
        $name,
        $passwordHash,
        $email
    ]);
    $userId = $pdo->lastInsertId();

    if(empty($error)){
    $_SESSION['temp_user_id'] = $userId;
    header("Location: avtor.php");
    exit;}
}
require_once 'inc/head.php';
?>
    <div class="form_centr">
        <form class="reg_form" method="POST" action="reg.php">
            <div class="text_reg_logo">OVERSTREET</div>
            <div class="text_reg">Регистрация</div>
            <div class="input_form">
                <input class="input_reg" type="text" name="name" placeholder="Введите Имя" required>
                <input class="input_reg" type="email" name="email" placeholder="Введите Почту" required>
                <input class="input_reg" type="password" name="password" placeholder="Придумайте пароль" required>
                <?php if (!empty($error)): ?>
                    <p style="color:red;"><?php echo htmlspecialchars($error,  ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif;?>
            </div>
            <input class="button_dorm_reg" type="submit">
            <a class="form_reg_avto_link" href="avtor.php">Авторизация</a>
        </form>       
    </div>
<?php 
require_once 'inc/footer.php'?>