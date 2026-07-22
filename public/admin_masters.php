<?php
session_start();
require_once '../config/database.php';

// Функция для загрузки файла
function uploadImage($file) {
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
function deleteImage($filename) {
    if (empty($filename)) return;
    
    $filePath = __DIR__ . "/uploads/" . $filename;
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

/* ДОБАВЛЕНИЕ МАСТЕРА */
if (isset($_POST['add_master'])) {
    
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
        INSERT INTO masters 
        (name, achievements, experience, learning_style, famile, patronymic, image)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['achievements'],
        $_POST['experience'],
        $_POST['learning_style'],
        $_POST['famile'],
        $_POST['patronymic'],
        $imageName
    ]);
    
    header("Location: admin_masters.php");
    exit;
}

/* ОБНОВЛЕНИЕ МАСТЕРА */
if (isset($_POST['save_master'])) {
    $master_id = (int)$_POST['master_id'];
    $imageName = null;

    // Обработка загрузки нового изображения
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = uploadImage($_FILES['image']);
        
        if ($fileName) {
            $imageName = $fileName;
            
            // Получаем и удаляем старое изображение
            $stmt = $pdo->prepare("SELECT image FROM masters WHERE id = ?");
            $stmt->execute([$master_id]);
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
            UPDATE masters SET
                name = ?,
                achievements = ?,
                experience = ?,
                learning_style = ?,
                famile = ?,
                patronymic = ?,
                image = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['achievements'],
            $_POST['experience'],
            $_POST['learning_style'],
            $_POST['famile'],
            $_POST['patronymic'],
            $imageName,
            $master_id
        ]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE masters SET
                name = ?,
                achievements = ?,
                experience = ?,
                learning_style = ?,
                famile = ?,
                patronymic = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['achievements'],
            $_POST['experience'],
            $_POST['learning_style'],
            $_POST['famile'],
            $_POST['patronymic'],
            $master_id
        ]);
    }
    
    header("Location: admin_masters.php");
    exit;
}

/* УДАЛЕНИЕ МАСТЕРА */
if (isset($_POST['delete_master'])) {
    $master_id = (int)$_POST['master_id'];
    
    // Получаем информацию о мастере для удаления изображения
    $stmt = $pdo->prepare("SELECT image FROM masters WHERE id = ?");
    $stmt->execute([$master_id]);
    $master = $stmt->fetch();

    if ($master) {
        // Удаляем запись из БД
        $stmt = $pdo->prepare("DELETE FROM masters WHERE id = ?");
        $stmt->execute([$master_id]);
        
        // Удаляем файл изображения
        if (!empty($master['image'])) {
            deleteImage($master['image']);
        }
    }

    header("Location: admin_masters.php");
    exit;
}

// ПОЛУЧАЕМ ПАРАМЕТРЫ ФИЛЬТРАЦИИ
$search = $_GET['search'] ?? '';
$idSort = $_GET['sort'] ?? '';

// ФОРМИРУЕМ WHERE УСЛОВИЯ
$where = [];
$params = [];

// Поиск по тексту (имя, фамилия, отчество, достижения, опыт, стиль обучения)
if (!empty($search)) {
    $where[] = "(
        name LIKE :search 
        OR famile LIKE :search 
        OR patronymic LIKE :search
        OR achievements LIKE :search
        OR experience LIKE :search
        OR learning_style LIKE :search
    )";
    $params['search'] = "%$search%";
}

