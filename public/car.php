<?php
$pageTitle = 'Какая-то тачка';
require_once 'inc/head.php';
require_once '../config/database.php';
require_once 'moduls/Car_care_modul.php';

$id = $_GET['id'] ?? 0;
$id = (int)$id;

if ($id <= 0) {
    header('Location: garag.php');
    exit;
}


$sql = "SELECT 
            car.*,
            stamp_car.name AS stamp_name,
            model.model_name,
            (SELECT photo_url FROM car_photos 
             WHERE car_photos.car_id = car.id AND car_photos.is_main = 1 
             LIMIT 1) AS main_photo
        FROM car
        LEFT JOIN stamp_car ON car.model = stamp_car.id           -- car.model → stamp_car.id
        LEFT JOIN model ON stamp_car.Model = model.id             -- stamp_car.Model → model.id
        WHERE car.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    header('Location: garag.php');
    exit;
}

// Получаем все фото автомобиля
$stmt = $pdo->prepare("SELECT * FROM car_photos WHERE car_id = ? ORDER BY is_main DESC, id DESC");
$stmt->execute([$id]);
$photos = $stmt->fetchAll();  

$fullCarName = $car['model_name'] . ' ' . $car['stamp_name'];
?>
         
<div class="car">
    <div class="name_avto_podrobno"><?php echo $fullCarName ?></div>
    <div class="box_car_podrobnee">
        <?php if (count($photos) > 0): ?>
            <div class="gallery">
                <!-- Основной слайдер -->
                <div class="swiper main-swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($photos as $photo): ?>
                            <div class="swiper-slide">
                                <img class="car_img_main" src="<?php echo htmlspecialchars($photo['photo_url']); ?>" alt="<?php echo htmlspecialchars($fullCarName); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Навигация -->
                    <div class="swiper-button-next"><img class="button_sw_righ" src="img/iconoir_arrow-righ-circle.png"></div>
                    <div class="swiper-button-prev"><img class="button_sw_left" src="img/iconoir_arrow-left-circle.png"></div>
                </div>
                
                <!-- Слайдер миниатюр -->
                <div class="swiper thumbs-swiper">
                    <div class="swiper-wrapper mini">
                        <?php foreach ($photos as $photo): ?>
                            <div class="swiper-slide">
                                <img class="img_mini" src="<?php echo htmlspecialchars($photo['photo_url']); ?>" alt="mini">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Заглушка если нет фото -->
            <div class="gallery">
                <div class="swiper main-swiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="img/zag.png" alt="Нет фото">
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>                 
        
        <div class="box_car">
            <div class="price_car"><?php echo number_format($car['price'], 0, '.', ' '); ?> ₽/час</div>
            
            <div class="korobka_car">
                <div class="main_text_car">Другие характеристики</div>
                <div class="nomain_text_car"><?php echo nl2br(htmlspecialchars($car['Description'])); ?></div>
            </div>
            
            <div class="for_gap">
                <div class="one_stold">
                    <div class="soed_cars">
                        <div class="yelow_cars">
                            <div><img src="img/speed.png" alt="Разгон"></div>
                            <div>Разгон</div>
                        </div>
                        <div class="noyelow_cars">
                            <div><?php echo htmlspecialchars($car['Overclocking']); ?> с.</div>
                        </div>
                    </div>
                    <div class="soed_cars">
                        <div class="yelow_cars">
                            <div><img src="img/tabler_car-4wd-filled.png" alt="Привод"></div>
                            <div>Привод</div>
                        </div>
                        <div class="noyelow_cars">
                            <div><?php echo htmlspecialchars($car['Drive']); ?></div>
                        </div>
                    </div>
                </div>
                <div class="two_stold">
                    <div class="soed_cars">
                        <div class="yelow_cars">
                            <div><img src="img/material-symbols_auto-transmission.png" alt="Коробка"></div>
                            <div>Коробка</div>
                        </div>
                        <div class="noyelow_cars">
                            <div><?php echo htmlspecialchars($car['Box']); ?></div>
                        </div>
                    </div>
                    <div class="soed_cars">
                        <div class="yelow_cars">
                            <div><img src="img/tabler_engine-filled.png" alt="Мощность"></div>
                            <div>Мощность</div>
                        </div>
                        <div class="noyelow_cars">
                            <div><?php echo htmlspecialchars($car['Power']); ?> л.с.</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="box_ofor_car">
                <a href="zayv.php?add_car=<?= (int)$car['id'] ?>" class="ofor">Оформить</a>
            </div>
        </div>
    </div>
    
    <div class="qvest_for_tras dop_car">Часто задаваемые вопросы по аренде Авто</div>
    <div class="block_for_quection">
        <div class="box_vopr_car">
            <details class="box_for_quection">
                <summary>1.1. Как забронировать трассу или автомобиль</summary>
                <p class="p_details">Стиль обучения: Энергичный и практичный. Ставит базовую технику до автоматизма,
                    затем добавляет сложные элементы. Развивает уверенность за рулем.</p>
            </details>
            <details class="box_for_quection">
                <summary>1.2. Какие документы нужны для аренды</summary>
                <p class="p_details">Для аренды автомобиля необходимы водительские права категории B и паспорт.</p>
            </details>
            <details class="box_for_quection">
                <summary>1.3. Есть ли ограничения по стажу вождения</summary>
                <p class="p_details">Минимальный стаж вождения для аренды наших автомобилей - 1 год.</p>
            </details>
        </div>
    </div>

    <div class="name_garage_global dop_name_car">Остальные авто</div>
    <div class="cart_car_global">
        <?= renderAllCars($pdo, 3) ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // Инициализация свайпера только если есть фото
    <?php if (count($photos) > 0): ?>
    const thumbsSwiper = new Swiper('.thumbs-swiper', {
        spaceBetween: 10,
        slidesPerView: 5,
        freeMode: true,
        watchSlidesProgress: true,
    });

    const mainSwiper = new Swiper('.main-swiper', {
        spaceBetween: 10,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        thumbs: {
            swiper: thumbsSwiper,
            slideThumbActiveClass: 'swiper-slide-thumb-active'
        },
    });
    <?php endif; ?>
</script>

<?php
require_once 'inc/footer.php';
?>
        
