<?php
require_once __DIR__ . '../../config/database.php';
require_once 'moduls/Car_care_modul.php';

?>

<?php

$pageTitle = 'Гараж';
require_once 'inc/head.php';
require_once '../config/database.php';
?>
<div class="garag">
    <div class="garag_name_global">Гараж</div>
    <div class="box_garage rrr">

        <form class="form_cl" method="GET" action="">
            <div class="search_form">
                <select name="model" class="s_redact_zav fil">
                    <option value="">Все марки</option>
                    <option value="Toyota">Toyota</option>
                    <option value="BMW">BMW</option>
                    <option value="Audi">Audi</option>
                </select>

                <select class="s_redact_zav fil" name="price">
                    <option value="">Любая цена</option>
                    <option value="1">До 3000</option>
                    <option value="2">3000 - 5000</option>
                    <option value="3">Более 5000</option>
                </select>

            </div>
            <div class="search_form">
                <input class="input_garage" type="text" name="search" placeholder="Поиск авто" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button class="but_tras" type="submit">Фильтр</button>
            </div>
        </form>
    </div>


    <div class="cart_car_global marg">
        <?php
        $filters = [
            'model' => $_GET['model'] ?? null,
            'price' => $_GET['price'] ?? null,
            'search' => $_GET['search'] ?? null
        ];
        echo renderAllCars($pdo, null, $filters); ?>

    </div>
</div>
<?php

require_once 'inc/footer.php';

?>