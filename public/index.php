<?php
session_start();
$user = null;
require_once '../config/database.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT Phone_Number FROM User WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

$pageTitle = 'Главная - Overstreet';
require_once 'inc/head.php';
require_once 'moduls/Car_care_modul.php';
require_once 'moduls/news_cart_modul.php';

// Запрос для трасс на главной
$sql_highways = "SELECT * FROM highways WHERE is_active=1 ORDER BY name LIMIT 3";
$result_highways = $pdo->query($sql_highways);
$highways_list = $result_highways->fetchAll();

// Запрос для событий
$sql = "SELECT * FROM events WHERE is_active=1 ORDER BY name";
$result = $pdo->query($sql);
$events = $result->fetchAll();

// Запрос для мастеров
$sql_masters = "SELECT * FROM masters ORDER BY name LIMIT 3";
$result_master = $pdo->query($sql_masters);
$masters = $result_master->fetchAll();

?>

<div class="str1">
    <div class="abs">
        <div class="name">OVERSTREET</div>
        <div class="slogan">Дрифт среда для любителей</div>
    </div>
    <div class="tran_global">
        <a href="#target_master" class="transition1 t">
            <div class="block">
                <div class="s">МАСТЕРА</div>
                <div class="strs">
                    <div class="str_con">
                        <img src="img/Vectors.png">
                    </div>
                </div>
            </div>
        </a>
        <a href="trass_all.php" class="transition2 t">
            <div class="block">
                <div class="s">ТРАССЫ</div>
                <div class="strs">
                    <div class="str_con">
                        <img src="img/Vectors.png">
                    </div>
                </div>
            </div>
        </a>
        <a class="transition3 t" href="garag.php">
            <div class="block">
                <div class="s">МАШИНЫ</div>
                <div class="strs">
                    <div class="str_con">
                        <img src="img/Vectors.png">
                    </div>
                </div>
            </div>
        </a>
        <a class="transition4 t" href="news.php">
            <div class="block">
                <div class="s">НОВОСТИ</div>
                <div class="strs">
                    <div class="str_con">
                        <img src="img/Vectors.png">
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="str2">
    <div class="event">События</div>
    <div>
        <div class="swiper size_swaip">
            <div class="swiper-wrapper">
                <?php foreach($events as $event):
                    $desc = mb_substr($event['description_mini'], 0, 80) . '...';
                ?>
                <div class="swiper-slide">
                    <a class="events1" style="background-image: url('uploads/<?php echo $event['image']?>');" href="events.php?id=<?php echo $event['id']; ?>">
                        <div class="block_event">
                            <div class="event_size">
                                <div class="s_event"><?php echo $event['name']?></div>
                                <div class="s_event_mini">
                                    <?php echo $desc?>
                                </div>
                            </div>
                            <button class="but_event">Подробнее</button>
                            <div class="str">
                                <div class="str_con">
                                    <img src="img/Vectors.png">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach;?>
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
        <div class="box_perelist">
            <button id="prev" class="sl_str_lev">
                <img src="img/Vectorse.png">
            </button>
            <div class="wit_ped">
                <div class="swiper-pagination"></div>
            </div>
            <button id="next" class="sl_str_prav">
                <img src="img/Vectors.png">
            </button>
        </div>
    </div>

    <div class="event ns">Новости</div>
    <div class="news_global">
        <?= news_cart($pdo,3) ?>
    </div>
    <div class="centr">
        <a href="news.php"><button class="ns_button">Больше новостей</button></a>
    </div>
</div>

<div class="str3">
    <div class="name_tras">Трассы</div>
    <div class="tras_block">
        <div class="number_tr">
            <?php foreach($highways_list as $highway): ?>
            <div class="tras">
                <div class="bl_color_tras"><img class="tras_img" src="img/Mask group.png"></div>
                <div>
                    <div class="tras_block">
                        <div class="zag_tr"><?php echo $highway['name']?></div>
                        <hr class="zag_pol">
                    </div>
                    <div class="palki">
                        <hr>
                        <div class="gor_tr">Новосибирск</div>
                        <hr>
                    </div>
                    <div class="opis_tras">
                        <div>Место расположения: <?php echo $highway['Location'] ?? 'ул. Советская' ?></div>
                        <div>Повороты: <?php echo $highway['turns'] ?? '13' ?></div>
                        <div>Длина: <?php echo $highway['length'] ?? '4078 метров' ?></div>
                        <a class="a_non_dec" href="trass.php?id=<?php echo $highway['id'];?>">Подробнее →</a>
                    </div>
                </div>
            </div>
            <?php endforeach?>
        </div>
    </div>
    <div class="centr">
        <a href="trass_all.php"><button class="button_bol">Больше трасс</button></a>
    </div>
</div>

<div class="str4">
    <div class="name_garage_global">Наш гараж</div>
    <div class="cart_car_global">
        <?= renderAllCars($pdo, 3) ?>
    </div>
    <div class="centr">
        <a href="garag.php"><button class="button_bol">Больше машин</button></a>
    </div>
</div>

<div class="str5">
    <div id="target_master" class="name_master">Мастера</div>
    <div class="opis_master">Профессиональные пилоты с многолетним опытом на трассе и в преподавании. Они не
        просто учат жать на газ — они ставят технику, объясняют физику дрифта и учат чувствовать автомобиль. Их
        цель — ваш быстрый прогресс и абсолютная безопасность на треке.</div>
    <div class="flex_opis">
        <div class="dop_master">Четкие инструкции по рации прямо во время заезда.</div>
        <div class="dop_master">Четкие инструкции по рации прямо во время заезда.</div>
        <div class="dop_master">Авторские методики обучения от действующих спортсменов.</div>
    </div>
    <div class="cart_master_global">
        <?php foreach($masters as $master): ?>
        <div class="cart_master">
            <div class="img_mast"><img class="img_mast_dop" src="uploads/<?php echo $master['image'];?>"></div>
            <div class="box_text">
                <div class="glav_name_master"><?php echo $master['name']." ". $master['famile']." " .$master['patronymic'];?></div>
                <div class="color_dop"><?php echo $master['achievements']?></div>
                <div>Опыт: <?php echo $master['experience']?></div>
                <div>Стиль обучения: <?php echo $master['learning_style']?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="centr otd">
        <button class="but_mast">Больше мастеров</button>
    </div>
</div>

<div class="str6">
    <div class="vopr_global">Часто задаваемые вопросы по Бронированию и оплате</div>
    <div class="box_vopr">
        <details class="row_vopr">
            <summary>1.1. Как забронировать трассу или автомобиль</summary>
            <p class="p_details">Выберите трассу и автомобиль, укажите дату и время, заполните форму заявки. Наш менеджер свяжется с вами для подтверждения.</p>
        </details>
        <details class="row_vopr">
            <summary>1.2. Какие способы оплаты доступны</summary>
            <p class="p_details">Оплата производится наличными или банковской картой перед началом заезда.</p>
        </details>
        <details class="row_vopr">
            <summary>1.3. Нужны ли водительские права</summary>
            <p class="p_details">Да, для аренды автомобиля необходимы водительские права категории B.</p>
        </details>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>

<?php
require_once 'inc/footer.php';
?>