<?php
define('BASE_PATH', '/');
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

/* СКРЫТЬ/ПОКАЗАТЬ ТРАССУ */
if (isset($_POST['toggle_highway'])) {
    $highway_id = (int)$_POST['highway_id'];

    // Получаем текущий статус
    $stmt = $pdo->prepare("SELECT is_active FROM highways WHERE id = ?");
    $stmt->execute([$highway_id]);
    $current = $stmt->fetchColumn();

    // Инвертируем статус
    $newStatus = $current ? 0 : 1;

    $pdo->prepare("UPDATE highways SET is_active = ? WHERE id = ?")->execute([$newStatus, $highway_id]);

    header("Location: admin_highways.php");
    exit;
}

if (isset($_POST['delete_highway'])) {
    $highway_id = (int)$_POST['highway_id'];

    // Проверяем, есть ли связанные заявки
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM Application_position 
        WHERE highway_id = ? AND type_object = 'highway'
    ");
    $stmt->execute([$highway_id]);
    $result = $stmt->fetch();

    if ($result['count'] > 0) {
        $_SESSION['error_message'] = "Невозможно удалить трассу. Она используется в {$result['count']} заявке(ах).";
        header("Location: admin_highways.php");
        exit;
    }

    // Получаем информацию о трассе для удаления изображения
    $stmt = $pdo->prepare("SELECT image FROM highways WHERE id = ?");
    $stmt->execute([$highway_id]);
    $highway = $stmt->fetch();

    if ($highway) {
        // Удаляем запись из БД
        $pdo->prepare("DELETE FROM highways WHERE id = ?")->execute([$highway_id]);

        // Удаляем главное изображение
        if (!empty($highway['image'])) {
            deleteImage($highway['image']);
        }
    }

    header("Location: admin_highways.php");
    exit;
}

if (isset($_POST['save_highway'])) {
    $highway_id = (int)$_POST['highway_id'];
    $imageName = null;

    // Обработка загрузки главного изображения
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = uploadImage($_FILES['image']);

        if ($fileName) {
            $imageName = $fileName;

            // Получаем и удаляем старое изображение
            $stmt = $pdo->prepare("SELECT image FROM highways WHERE id = ?");
            $stmt->execute([$highway_id]);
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
            UPDATE highways SET
                name=?,
                Location=?,
                Width=?,
                length=?,
                Coverage=?,
                price=?,
                Description=?,
                turns=?,
                image=?
            WHERE id=?
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['location'],
            $_POST['width'],
            $_POST['length'],
            $_POST['coverage'],
            $_POST['price'],
            $_POST['description'],
            $_POST['turns'],
            $imageName,
            $highway_id
        ]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE highways SET
                name=?,
                Location=?,
                Width=?,
                length=?,
                Coverage=?,
                price=?,
                Description=?,
                turns=?
            WHERE id=?
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['location'],
            $_POST['width'],
            $_POST['length'],
            $_POST['coverage'],
            $_POST['price'],
            $_POST['description'],
            $_POST['turns'],
            $highway_id
        ]);
    }

    header("Location: admin_highways.php");
    exit;
}

if (isset($_POST['add_highway'])) {

    // Обработка загрузки главного изображения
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
        INSERT INTO highways 
        (name, Location, Width, length, Coverage, price, Description, image, turns, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['location'],
        $_POST['width'],
        $_POST['length'],
        $_POST['coverage'],
        $_POST['price'],
        $_POST['description'],
        $imageName,
        $_POST['turns']
    ]);

    header("Location: admin_highways.php");
    exit;
}

// Фильтры и сортировка
$where = [];
$params = [];
$locationFilter = $_GET['location'] ?? '';
$idSort = $_GET['sort'] ?? '';
$showHidden = $_GET['show_hidden'] ?? '';

if (!empty($locationFilter)) {
    $where[] = "Location LIKE :location";
    $params['location'] = "%$locationFilter%";
}

// Фильтр по скрытым/видимым
if ($showHidden !== 'show') {
    $where[] = "is_active = 1";
}

$sql = "SELECT * FROM highways";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

