<?php
session_start();
require_once '../config/database.php';

// Функция для загрузки файла
function uploadImage($file)
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }

    // Папка uploads в той же директории (public/uploads/)
    $uploadDir = __DIR__ . "/uploads/";

    // Создаем папку если не существует
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid() . "." . $extension;
    $fullPath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        return $fileName;
    }

    return false;
}

// Функция для удаления изображения
function deleteImage($filename)
{
    if (empty($filename)) return;

    $filePath = __DIR__ . "/uploads/" . $filename;
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

/* ДОБАВЛЕНИЕ СОБЫТИЯ */
if (isset($_POST['add_event'])) {

    // Обработка загрузки изображения
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = uploadImage($_FILES['image']);

        if ($fileName) {
            $imageName = $fileName;
        } else {
            die("Ошибка: разрешены только JPG, PNG, WEBP, GIF");
        }
    }

    $stmt = $pdo->prepare("
        INSERT INTO events 
        (name, description_mini, place, date, price, description, image, time, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['description_mini'],
        $_POST['place'],
        $_POST['date'],
        $_POST['price'],
        $_POST['description'],
        $imageName,
        $_POST['time']
    ]);

    header("Location: admin_events.php");
    exit;
}

/* СКРЫТЬ/ПОКАЗАТЬ СОБЫТИЕ */
if (isset($_POST['toggle_event'])) {
    $event_id = (int)$_POST['event_id'];

    // Получаем текущий статус
    $stmt = $pdo->prepare("SELECT is_active FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $current = $stmt->fetchColumn();

    // Инвертируем статус
    $newStatus = $current ? 0 : 1;

    $pdo->prepare("UPDATE events SET is_active = ? WHERE id = ?")->execute([$newStatus, $event_id]);

    header("Location: admin_events.php");
    exit;
}

/* ОБНОВЛЕНИЕ СОБЫТИЯ */
if (isset($_POST['save_event'])) {
    $event_id = (int)$_POST['event_id'];
    $imageName = null;

    // Обработка загрузки нового изображения
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = uploadImage($_FILES['image']);

        if ($fileName) {
            $imageName = $fileName;

            // Получаем старое изображение для удаления
            $stmt = $pdo->prepare("SELECT image FROM events WHERE id = ?");
            $stmt->execute([$event_id]);
            $oldImage = $stmt->fetchColumn();
            if ($oldImage) {
                deleteImage($oldImage);
            }
        } else {
            die("Ошибка: разрешены только JPG, PNG, WEBP, GIF");
        }
    }

    // Обновляем данные
    if ($imageName) {
        $stmt = $pdo->prepare("
            UPDATE events SET
                name = ?,
                description_mini = ?,
                place = ?,
                date = ?,
                price = ?,
                description = ?,
                image = ?,
                time = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['description_mini'],
            $_POST['place'],
            $_POST['date'],
            $_POST['price'],
            $_POST['description'],
            $imageName,
            $_POST['time'],
            $event_id
        ]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE events SET
                name = ?,
                description_mini = ?,
                place = ?,
                date = ?,
                price = ?,
                description = ?,
                time = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['description_mini'],
            $_POST['place'],
            $_POST['date'],
            $_POST['price'],
            $_POST['description'],
            $_POST['time'],
            $event_id
        ]);
    }

    header("Location: admin_events.php");
    exit;
}

/* УДАЛЕНИЕ СОБЫТИЯ */
if (isset($_POST['delete_event'])) {
    $event_id = (int)$_POST['event_id'];

    // Получаем информацию о событии для удаления изображения
    $stmt = $pdo->prepare("SELECT image FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if ($event) {
        // Удаляем запись из БД
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$event_id]);

        // Удаляем файл изображения
        if (!empty($event['image'])) {
            deleteImage($event['image']);
        }
    }

    header("Location: admin_events.php");
    exit;
}

// ПОЛУЧАЕМ ПАРАМЕТРЫ ФИЛЬТРАЦИИ
$search = $_GET['search'] ?? '';
$idSort = $_GET['sort'] ?? '';
$showHidden = $_GET['show_hidden'] ?? ''; // Показывать скрытые

// ФОРМИРУЕМ WHERE УСЛОВИЯ
$where = [];
$params = [];

// Поиск по тексту (название, краткое описание, полное описание, место)
if (!empty($search)) {
    $where[] = "(
        name LIKE :search 
        OR description_mini LIKE :search 
        OR description LIKE :search
        OR place LIKE :search
    )";
    $params['search'] = "%$search%";
}

// Фильтр по скрытым/видимым
if ($showHidden !== 'show') {
    $where[] = "is_active = 1";
}