// SQL ЗАПРОС
$sql = "SELECT * FROM masters";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Сортировка
if ($idSort == 1) {
    $sql .= " ORDER BY id ASC";
} else {
    $sql .= " ORDER BY id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$masters = $stmt->fetchAll();

require_once 'inc/admin_head.php';
?>

<div class="for_mar">
    <div class="name_admin">МАСТЕРА</div>
    <div class="box_adm adm">
        <form method="GET" class="box_adm adm">
        <div class="search_form_adm">
             
             <select class="s_redact_zav fil" name="sort">
                <option value="2" <?= $idSort == 2 ? 'selected' : '' ?>>По убыванию ID</option>
                <option value="1" <?= $idSort == 1 ? 'selected' : '' ?>>По возрастанию ID</option>
            </select>
                <div class="search_form" >
            <input type="text" class="s_redact_zav_master fils" name="search" 
                   value="<?= htmlspecialchars($search) ?>" 
                   placeholder="Поиск по имени, фамилии, достижениям...">
            
            
            <button class="but_tras" type="submit">Фильтр</button>
                </div>
        </div>
        </form>
    </div>
    
    <div>
        <div class="add_avto">
            <button class="button_car_adm" type="button" onclick="addMasterForm()">
                Добавить мастера
            </button>
        </div>
        
        <div id="new-masters-container"></div>
        
        <?php foreach ($masters as $master): ?>
            <details class="box_for_quection col_mob">
                <summary>
                    <div class="avto">
                        <div class="details_avto"><?= htmlspecialchars(trim($master['name'] . ' ' . $master['famile'] . ' ' . $master['patronymic'])) ?></div>
                        <div>Id #<?= $master['id'] ?></div>
                    </div>
                </summary>

                <form class="choto" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="master_id" value="<?= $master['id'] ?>">

                    <div class="dop_info_adm">
                        <div class="for_norm_pol">
                            <div class="for_width">Имя:</div>
                            <textarea class="text_adm" name="name" rows="1" required><?= htmlspecialchars($master['name']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Фамилия:</div>
                            <textarea class="text_adm" name="famile" rows="1" required><?= htmlspecialchars($master['famile']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Отчество:</div>
                            <textarea class="text_adm" name="patronymic" rows="1" required><?= htmlspecialchars($master['patronymic']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Достижения:</div>
                            <textarea class="text_adm" name="achievements" rows="2" required><?= htmlspecialchars($master['achievements']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Опыт:</div>
                            <textarea class="text_adm" name="experience" rows="3" required><?= htmlspecialchars($master['experience']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Стиль обучения:</div>
                            <textarea class="text_adm" name="learning_style" rows="3" required><?= htmlspecialchars($master['learning_style']) ?></textarea>
                        </div>

                        <div class="for_norm_pol_photo">
                            <div class="for_width">Фото:</div>
                            
                            <?php if (!empty($master['image'])): ?>
                                <div class="place_car_adm">
                                    <img class="img_car_adm" src="uploads/<?= htmlspecialchars($master['image']) ?>" style="max-width: 150px;">
                                    <div class="button_car_adm_abs">
                                        <strong>Текущее фото</strong>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div style="margin-top: 10px;">
                                <input type="file" name="image" accept="image/*">
                                <p style="font-size: 12px; color: #666; margin-top: 5px;">Оставьте пустым, чтобы не менять фото</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <button class="but_tras" type="submit" name="save_master">
                                Сохранить
                            </button>
                            <button class="but_tras" type="submit" name="delete_master"
                                    onclick="return confirm('Удалить мастера?')" style="background-color: #dc3545;">
                                Удалить
                            </button>
                        </div>
                    </div>
                </form>
            </details>
        <?php endforeach; ?>
    </div>
</div>

<!-- Шаблон для нового мастера -->
<div id="master-template" style="display:none;">
    <details class="box_for_quection col_mob master-form" open>
        <summary>
            <div class="avto">
                <div>Новый мастер</div>
                <div>Id #новый</div>
            </div>
        </summary>

        <form class="choto" method="POST" enctype="multipart/form-data">
            <div class="dop_info_adm">
                <div class="for_norm_pol">
                    <div class="for_width">Имя:</div>
                    <textarea class="text_adm" name="name" rows="1" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Фамилия:</div>
                    <textarea class="text_adm" name="famile" rows="1" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Отчество:</div>
                    <textarea class="text_adm" name="patronymic" rows="1" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Достижения:</div>
                    <textarea class="text_adm" name="achievements" rows="2" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Опыт:</div>
                    <textarea class="text_adm" name="experience" rows="3" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Стиль обучения:</div>
                    <textarea class="text_adm" name="learning_style" rows="3" required></textarea>
                </div>

                <div class="for_norm_pol_photo">
                    <div class="for_width">Фото:</div>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <button class="but_tras marg_adm_but" type="submit" name="add_master">
                    Добавить мастера
                </button>
            </div>
        </form>
    </details>
</div>

<script>
function addMasterForm() {
    let template = document.getElementById('master-template');
    let container = document.getElementById('new-masters-container');
    let newForm = template.cloneNode(true);
    newForm.style.display = "block";
    newForm.removeAttribute("id");
    container.appendChild(newForm);
}
</script>

</body>
</html>