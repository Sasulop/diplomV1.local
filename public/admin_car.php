<?php
require_once '../config/database.php';

// Функция для удаления изображения
function deleteImage($filepath)
{
    if (empty($filepath)) return;

    $fullPath = __DIR__ . "/" . $filepath;
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

$brands = $pdo->query("
    SELECT 
        model.id,
        model.model_name AS brand_name
    FROM model
    ORDER BY model.model_name
")->fetchAll();

$models_with_brands = $pdo->query("
    SELECT 
        stamp_car.id,
        stamp_car.name AS model_name,
        model.model_name AS brand_name
    FROM stamp_car
    LEFT JOIN model ON stamp_car.Model = model.id
    ORDER BY model.model_name, stamp_car.name
")->fetchAll();

/* СКРЫТЬ/ПОКАЗАТЬ АВТОМОБИЛЬ */
if (isset($_POST['toggle_car'])) {
    $car_id = (int)$_POST['car_id'];

    // Получаем текущий статус
    $stmt = $pdo->prepare("SELECT is_active FROM car WHERE id = ?");
    $stmt->execute([$car_id]);
    $current = $stmt->fetchColumn();

    // Инвертируем статус
    $newStatus = $current ? 0 : 1;

    $pdo->prepare("UPDATE car SET is_active = ? WHERE id = ?")->execute([$newStatus, $car_id]);

    header("Location: admin_car.php");
    exit;
}

/* УДАЛЕНИЕ АВТОМОБИЛЯ */
if (isset($_POST['delete_car'])) {
    $car_id = (int)$_POST['car_id'];

    // Проверяем, есть ли связанные заявки
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM Application_position 
        WHERE car_id = ? AND type_object = 'car'
    ");
    $stmt->execute([$car_id]);
    $result = $stmt->fetch();

    if ($result['count'] > 0) {
        $_SESSION['error_message'] = "Невозможно удалить автомобиль. Он используется в {$result['count']} заявке(ах).";
        header("Location: admin_car.php");
        exit;
    }

    // Получаем информацию об автомобиле
    $stmt = $pdo->prepare("SELECT * FROM car WHERE id = ?");
    $stmt->execute([$car_id]);
    $car = $stmt->fetch();

    if ($car) {
        // Получаем все фото автомобиля
        $stmt = $pdo->prepare("SELECT photo_url FROM car_photos WHERE car_id = ?");
        $stmt->execute([$car_id]);
        $photos = $stmt->fetchAll();

        // Удаляем файлы фото
        foreach ($photos as $photo) {
            deleteImage($photo['photo_url']);
        }

        // Удаляем записи о фото из БД
        $pdo->prepare("DELETE FROM car_photos WHERE car_id = ?")->execute([$car_id]);

        // Удаляем запись об автомобиле из БД
        $pdo->prepare("DELETE FROM car WHERE id = ?")->execute([$car_id]);
    }

    header("Location: admin_car.php");
    exit;
}

if (isset($_POST['delete_photo'])) {
    $photo_id = (int)$_POST['photo_id'];
    $car_id   = (int)$_POST['car_id'];

    $stmt = $pdo->prepare("
        SELECT photo_url, is_main 
        FROM car_photos 
        WHERE id = ? AND car_id = ?
    ");
    $stmt->execute([$photo_id, $car_id]);
    $photo = $stmt->fetch();

    if ($photo) {
        $pdo->beginTransaction();

        $pdo->prepare("
            DELETE FROM car_photos 
            WHERE id = ? AND car_id = ?
        ")->execute([$photo_id, $car_id]);

        // Удаляем файл
        deleteImage($photo['photo_url']);

        if ($photo['is_main']) {
            $stmt = $pdo->prepare("
                SELECT id 
                FROM car_photos 
                WHERE car_id = ? 
                LIMIT 1
            ");
            $stmt->execute([$car_id]);
            $newMain = $stmt->fetch();

            if ($newMain) {
                $pdo->prepare("
                    UPDATE car_photos 
                    SET is_main = 1 
                    WHERE id = ?
                ")->execute([$newMain['id']]);
            }
        }

        $pdo->commit();
    }

    header("Location: admin_car.php");
    exit;
}

if (isset($_POST['set_main'])) {
    $photo_id = (int)$_POST['photo_id'];
    $car_id   = (int)$_POST['car_id'];

    $pdo->beginTransaction();

    $pdo->prepare("
        UPDATE car_photos
        SET is_main = 0
        WHERE car_id = ?
    ")->execute([$car_id]);

    $pdo->prepare("
        UPDATE car_photos
        SET is_main = 1
        WHERE id = ? AND car_id = ?
    ")->execute([$photo_id, $car_id]);

    $pdo->commit();

    header("Location: admin_car.php");
    exit;
}

if (isset($_POST['save_car'])) {
    $pdo->prepare("
        UPDATE car SET
            model = ?,
            Power = ?,
            Number = ?,
            price = ?,
            Description = ?,
            Overclocking = ?,
            Drive = ?,
            Box = ?
        WHERE id = ?
    ")->execute([
        $_POST['model_id'],
        $_POST['power'],
        $_POST['number'],
        $_POST['price'],
        $_POST['description'],
        $_POST['overclocking'],
        $_POST['drive'],
        $_POST['box'],
        $_POST['car_id']
    ]);

    header("Location: admin_car.php");
    exit;
}

if (isset($_POST['add_car'])) {
    $pdo->prepare("
        INSERT INTO car 
        (model, Power, Number, price, Description, Overclocking, Drive, Box, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
    ")->execute([
        $_POST['model_id'],
        $_POST['power'],
        $_POST['number'],
        $_POST['price'],
        $_POST['description'],
        $_POST['overclocking'],
        $_POST['drive'],
        $_POST['box']
    ]);

    header("Location: admin_car.php");
    exit;
}

if (isset($_POST['upload_photo']) && isset($_FILES['photo'])) {
    $car_id = (int)$_POST['car_id'];

    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        die("Ошибка загрузки файла");
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($_FILES['photo']['type'], $allowedTypes)) {
        die("Разрешены только JPG, PNG, WEBP");
    }

    $uploadDir = __DIR__ . "/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid() . "." . $extension;
    $fullPath = $uploadDir . $fileName;
    $dbPath = "uploads/" . $fileName;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $fullPath)) {
        $pdo->prepare("
            INSERT INTO car_photos (car_id, photo_url, is_main)
            VALUES (?, ?, 0)
        ")->execute([$car_id, $dbPath]);
    } else {
        die("Не удалось сохранить файл");
    }

    header("Location: admin_car.php");
    exit;
}

// ПОЛУЧАЕМ ПАРАМЕТРЫ ФИЛЬТРАЦИИ
$brandFilter = $_GET['brand'] ?? '';
$idSort = $_GET['sort'] ?? '';
$showHidden = $_GET['show_hidden'] ?? '';

$where = [];
$params = [];

if (!empty($brandFilter)) {
    $where[] = "model.id = :brand";
    $params['brand'] = $brandFilter;
}

// Фильтр по скрытым/видимым
if ($showHidden !== 'show') {
    $where[] = "car.is_active = 1";
}

// SQL запрос с правильными связями
$sql = "
SELECT 
    car.*,
    stamp_car.name AS model_name,
    model.model_name AS brand_name,
    model.id AS brand_id
FROM car
LEFT JOIN stamp_car ON car.model = stamp_car.id
LEFT JOIN model ON stamp_car.Model = model.id
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Сортировка
if ($idSort == 1) {
    $sql .= " ORDER BY car.id ASC";
} else {
    $sql .= " ORDER BY car.id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Подсчет использования автомобилей в заявках
$carUsage = [];
$stmt = $pdo->query("
    SELECT car_id, COUNT(*) as count 
    FROM Application_position 
    WHERE type_object = 'car' AND car_id IS NOT NULL
    GROUP BY car_id
");
while ($row = $stmt->fetch()) {
    $carUsage[$row['car_id']] = $row['count'];
}

require_once 'inc/admin_head.php';
?>

<div class="for_mar">
    <div class="name_admin">МАШИНЫ</div>
    <div class="box_garage adm">
        <form method="GET" class="box_garage adm">
            <img src="img/mage_filter.png">

            <!-- ФИЛЬТР ПО БРЕНДАМ (только model.model_name) -->
            <select class="s_redact_zav fil" name="brand">
                <option value="">Все бренды</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b['id'] ?>"
                        <?= $brandFilter == $b['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['brand_name']) ?> <!-- Только название бренда -->
                    </option>
                <?php endforeach; ?>
            </select>

            <select class="s_redact_zav fil" name="sort">
                <option value="2" <?= $idSort == 2 ? 'selected' : '' ?>>По убыванию ID</option>
                <option value="1" <?= $idSort == 1 ? 'selected' : '' ?>>По возрастанию ID</option>
            </select>
            <select class="s_redact_zav fil" name="show_hidden">
                <option value="" <?= $showHidden == '' ? 'selected' : '' ?>>Только активные</option>
                <option value="show" <?= $showHidden == 'show' ? 'selected' : '' ?>>Показать все (включая скрытые)</option>
            </select>
            <button class="but_tras" type="submit">Фильтр</button>
        </form>
    </div>

    <div>
        <div class="add_avto">
            <button class="button_car_adm" type="button" onclick="addCarForm()">
                Добавить ещё авто
            </button>
        </div>

        <div id="new-cars-container"></div>

        <?php foreach ($cars as $car): ?>
            <details class="box_for_quection col_mob">
                <summary>
                    <div class="avto">
                        <?php
                        $name_car = $car['brand_name'] . ' ' . $car['model_name'];
                        ?>
                        <div class="details_avto"><?= htmlspecialchars($name_car) ?></div>
                        <div>Id #<?= $car['id'] ?></div>
                    </div>
                </summary>

                <form class="choto" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="car_id" value="<?= $car['id'] ?>">

                    <div class="dop_info_adm">
                        <div class="for_norm_pol">
                            <div class="for_width">Модель авто:</div>
                            <select class="s_redact_zav fil" name="model_id">
                                <?php foreach ($models_with_brands as $m): ?>
                                    <option value="<?= $m['id'] ?>"
                                        <?= $car['model'] == $m['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['brand_name'] . ' ' . $m['model_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Цена:</div>
                            <textarea class="text_adm" name="price"><?= htmlspecialchars($car['price']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Общее описание:</div>
                            <textarea class="text_adm" name="description"><?= htmlspecialchars($car['Description']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Номер:</div>
                            <textarea class="text_adm" name="number"><?= htmlspecialchars($car['Number']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Разгон:</div>
                            <textarea class="text_adm" name="overclocking"><?= htmlspecialchars($car['Overclocking']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Коробка:</div>
                            <textarea class="text_adm" name="box"><?= htmlspecialchars($car['Box']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Привод:</div>
                            <textarea class="text_adm" name="drive"><?= htmlspecialchars($car['Drive']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Мощность:</div>
                            <textarea class="text_adm" name="power"><?= htmlspecialchars($car['Power']) ?></textarea>
                        </div>

                        <div class="for_norm_pol_photo">
                            <div class="for_width">Фотографии:</div>
                            <?php
                            $stmt = $pdo->prepare("
                                SELECT * 
                                FROM car_photos 
                                WHERE car_id = ?
                                ORDER BY is_main DESC, id DESC
                            ");
                            $stmt->execute([$car['id']]);
                            $photos = $stmt->fetchAll();
                            ?>

                            <?php foreach ($photos as $photo): ?>
                                <div class="place_car_adm">
                                    <img class="img_car_adm" src="<?= htmlspecialchars($photo['photo_url']) ?>">

                                    <?php if (!$photo['is_main']): ?>
                                        <div class="button_car_adm_abs">
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                                                <button class="button_car_adm" type="submit" name="set_main">
                                                    Сделать главным
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <div class="button_car_adm_abs">
                                                <strong>Главное фото</strong>
                                            <?php endif; ?>

                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                                                <button class="button_car_adm" type="submit" name="delete_photo"
                                                    onclick="return confirm('Удалить фото?')">
                                                    Удалить
                                                </button>
                                            </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <form method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                                        <input type="file" name="photo" required>
                                        <button class="button_car_adm" type="submit" name="upload_photo">
                                            Загрузить фото
                                        </button>
                                    </form>
                                </div>

                                <div class="admin_button" >
                                    <button class="but_tras" type="submit" name="save_car">Сохранить</button>

                                    <button class="but_tras" type="submit" name="toggle_car"
                                        style="background-color: <?= $car['is_active'] ? '#ffc107' : '#b1bd10' ?>;">
                                        <?= $car['is_active'] ? 'Скрыть' : 'Показать' ?>
                                    </button>

                                    <?php if (isset($carUsage[$car['id']]) && $carUsage[$car['id']] > 0): ?>
                                        <button class="but_tras" type="button" disabled style="background-color: #6c757d;">
                                            Используется в заявках
                                        </button>
                                    <?php else: ?>
                                        <button class="but_tras" type="submit" name="delete_car"
                                            onclick="return confirm('Удалить автомобиль?')"
                                            style="background-color: #dc3545;">
                                            Удалить
                                        </button>
                                    <?php endif; ?>
                                </div>
                        </div>
                </form>
            </details>
        <?php endforeach; ?>
    </div>
</div>

<!-- Шаблон для новой машины -->
<div id="car-template" style="display:none;">
    <details class="box_for_quection col_mob car-form" open>
        <summary>
            <div class="avto">
                <div>Новая машина</div>
                <div>Id #новый</div>
            </div>
        </summary>

        <form class="choto" method="POST">
            <div class="dop_info_adm">
                <div class="for_norm_pol">
                    <div class="for_width">Модель авто:</div>
                    <select class="s_redact_zav fil" name="model_id" required>
                        <option value="">Выберите модель</option>
                        <?php foreach ($models_with_brands as $m): ?>
                            <option value="<?= $m['id'] ?>">
                                <?= htmlspecialchars($m['brand_name'] . ' ' . $m['model_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Цена:</div>
                    <textarea class="text_adm" name="price" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Описание:</div>
                    <textarea class="text_adm" name="description" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Номер:</div>
                    <textarea class="text_adm" name="number" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Разгон:</div>
                    <textarea class="text_adm" name="overclocking" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Коробка:</div>
                    <textarea class="text_adm" name="box" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Привод:</div>
                    <textarea class="text_adm" name="drive" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Мощность:</div>
                    <textarea class="text_adm" name="power" required></textarea>
                </div>

                <button class="but_tras marg_adm_but" type="submit" name="add_car">
                    Добавить авто
                </button>
            </div>
        </form>
    </details>
</div>

<script>
    function addCarForm() {
        let template = document.getElementById('car-template');
        let container = document.getElementById('new-cars-container');
        let newForm = template.cloneNode(true);
        newForm.style.display = "block";
        newForm.removeAttribute("id");
        container.appendChild(newForm);
    }
</script>

</body>

</html>