<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/main.css?v=<?php echo time(); ?>">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <title><?php echo $pageTitle ?? 'Overstreet'; ?></title>
</head>

<body>
    <header class="shap">
        <input type="checkbox" id="burger-checkbox" class="burger-checkbox">
        <label class="burger" for="burger-checkbox"></label>
        <a href="index.php" class="name_over list_link">
            OVERSTREET
</a>
        <div class="list_link">
            <ul class="lus">
                <div class="pr">
                    <li class="ls"><a href="index.php">Главная</a></li>
                    <li class="ls"><a href="news.php">Новости</a></li>
                    <li class="ls"><a href="trass_all.php">Трассы</a></li>
                    <li class="ls"><a href="garag.php">Гараж</a></li>
                    <li class="ls"><a href="zayv.php">Оформить</a></li>
                    <!-- <li class="ls"><a href="admin_table.php">На работу Уолтер</a></li> -->
                </div>
                <div class="lv">
                    <li class="ls"><a href="lk.php"><img class="per" src="img/material-symbols_person.png"></a></li>
                </div>
            </ul>

        </div>
    </header>
    <main>
    