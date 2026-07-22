<?php
require_once __DIR__ . '/../../config/database.php';

function renderAllCars($pdo, $limit = null, $filters = []) {
    $where = [];
    $params = [];
    

    if (!empty($filters['model'])) {
        $where[] = "model.model_name = :model";
        $params[':model'] = $filters['model'];
    }
    
    // Поиск по тексту
    if (!empty($filters['search'])) {
        $where[] = "(model.model_name LIKE :search 
                     OR stamp_car.name LIKE :search 
                     OR car.Description LIKE :search
                     OR car.Number LIKE :search)";
        $params[':search'] = '%' . $filters['search'] . '%';
    }
    

    if (!empty($filters['price'])) {
        if ($filters['price'] == 1) {
            $where[] = "car.price < 3000";
        } elseif ($filters['price'] == 2) {
            $where[] = "car.price BETWEEN 3000 AND 5000";
        } elseif ($filters['price'] == 3) {
            $where[] = "car.price > 5000";
        }
    }

    $sql = "SELECT 
                car.*,
                stamp_car.name AS stamp_name,
                model.model_name
            FROM car
            LEFT JOIN stamp_car ON car.model = stamp_car.id
            LEFT JOIN model ON stamp_car.Model = model.id
            WHERE car.is_active = 1";  

    if (!empty($where)) {
        $sql .= " AND " . implode(" AND ", $where);
    }
    
    $sql .= " ORDER BY car.price";
    

    if ($limit !== null && $limit > 0) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cars)) {
        return '<p style="text-align: center; padding: 50px; color: #666;">Пока нет доступных автомобилей</p>';
    }
    
    $output = '';
    foreach ($cars as $car) {

        $stmt = $pdo->prepare("SELECT photo_url FROM car_photos WHERE car_id = ? AND is_main = 1 LIMIT 1");
        $stmt->execute([$car['id']]);
        $mainPhoto = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $fullCarName = trim(($car['model_name'] ?? '') . ' ' . ($car['stamp_name'] ?? ''));
        

        if (!$mainPhoto) {
            $stmt = $pdo->prepare("SELECT photo_url FROM car_photos WHERE car_id = ? LIMIT 1");
            $stmt->execute([$car['id']]);
            $mainPhoto = $stmt->fetch(PDO::FETCH_ASSOC);
        }


        $photoUrl = !empty($mainPhoto['photo_url']) ? $mainPhoto['photo_url'] : 'img/zag.png';
        $price = number_format($car['price'], 0, '.', ' ');
        $desc = mb_substr($car['Description'] ?? '', 0, 100) . '...';

        $output .= "
        <div class='cart_car'>
            <div>
                <img class='mobile_img' src='{$photoUrl}' alt='{$fullCarName}'>
            </div>
            <div class='box_car_text'>
                <div>
                    <div class='name_car'>{$fullCarName}</div>
                    <div class='opis_car'>{$desc}</div>
                </div>
                <div>
                    <div class='sell_car'>{$price} ₽/час</div>
                    <div class='button_car'>
                        <a href='car.php?id={$car['id']}'><button class='pod'>Подробнее</button></a>
                        <a href='zayv.php?add_car={$car['id']}' class='ofor'>Оформить</a>
                    </div>
                </div>
            </div>
        </div>";
    }
    
    return $output;
}
?>