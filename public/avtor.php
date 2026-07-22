<?php
session_start();
    require_once '../config/database.php';
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email=trim($_POST['email']);
        $password=trim($_POST['password']);
        $error="";
        if(!$email || !$password){
            $error="Заполните все";
        };

        $stmt=$pdo->prepare("SELECT id,role,password,is_verified FROM User WHERE email = ? ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user) {
            $error = "Неверный email или пароль";
        } elseif (!password_verify($password, $user['password'])) {
            $error = "Неверный email или пароль";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 2) {
                
                header("Location: admin_table.php");
                exit;
            } else {
                 header("Location: lk.php");
                 exit;
             }
            }
 
    }
    require_once 'inc/head.php';
    ?>
    <div class="form_centr">
    <form class="reg_form" method="POST" action="avtor.php">
        <div class="text_reg_logo">OVERSTREET</div>
        <div class="text_reg">Авторизация</div>
        <div class="input_form">
            <input class="input_reg" type="email" name="email" placeholder="Введите email">
            <input class="input_reg" type="password" name="password" placeholder="Введите пароль">
             <?php if (!empty($error)): ?>
                    <p class="error"><?php echo htmlspecialchars($error,  ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif;?>
        </div>
        <input class="button_dorm_reg" type="submit">
       
        <a class="form_reg_avto_link">Регистрация</a>
    </form>
</div>
<?php 
require_once 'inc/footer.php'?>