if ($idSort == 1) {
    $sql .= " ORDER BY id ASC";
} else {
    $sql .= " ORDER BY id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$highways = $stmt->fetchAll();

require_once 'inc/admin_head.php';
?>

<div class="for_mar">
    <div class="name_admin">ТРАССЫ</div>
    <div class="box_adm adm">
        <form method="GET" class="box_adm adm">
            <div class="search_form_adm">
                <select class="s_redact_zav fil" name="sort">
                    <option value="2" <?= $idSort == 2 ? 'selected' : '' ?>>По убыванию ID</option>
                    <option value="1" <?= $idSort == 1 ? 'selected' : '' ?>>По возрастанию ID</option>
                </select>
                <select class="s_redact_zav fil" name="show_hidden">
                    <option value="" <?= $showHidden == '' ? 'selected' : '' ?>>Только активные</option>
                    <option value="show" <?= $showHidden == 'show' ? 'selected' : '' ?>>Показать все (включая скрытые)</option>
                </select>
                <div class="search_form">
                    <input type="text" class="s_redact_zav_master fil" name="location"
                        value="<?= htmlspecialchars($locationFilter) ?>"
                        placeholder="Фильтр по местоположению">
                    <button class="but_tras" type="submit">Фильтр</button>
                </div>
            </div>
        </form>
    </div>
    
    <div>
        <div class="add_avto">
            <button class="button_car_adm" type="button" onclick="addHighwayForm()">
                Добавить трассу
            </button>
        </div>

        <div id="new-highways-container"></div>

        <?php foreach ($highways as $highway): ?>
            <details class="box_for_quection col_mob">
                <summary>
                    <div class="avto">
                        <div class="details_avto">
                            <?= htmlspecialchars($highway['name']) ?>
                            <?php if (!$highway['is_active']): ?>
                                <span style="background-color: #6c757d; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px; margin-left: 10px;">
                                    Скрыто
                                </span>
                            <?php endif; ?>
                        </div>
                        <div>Id #<?= $highway['id'] ?></div>
                    </div>
                </summary>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="highway_id" value="<?= $highway['id'] ?>">

                    <div class="dop_info_adm">
                        <div class="for_norm_pol">
                            <div class="for_width">Название трассы:</div>
                            <textarea class="text_adm" name="name" required><?= htmlspecialchars($highway['name']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Местоположение:</div>
                            <textarea class="text_adm" name="location" required><?= htmlspecialchars($highway['Location']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Ширина:</div>
                            <textarea class="text_adm" name="width" required><?= htmlspecialchars($highway['Width']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Длина:</div>
                            <textarea class="text_adm" name="length" required><?= htmlspecialchars($highway['length']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Покрытие:</div>
                            <textarea class="text_adm" name="coverage" required><?= htmlspecialchars($highway['Coverage']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Цена за час (₽):</div>
                            <input type="number" class="text_adm" name="price" value="<?= htmlspecialchars($highway['price']) ?>" required>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Количество поворотов:</div>
                            <input type="number" class="text_adm" name="turns" value="<?= htmlspecialchars($highway['turns']) ?>" required>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Описание:</div>
                            <textarea class="text_adm" name="description" rows="4" required><?= htmlspecialchars($highway['Description']) ?></textarea>
                        </div>

                        <div class="for_norm_pol_photo">
                            <div class="for_width">Главное изображение:</div>

                            <?php if (!empty($highway['image'])): ?>
                                <div class="place_car_adm">
                                    <img class="img_car_adm" src="uploads/<?= htmlspecialchars($highway['image']) ?>" style="max-width: 200px;">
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
                            <button class="but_tras" type="submit" name="save_highway">
                                Сохранить
                            </button>
                            <button class="but_tras" type="submit" name="delete_highway"
                                onclick="return confirm('Удалить трассу?')" style="background-color: #dc3545;">
                                Удалить
                            </button>
                            <button class="but_tras" type="submit" name="toggle_highway"
                                style="background-color: <?= $highway['is_active'] ? '#ffc107' : '#17a2b8' ?>;">
                                <?= $highway['is_active'] ? 'Скрыть' : 'Показать' ?>
                            </button>
                        </div>
                    </div>
                </form>
            </details>
        <?php endforeach; ?>
    </div>
</div>

<!-- Шаблон для новой трассы -->
<div id="highway-template" style="display:none;">
    <details class="box_for_quection col_mob highway-form" open>
        <summary>
            <div class="avto">
                <div>Новая трасса</div>
                <div>Id #новый</div>
            </div>
        </summary>

        <form method="POST" enctype="multipart/form-data">
            <div class="dop_info_adm">
                <div class="for_norm_pol">
                    <div class="for_width">Название трассы:</div>
                    <textarea class="text_adm" name="name" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Местоположение:</div>
                    <textarea class="text_adm" name="location" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Ширина:</div>
                    <textarea class="text_adm" name="width" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Длина:</div>
                    <textarea class="text_adm" name="length" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Покрытие:</div>
                    <textarea class="text_adm" name="coverage" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Цена за час (₽):</div>
                    <input type="number" class="text_adm" name="price" required>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Количество поворотов:</div>
                    <input type="number" class="text_adm" name="turns" required>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Описание:</div>
                    <textarea class="text_adm" name="description" rows="4" required></textarea>
                </div>

                <div class="for_norm_pol_photo">
                    <div class="for_width">Главное изображение:</div>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <button class="but_tras marg_adm_but" type="submit" name="add_highway">
                    Добавить трассу
                </button>
            </div>
        </form>
    </details>
</div>

<script>
    function addHighwayForm() {
        let template = document.getElementById('highway-template');
        let container = document.getElementById('new-highways-container');
        let newForm = template.cloneNode(true);
        newForm.style.display = "block";
        newForm.removeAttribute("id");
        container.appendChild(newForm);
    }
</script>

</body>
</html>