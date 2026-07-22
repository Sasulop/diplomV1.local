<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: reg.php");
    exit;
}

$pageTitle = 'Гараж';
require_once 'inc/head.php';
require_once '../config/database.php';
require_once 'moduls/Car_care_modul.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $patronymic = $_POST['patronymic'] ?? '';
    $phone = $_POST['Phone_number'] ?? '';

    $stmt = $pdo->prepare("
        UPDATE User
        SET name=?, surname=?, patronymic=?, Phone_number=?
        WHERE id=?
    ");

    $stmt->execute([
        $name,
        $surname,
        $patronymic,
        $phone,
        $_SESSION['user_id']
    ]);
    

}        

$stm = $pdo->prepare("
SELECT 
    a.id AS application_id,
    a.Start_date,
    a.total_amount,
    a.status_id,

    ap.id AS position_id,
    ap.type_object,
    ap.quantity,
    ap.the_amount,

    -- ДАННЫЕ МАШИНЫ
    c.id AS car_id,
    c.Description AS car_description,
    c.Power,
    c.Number,
    c.price AS car_price,
    c.Overclocking,
    c.Drive,
    c.Box,
    
    -- Бренд и модель 
    m.model_name,
    s.name AS model_name_detail,
    
    -- Фото машины
    cp.photo_url AS main_photo,

    -- ДАННЫЕ ТРАССЫ
    h.id AS highway_id,
    h.name AS highway_name,
    h.Location,
    h.price AS highway_price,
    h.Description AS highway_description,
    h.image AS highway_image,
    h.turns,

    -- УСЛУГИ
    serv.name_service,
    ts.name AS service_type_name

FROM Application a

LEFT JOIN Application_position ap 
    ON a.id = ap.application_id

LEFT JOIN service serv 
    ON ap.service_id = serv.id

LEFT JOIN type_service ts 
    ON serv.type_service = ts.id

LEFT JOIN car c 
    ON ap.car_id = c.id 
    AND ap.type_object = 'car'


LEFT JOIN stamp_car s 
    ON c.model = s.id

LEFT JOIN model m 
    ON s.Model = m.id

LEFT JOIN car_photos cp 
    ON c.id = cp.car_id 
    AND cp.is_main = 1

LEFT JOIN highways h 
    ON ap.highway_id = h.id 
    AND ap.type_object = 'highway'

WHERE a.user_id = ?

ORDER BY 
    a.Start_date DESC,
    a.id,
    FIELD(ap.type_object, 'car', 'highway'),
    ap.id;
");

$stm->execute([$_SESSION['user_id']]);
$history = $stm->fetchAll(PDO::FETCH_ASSOC);

// Получаем данные пользователя
$stmtUser = $pdo->prepare("SELECT name, surname, patronymic, email, Phone_number
FROM User
WHERE id = ?");
$stmtUser->execute([$_SESSION['user_id']]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

?>

<div class="lk">
    <div class="left_menu">
        <div class="one_fav_dev">
            <img class="im_pers" src="img/pers.png">
            <div class="name_person">
                <div class="box_name_phone">
                    <div class="no_dec">
                        <span class="sp_lk">ФИО:</span> 
                        <?= htmlspecialchars($user['surname'] ?? '') . ' ' . 
                           htmlspecialchars($user['name'] ?? '') . ' ' . 
                           htmlspecialchars($user['patronymic'] ?? '') ?>
                    </div>
                    <div class="no_dec">
                        <span class="sp_lk">Почта:</span> 
                        <?= htmlspecialchars($user['email'] ?? '') ?>
                    </div>
                    <div class="no_dec">
                        <span class="sp_lk">Телефон:</span> 
                        <?= htmlspecialchars($user['Phone_number'] ?? '') ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="butt_lk">
            <div class="but_active">
                <a class="redact_info" href="#edit_profile">Изменить данные</a>
            </div>
        </div>
    </div>
    
    <div class="main_lk_history">
        <div class="kors">История</div>
        <div class="fap">

<?php
// Группируем по заявкам
$applications = [];

foreach ($history as $row) {
    $appId = $row['application_id'];

    if (!isset($applications[$appId])) {
        $applications[$appId] = [
            'info' => $row,
            'cars' => [],
            'highways' => []
        ];
    }

    if ($row['type_object'] === 'car') {
        $applications[$appId]['cars'][] = $row;
    }

    if ($row['type_object'] === 'highway') {
        $applications[$appId]['highways'][] = $row;
    }
}
?>

<?php if (empty($applications)): ?>
    <div style="text-align: center; padding: 50px; color: #666;">
        У вас пока нет заказов
    </div>
<?php else: ?>
    <?php foreach ($applications as $app): ?>
        <div class="back_hist">
            <div class="top">
                <!-- АВТОМОБИЛИ -->
                <?php if (!empty($app['cars'])): ?>
                <div>
                    <div class="name_cat">
                        <div>Автомобиль</div>
                    </div>

                    <?php foreach ($app['cars'] as $car): 
                        $carName = trim(($car['model_name'] ?? '') . ' ' . ($car['model_name_detail'] ?? ''));
                    ?>
                        <div class="block_avto">
                            <div>
                                <img class="image_redact" 
     src="<?= !empty($car['main_photo']) ? htmlspecialchars($car['main_photo']) : 'img/zag.png' ?>"
     alt="Авто"
     onerror="this.src='img/zag.png'">
                            </div>
                            <div class="for_alig">
                                <div>
                                    <?= htmlspecialchars($carName ?: 'Автомобиль') ?>
                                </div>
                                <div class="special_dop_info">
                                    <div class="opas">
                                        <?= (int)($car['quantity'] ?? 0) ?> ч.
                                    </div>
                                    <div>
                                        <?= number_format((float)($car['the_amount'] ?? 0), 0, '.', ' ') ?> ₽
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- ТРАССЫ -->
                <?php if (!empty($app['highways'])): ?>
                <div class="mest">
                    <div class="name_cat">
                        <div>Место</div>
                    </div>

                    <?php foreach ($app['highways'] as $highway): ?>
                        <div class="block_avto">
                            <div>
                                <img class="image_redact" 
                                     src="uploads/<?= htmlspecialchars($highway['highway_image'] ?? 'image 40.png') ?>"
                                     alt="Трасса">
                            </div>
                            <div class="for_alig">
                                <div>
                                    <?= htmlspecialchars($highway['highway_name'] ?? 'Трасса') ?>
                                </div>
                                <div class="special_dop_info">
                                    <div class="opas">
                                        <?= (int)($highway['quantity'] ?? 0) ?> ч.
                                    </div>
                                    <div>
                                        <?= number_format((float)($highway['the_amount'] ?? 0), 0, '.', ' ') ?> ₽
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- СУММА И ДАТА -->
            <div class="sum_lk">
                <div class="sell_hist">
                    <?= number_format((float)($app['info']['total_amount'] ?? 0), 0, '.', ' ') ?> ₽
                </div>
                <div class="data_hist">
                    <?= date('d.m.Y H:i', strtotime($app['info']['Start_date'] ?? 'now')) ?>
                </div>
                <div class="status_hist">
                    Статус: 
                    <?php 
                    $status = (int)($app['info']['status_id'] ?? 1);
                    if ($status == 1) echo 'В обработке';
                    elseif ($status == 2) echo 'Выполнено';
                    elseif ($status == 3) echo 'Отменён';
                    ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

        </div>
    </div>
</div>

<!-- Модальное окно редактирования профиля -->
<div id="edit_profile" class="modal_lk">
    <div class="modal_window_lk">
        <a href="#" class="close_lk">✕</a>
        <div class="modal_title_lk">Редактировать профиль</div>

        <form class="form_modals_lk" method="POST" action="">
            <input class="area"
                   type="text"
                   name="name"
                   value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                   placeholder="Имя"
                   required>

            <input class="area"
                   type="text"
                   name="surname"
                   value="<?= htmlspecialchars($user['surname'] ?? '') ?>"
                   placeholder="Фамилия"
                   required>

            <input class="area"
                   type="text"
                   name="patronymic"
                   value="<?= htmlspecialchars($user['patronymic'] ?? '') ?>"
                   placeholder="Отчество">

            <input class="area"
                   type="text"
                   name="Phone_number"
                   value="<?= htmlspecialchars($user['Phone_number'] ?? '') ?>"
                   placeholder="Телефон"
                   required>

            <button class="otp_zav" type="submit">Сохранить</button>
        </form>
    </div>
</div>

<?php
require_once 'inc/footer.php';
?>