<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
    header("Location: ../index.php");
    exit;
}
/* ОБНОВЛЕНИЕ СТАТУСА */
if (isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("
        UPDATE Application 
        SET status_id = :status 
        WHERE id = :id
    ");
    $stmt->execute([
        'status' => $_POST['status_id'],
        'id' => $_POST['order_id']
    ]);
    header("Location: admin_table.php");
    exit;
}

/* УДАЛЕНИЕ (каскад уже работает) */
if (isset($_POST['delete_order'])) {
    $stmt = $pdo->prepare("
        DELETE FROM Application 
        WHERE id = :id
    ");
    $stmt->execute([
        'id' => $_POST['order_id']
    ]);
    header("Location: admin_table.php");
    exit;
}

// Получаем список брендов для фильтра
$brands = $pdo->query("
    SELECT id, model_name 
    FROM model 
    ORDER BY model_name
")->fetchAll();

$brandFilter = $_GET['brand'] ?? '';
$idSort = $_GET['id_filt'] ?? '';
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$where = [];
$params = [];

// Поиск по тексту
if (!empty($search)) {
    $where[] = "(
        CONCAT_WS(' ', u.surname, u.name, u.patronymic) LIKE :search
        OR u.email LIKE :search
        OR CONCAT(st.name, ' ', m.model_name) LIKE :search
        OR h.name LIKE :search
        OR a.id LIKE :search
        OR a.Phone LIKE :search
    )";
    $params['search'] = "%$search%";
}

// Фильтр по статусу
if (!empty($status)) {
    $where[] = "ast.` Name_status` = :status";
    $params['status'] = $status;
}


$sql = "SELECT 
    a.id AS order_id,
    CONCAT_WS(' ', u.surname, u.name, u.patronymic) AS full_name,
    u.email,
    u.Driving_license AS driver_license,
    u.Phone_number AS user_phone,
    a.Start_date AS start_date,
    a.time AS start_time,
    a.total_amount,
    a.Phone AS order_phone,

    -- Трассы 
    GROUP_CONCAT(DISTINCT 
        CASE WHEN ap.type_object = 'highway' AND ap.highway_id IS NOT NULL
        THEN h.name 
        END SEPARATOR ', ') AS highways,

    -- Количество часов для трасс
    SUM(
        CASE 
            WHEN ap.type_object = 'highway' 
            THEN ap.quantity 
            ELSE 0 
        END
    ) AS highway_quantity,

  
    GROUP_CONCAT(DISTINCT
        CASE 
            WHEN ap.type_object = 'car' AND ap.car_id IS NOT NULL
            THEN CONCAT(m.model_name, ' ', st.name, ' (', ap.quantity, ' ч)')
        END
        SEPARATOR ', '
    ) AS cars,

    -- Бренды для фильтрации
    GROUP_CONCAT(DISTINCT m.id) AS brand_ids,
    GROUP_CONCAT(DISTINCT m.model_name) AS brand_names,

    ast.` Name_status` AS status

FROM Application a
JOIN User u ON a.user_id = u.id
JOIN Application_status ast ON a.status_id = ast.id
LEFT JOIN Application_position ap ON a.id = ap.application_id
LEFT JOIN highways h ON ap.highway_id = h.id AND ap.type_object = 'highway'
LEFT JOIN car c ON ap.car_id = c.id AND ap.type_object = 'car'
LEFT JOIN stamp_car st ON c.model = st.id  
LEFT JOIN model m ON st.Model = m.id      
";

// Добавляем условия WHERE
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Группировка по заказу
$sql .= " GROUP BY a.id";

// Фильтр по бренду (HAVING)
if (!empty($brandFilter)) {
    $sql .= " HAVING FIND_IN_SET(:brand, brand_ids)";
    $params['brand'] = $brandFilter;
}

// Сортировка
if ($idSort == 1) {
    $sql .= " ORDER BY a.id ASC";
} else {
    $sql .= " ORDER BY a.id DESC"; // по умолчанию
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'inc/admin_head.php';
?>

<div class="for_mar">
    <div class="name_admin">ЗАКАЗЫ</div>
    
    <form class="form_adm" method="GET" action="">
        <div class="search_form">
            <!-- ФИЛЬТР ПО БРЕНДАМ (исправлено) -->
            <select name="brand" class="s_redact_zav fil">
                <option value="">Все бренды</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b['id'] ?>" 
                        <?= ($brandFilter == $b['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['model_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        
            <select class="s_redact_zav fil" name="id_filt">
                <option value="2" <?= ($idSort == 2) ? 'selected' : '' ?>>По убыванию ID</option>
                <option value="1" <?= ($idSort == 1) ? 'selected' : '' ?>>По возрастанию ID</option>
            </select>
            
            <select class="s_redact_zav fil" name="status">
                <option value="">Все статусы</option>
                <option value="В обработке" <?= ($status == 'В обработке') ? 'selected' : '' ?>>В обработке</option>
                <option value="Выполнено" <?= ($status == 'Выполнено') ? 'selected' : '' ?>>Выполнен</option>
                <option value="Отменён" <?= ($status == 'Отменён') ? 'selected' : '' ?>>Отменён</option>
            </select>
        </div>
        
        <div class="search_form">
            <input class="input_garage" type="text" name="search" 
                   placeholder="Поиск по ФИО, email, авто, трассе, ID" 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button class="but_tras" type="submit">Фильтр</button>
        </div>
    </form>
    
    <!-- Десктопная таблица -->
    <table class="tab_adm">
        <tr class="global_name_table">
            <th>Номер заказа</th>
            <th>ФИО</th>
            <th>Почта</th>
            <th>Трасса</th>
            <th>Автомобиль</th>
            <th>Дата</th>
            <th>Время начала</th>
            <th>Часов</th>
            <th>Телефон</th>
            <th>Стоимость</th>
            <th>Статус</th>
            <th></th>
        </tr>
        <?php foreach ($orders as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['order_id']) ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['highways'] ?: '-') ?></td>
            <td><?= htmlspecialchars($row['cars'] ?: '-') ?></td>
            <td><?= htmlspecialchars($row['start_date']) ?></td>
            <td><?= htmlspecialchars($row['start_time']) ?></td>
            <td><?= $row['highway_quantity'] ?: '-' ?></td>
            <td><?= htmlspecialchars($row['order_phone'] ?: '-') ?></td>
            <td><?= number_format($row['total_amount'], 2, '.', ' ') ?> ₽</td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                <a href="?edit=<?= $row['order_id'] ?>&<?= http_build_query($_GET) ?>">
                    <img src="img/tabler_edit.png" alt="Редактировать">
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <!-- Мобильная версия -->
    <div class="mob_n">
        <div>
            <?php foreach ($orders as $row): ?>
            <details class="box_for_quection col_mob">
                <summary>
                    <div class="width_table">Номер заказа</div>
                    <div class="width_table_snac"><?= htmlspecialchars($row['order_id']) ?></div>
                </summary>
                <div>
                    <div class="gap_mobiles">
                        <div class="width_table">ФИО</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['full_name']) ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Почта</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['email']) ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Трасса</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['highways'] ?: '-') ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Автомобиль</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['cars'] ?: '-') ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Дата начала</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['start_date']) ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Время начала</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['start_time']) ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Часов</div>
                        <div class="width_table_snac"><?= $row['highway_quantity'] ?: '-' ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Телефон</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['order_phone'] ?: '-') ?></div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Стоимость</div>
                        <div class="width_table_snac"><?= number_format($row['total_amount'], 2, '.', ' ') ?> ₽</div>
                    </div>
                    <div class="gap_mobiles">
                        <div class="width_table">Статус</div>
                        <div class="width_table_snac"><?= htmlspecialchars($row['status']) ?></div>
                    </div>
                    <div class="gap_mobile">
                        <div>
                            <a href="?edit=<?= $row['order_id'] ?>&<?= http_build_query($_GET) ?>">
                                <img src="img/tabler_edit.png" alt="Редактировать">
                            </a>
                        </div>
                    </div>
                </div>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Модальное окно редактирования -->
<?php if (isset($_GET['edit'])): ?>
<div class="modal">
    <div class="modal-content">
        <p class="modal_text_main">Редактирование заявки #<?= (int)$_GET['edit'] ?></p>

        <form class="form_modal" method="POST">
            <input type="hidden" name="order_id" value="<?= (int)$_GET['edit'] ?>">
            <label>Статус:</label>
            <select class="s_redact_zav modal_select" name="status_id">
                <option value="1">В обработке</option>
                <option value="2">Выполнен</option>
                <option value="3">Отменён</option>
            </select>
            
            <div style="display: flex; gap: 10px; margin-top: 15px;">
                <button class="but_modal" type="submit" name="update_status">Сохранить</button>
                <button class="but_modal" type="submit" name="delete_order"
                        onclick="return confirm('Удалить заявку?');">
                    Удалить
                </button>
            </div>
        </form>

        <a class="modal_link" href="?<?= http_build_query(array_diff_key($_GET, ['edit' => ''])) ?>">Закрыть</a>
    </div>
</div>
<?php endif; ?>

</body>
</html>