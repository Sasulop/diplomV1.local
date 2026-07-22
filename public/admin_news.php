<?php
require_once '../config/database.php';

// ПОЛУЧАЕМ ПАРАМЕТРЫ ФИЛЬТРАЦИИ
$search = $_GET['search'] ?? '';
$idSort = $_GET['sort'] ?? '';

// ФОРМИРУЕМ WHERE УСЛОВИЯ
$where = [];
$params = [];

// Поиск по тексту (заголовок, краткое описание, полное описание)
if (!empty($search)) {
    $where[] = "(
        name LIKE :search 
        OR description_mini LIKE :search 
        OR description LIKE :search
    )";
    $params['search'] = "%$search%";
}

// SQL ЗАПРОС
$sql = "SELECT * FROM News";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Сортировка
if ($idSort == 1) {
    $sql .= " ORDER BY id ASC";
} else {
    $sql .= " ORDER BY id DESC"; // по умолчанию
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$news = $stmt->fetchAll();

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

if (isset($_POST['delete_news'])) {
    $news_id = (int)$_POST['news_id'];
    
    $stmt = $pdo->prepare("SELECT image FROM News WHERE id = ?");
    $stmt->execute([$news_id]);
    $news_item = $stmt->fetch();

    if ($news_item) {
        $pdo->prepare("DELETE FROM News WHERE id = ?")->execute([$news_id]);
        
        // Удаляем фото из папки uploads
        deleteImage($news_item['image']);
    }

    header("Location: admin_news.php");
    exit;
}

// Исправленный save_news - с обработкой фото
if (isset($_POST['save_news'])) {
    $news_id = (int)$_POST['news_id'];
    
    // Проверяем, загружено ли новое фото
    $hasNewImage = isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK;
    
    if ($hasNewImage) {
        // Получаем старое фото для удаления
        $stmt = $pdo->prepare("SELECT image FROM News WHERE id = ?");
        $stmt->execute([$news_id]);
        $oldNews = $stmt->fetch();
        
        // Загружаем новое фото
        $fileName = uploadImage($_FILES['image']);
        
        if ($fileName) {
            // Удаляем старое фото, если оно существует
            if ($oldNews && !empty($oldNews['image'])) {
                deleteImage($oldNews['image']);
            }
            
            // Обновляем с новым фото
            $pdo->prepare("
                UPDATE News SET
                    name = ?,
                    description_mini = ?,
                    image = ?,
                    description = ?,
                    date = ?,
                    time = ?
                WHERE id = ?
            ")->execute([
                $_POST['name'],
                $_POST['description_mini'],
                $fileName,
                $_POST['description'],
                $_POST['date'],
                $_POST['time'],
                $news_id
            ]);
        } else {
            die("Ошибка: разрешены только JPG, PNG, WEBP, GIF");
        }
    } else {
        // Обновляем без изменения фото
        $pdo->prepare("
            UPDATE News SET
                name = ?,
                description_mini = ?,
                description = ?,
                date = ?,
                time = ?
            WHERE id = ?
        ")->execute([
            $_POST['name'],
            $_POST['description_mini'],
            $_POST['description'],
            $_POST['date'],
            $_POST['time'],
            $news_id
        ]);
    }
    
    header("Location: admin_news.php");
    exit;
}

if (isset($_POST['add_news'])) {
    $imageName = '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = uploadImage($_FILES['image']);
        
        if ($fileName) {
            $imageName = $fileName;
        } else {
            die("Ошибка: разрешены только JPG, PNG, WEBP, GIF");
        }
    }

    $pdo->prepare("
        INSERT INTO News 
        (name, description_mini, image, description, date, time)
        VALUES (?, ?, ?, ?, ?, ?)
    ")->execute([
        $_POST['name'],
        $_POST['description_mini'],
        $imageName,
        $_POST['description'],
        $_POST['date'],
        $_POST['time']
    ]);
    
    header("Location: admin_news.php");
    exit;
}

require_once 'inc/admin_head.php';
?>