// SQL ЗАПРОС
$sql = "SELECT * FROM events";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Сортировка
if ($idSort == 1) {
    $sql .= " ORDER BY id ASC";
} elseif ($idSort == 2) {
    $sql .= " ORDER BY id DESC";
} elseif ($idSort == 3) {
    $sql .= " ORDER BY date DESC";
} elseif ($idSort == 4) {
    $sql .= " ORDER BY date ASC";
} else {
    $sql .= " ORDER BY id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

require_once 'inc/admin_head.php';
?>

<div class="for_mar">
    <div class="name_admin">СОБЫТИЯ</div>
    <div class="box_adm adm">
        <form method="GET" class="box_adm adm">
            <div class="search_form_adm">
                <select class="s_redact_zav fil" name="sort">
                    <option value="2" <?= $idSort == 2 ? 'selected' : '' ?>>По убыванию ID</option>
                    <option value="1" <?= $idSort == 1 ? 'selected' : '' ?>>По возрастанию ID</option>
                    <option value="3" <?= $idSort == 3 ? 'selected' : '' ?>>Сначала новые</option>
                    <option value="4" <?= $idSort == 4 ? 'selected' : '' ?>>Сначала старые</option>
                </select>
                <select class="s_redact_zav fil" name="show_hidden">
                    <option value="" <?= $showHidden == '' ? 'selected' : '' ?>>Только активные</option>
                    <option value="show" <?= $showHidden == 'show' ? 'selected' : '' ?>>Показать все (включая скрытые)</option>
                </select>
                <div class="search_form">
                    <input type="text" class="s_redact_zav_master fils" name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Поиск по названию, описанию, месту...">


                    <button class="but_tras" type="submit">Фильтр</button>
                </div>
            </div>
        </form>
    </div>

    <div>
        <div class="add_avto">
            <button class="button_car_adm" type="button" onclick="addEventForm()">
                Добавить событие
            </button>
        </div>

        <div id="new-events-container"></div>

        <?php foreach ($events as $event): ?>
            <details class="box_for_quection col_mob">
                <summary>
                    <div class="avto">
                        <div class="details_avto"><?= htmlspecialchars($event['name']) ?></div>
                        <div>Id #<?= $event['id'] ?> | <?= date('d.m.Y', strtotime($event['date'])) ?></div>
                    </div>
                </summary>

                <form class="choto" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">

                    <div class="dop_info_adm">
                        <div class="for_norm_pol">
                            <div class="for_width">Название:</div>
                            <textarea class="text_adm" name="name" rows="2" required><?= htmlspecialchars($event['name']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Краткое описание:</div>
                            <textarea class="text_adm" name="description_mini" rows="3" required><?= htmlspecialchars($event['description_mini']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Место проведения:</div>
                            <textarea class="text_adm" name="place" rows="2" required><?= htmlspecialchars($event['place']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Полное описание:</div>
                            <textarea class="text_adm" name="description" rows="6" required><?= htmlspecialchars($event['description']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Дата:</div>
                            <input type="date" class="text_adm" name="date" value="<?= $event['date'] ?>" required>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Время:</div>
                            <input type="time" class="text_adm" name="time" value="<?= $event['time'] ?>" required>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Цена (₽):</div>
                            <input type="number" class="text_adm" name="price" value="<?= $event['price'] ?>" required>
                        </div>

                        <div class="for_norm_pol_photo">
                            <div class="for_width">Изображение:</div>

                            <?php if (!empty($event['image'])): ?>
                                <div class="place_car_adm">
                                    <img class="img_car_adm" src="uploads/<?= htmlspecialchars($event['image']) ?>" style="max-width: 200px;">
                                    <div class="button_car_adm_abs">
                                        <strong>Текущее изображение</strong>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div style="margin-top: 10px;">
                                <input type="file" name="image" accept="image/*">
                                <p style="font-size: 12px; color: #666; margin-top: 5px;">Оставьте пустым, чтобы не менять изображение</p>
                            </div>
                        </div>

                        <div class="admin_button">
                            <button class="but_tras" type="submit" name="save_event">
                                Сохранить
                            </button>
                            <button class="but_tras" type="submit" name="delete_event"
                                onclick="return confirm('Удалить событие?')" style="background-color: #dc3545;">
                                Удалить
                            </button>
                            <button class="but_tras" type="submit" name="toggle_event"
                                style="background-color: <?= $event['is_active'] ? '#ffc107' : '#17a2b8' ?>;">
                                <?= $event['is_active'] ? 'Скрыть' : 'Показать' ?>
                            </button>
                        </div>
                    </div>
                </form>
            </details>
        <?php endforeach; ?>
    </div>
</div>

<!-- Шаблон для нового события -->
<div id="event-template" style="display:none;">
    <details class="box_for_quection col_mob event-form" open>
        <summary>
            <div class="avto">
                <div>Новое событие</div>
                <div>Id #новый</div>
            </div>
        </summary>

        <form class="choto" method="POST" enctype="multipart/form-data">
            <div class="dop_info_adm">
                <div class="for_norm_pol">
                    <div class="for_width">Название:</div>
                    <textarea class="text_adm" name="name" rows="2" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Краткое описание:</div>
                    <textarea class="text_adm" name="description_mini" rows="3" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Место проведения:</div>
                    <textarea class="text_adm" name="place" rows="2" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Полное описание:</div>
                    <textarea class="text_adm" name="description" rows="6" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Дата:</div>
                    <input type="date" class="text_adm" name="date" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Время:</div>
                    <input type="time" class="text_adm" name="time" value="12:00" required>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Цена (₽):</div>
                    <input type="number" class="text_adm" name="price" required>
                </div>

                <div class="for_norm_pol_photo">
                    <div class="for_width">Изображение:</div>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <button class="but_tras marg_adm_but" type="submit" name="add_event">
                    Добавить событие
                </button>
            </div>
        </form>
    </details>
</div>

<script>
    function addEventForm() {
        let template = document.getElementById('event-template');
        let container = document.getElementById('new-events-container');
        let newForm = template.cloneNode(true);
        newForm.style.display = "block";
        newForm.removeAttribute("id");
        container.appendChild(newForm);
    }
</script>

</body>

</html>