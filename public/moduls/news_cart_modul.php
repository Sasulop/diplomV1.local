<?php
    require_once __DIR__ . '/../../config/database.php';


function news_cart($pdo, $limit){


    $sql = "SELECT * FROM news ORDER BY name LIMIT $limit";
    $stmt = $pdo->query($sql);
    $newss = $stmt->fetchAll();

    $html = '';
      if (empty($newss)) {
        return '<p class="no-news">Пока нет новостей</p>';
    }

    foreach($newss as $new){
        $desc = htmlspecialchars($new['description_mini']);
        $date = date('d.m.Y', strtotime($new['date'] ?? 'now'));
        if (strlen($desc) > 150) {
            $desc = mb_substr($desc, 0, 150) . '...';
        }
    $html.="
                    <div class='news'>
                        <img src='uploads/{$new['image']}' class='img_news'>
                        <div class='box_car_text'>
                        <div class='zag_news'>{$new['name']}</div>
                        <div class='opis_news'>{$desc}</div>
                        <div class='dop_news'>
                            <div>{$date}</div>
                            <a class='a_non_dec' href='news_local.php?id={$new['id']}'>Подробнее →</a>
                        </div>
                        </div>
                    </div>";

    }
    return $html;

}

?>