<div class="for_mar">
    <div class="name_admin">НОВОСТИ</div>
    <div class="box_adm adm">
        <form method="GET" class="box_adm adm">
            <div class="search_form_adm">
            
            <select class="s_redact_zav fil" name="sort">
                <option value="2" <?= $idSort == 2 ? 'selected' : '' ?>>По убыванию ID</option>
                <option value="1" <?= $idSort == 1 ? 'selected' : '' ?>>По возрастанию ID</option>
            </select>
            <div class="search_form" >
            <input type="text" class="s_redact_zav_master fil" name="search" 
                   value="<?= htmlspecialchars($search) ?>" 
                   placeholder="Поиск по заголовку, описанию...">
            <button class="but_tras" type="submit">Фильтр</button>
            </div>
         </div>
        </form>
    </div>
    
    <div>
        <div class="add_avto">
            <button class="button_car_adm" type="button" onclick="addNewsForm()">
                Добавить новость
            </button>
        </div>
        
        <div id="new-news-container"></div>
        
        <?php foreach ($news as $item): ?>
            <details class="box_for_quection col_mob">
                <summary>
                    <div class="avto">
                        <div class="details_avto"><?= htmlspecialchars($item['name']) ?></div>
                        <div>Id #<?= $item['id'] ?> | <?= date('d.m.Y', strtotime($item['date'])) ?></div>
                    </div>
                </summary>

                <form class="choto" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="news_id" value="<?= $item['id'] ?>">

                    <div class="dop_info_adm">
                        <div class="for_norm_pol">
                            <div class="for_width">Заголовок:</div>
                            <textarea class="text_adm" name="name" required><?= htmlspecialchars($item['name']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Краткое описание:</div>
                            <textarea class="text_adm" name="description_mini" rows="3" required><?= htmlspecialchars($item['description_mini']) ?></textarea>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Полное описание:</div>
                            <textarea class="text_adm" name="description" rows="6" required><?= htmlspecialchars($item['description']) ?></textarea>
                        </div>
                        
                        <div class="for_norm_pol">
                            <div class="for_width">Дата:</div>
                            <input type="date" class="text_adm" name="date" value="<?= $item['date'] ?>" required>
                        </div>

                        <div class="for_norm_pol">
                            <div class="for_width">Время:</div>
                            <input type="time" class="text_adm" name="time" value="<?= $item['time'] ?>" required>
                        </div>

                        <div class="for_norm_pol_photo">
                            <div class="for_width">Изображение:</div>
                            
                            <?php if (!empty($item['image'])): ?>
                                <div class="place_car_adm">
                                    <img class="img_car_adm" src="uploads/<?= htmlspecialchars($item['image']) ?>" style="max-width: 200px;">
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

                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <button class="but_tras" type="submit" name="save_news">
                                Сохранить
                            </button>
                            <button class="but_tras" type="submit" name="delete_news"
                                    onclick="return confirm('Удалить новость?')" style="background-color: #dc3545;">
                                Удалить
                            </button>
                        </div>
                    </div>
                </form>
            </details>
        <?php endforeach; ?>
    </div>
</div>

<!-- Шаблон для новой новости -->
<div id="news-template" style="display:none;">
    <details class="box_for_quection col_mob news-form" open>
        <summary>
            <div class="avto">
                <div>Новая новость</div>
                <div>Id #новый</div>
            </div>
        </summary>

        <form class="choto" method="POST" enctype="multipart/form-data">
            <div class="dop_info_adm">
                <div class="for_norm_pol">
                    <div class="for_width">Заголовок:</div>
                    <textarea class="text_adm" name="name" required></textarea>
                </div>

                <div class="for_norm_pol">
                    <div class="for_width">Краткое описание:</div>
                    <textarea class="text_adm" name="description_mini" rows="3" required></textarea>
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

                <div class="for_norm_pol_photo">
                    <div class="for_width">Изображение:</div>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <button class="but_tras marg_adm_but" type="submit" name="add_news">
                    Добавить новость
                </button>
            </div>
        </form>
    </details>
</div>

<script>
function addNewsForm() {
    let template = document.getElementById('news-template');
    let container = document.getElementById('new-news-container');
    let newForm = template.cloneNode(true);
    newForm.style.display = "block";
    newForm.removeAttribute("id");
    container.appendChild(newForm);
}
</script>

</body>
</html>