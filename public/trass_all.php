 <?php
        $pageTitle = 'Трассы все';
        require_once 'inc/head.php';
        require_once '../config/database.php';
        $sql= "SELECT * FROM highways WHERE is_active=1 ORDER BY name";

        // Отправляем запрос в БД с помощью нашего объекта $pdo
        // query() используем, потому что в запросе нет пользовательских данных
        $result = $pdo->query($sql);

        // Получаем все строки из результата запроса
        // fetchAll() превращает результат в удобный массив
        $highways = $result->fetchAll();
        
        ?>
         <div class="okak">
        <div class="name_global_tras">Трассы</div>
</div>
        <?php
                if(count($highways)>0)
                foreach ($highways as $highway):
                ?>
                
    <div class="okak">
        
        
        <div class="box_trass">
            
            <div class="mini_box_trass">
                
                <img class="redact_photo_trace"  src="uploads/<?php echo $highway['image']?>">
                <div class="for_endblock">
                    <div class="for_text_trass">
                        <div class="main_for_tras"><?php echo $highway['name']?></div>
                        <div>Место расположения: <?php echo $highway['Location']?></div>
                        <div>Ширина трассы: <?php echo $highway['Width']?></div>
                        <div>Длина: <?php echo $highway['length']?></div>
                        <div>Тип покрытия: <?php echo $highway['Coverage']?></div>
                        <div>Повороты: <?php echo $highway['turns']?></div>
                    </div>
                    <div class="for_bottom_trass">
                        <div class="price_trass_global">От <?php echo $highway['price']?></div>
                        <div class="mobile_button"><button class="but_tras"><a href="trass.php?id=<?php echo $highway['id']; ?>">Подробнее</a></button></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
      endforeach;
    require_once 'inc/footer.php';
    
    ?>