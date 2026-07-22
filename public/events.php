 <?php
        $pageTitle = 'События';
        require_once 'inc/head.php';
        require_once '../config/database.php';
        $id = $_GET['id']??0;
        $id = (int)$id;
        if ($id<=0){
            header('Location:index.php');
            exit;
        }
        $sql = "SELECT * FROM events WHERE id =?";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([$id]);
        $events = $stmt->fetch();

        ?>
    <div class="str1">
        <div class="main_event_one">
            <div class="text_main_event">События</div>
            <div class="event_full" style="background-image: url('uploads/<?php echo $events['image']?>');">
                
                <div class="event_full_block">
                    <div><?php echo $events['name']?></div>
                    <div class="rab_text_event">
                        <div>
                            <div> <img src="img/mdi_calendar.png"></div>
                            <div><?php echo $events['date']?></div>
                        </div>
                        <div>
                            <div><img src="img/mingcute_time-line.png"></div>
                            <div>с <?php echo $events['time']?></div>
                        </div>
                        <div>
                            <div><img src="img/mdi_map-marker-outline.png"></div>
                            <div><?php echo $events['place']?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="rab_text_event mobile_event">
                        <div>
                            <div> <img src="img/mdi_calendar.png"></div>
                            <div><?php echo $events['date']?></div>
                        </div>
                        <div>
                            <div><img src="img/mingcute_time-line.png"></div>
                            <div>с <?php echo $events['time']?></div>
                        </div>
                        <div>
                            <div><img src="img/mdi_map-marker-outline.png"></div>
                            <div><?php echo $events['place']?></div>
                        </div>
                    </div>
            <div class="text_pod_event"><?php echo $events['description_mini']?></div>
        </div>
        <div class="sell_event">
            <div class="value_event">
                <div class="value_text">Цена</div>
                <div class="gap_event">
                    <div class="option_event">Цена от  -  <?php echo $events['price']?> р.</div>

                </div>
                <div class="dopinfo_event">*Купить билеты можно на стойке регистрации</div>
            </div>
            <div class="value_event_two">
                <div  class="dop_text_event">Активности на мероприятии</div>
                <div class="opis_event">
                        Пункт проката дрифт-автомобилей
                        Шлема в аренду
                        Шиномонтаж
                        Мастерская или техническая зона для подготовке автомобиля..
                </div>
            </div>
        </div>
        <div class="opis_global_event">
            <?php echo $events['description']?>
        </div>
        <div class="text_merop_global">Другие мероприятия</div>
    <div class="merop_event">
        <?php
        // Получаем другие события, исключая текущее, и ограничиваем 3 записями
        $sql = "SELECT * FROM events WHERE is_active=1 AND id != ? ORDER BY date DESC LIMIT 3";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $other_events = $stmt->fetchAll();
        
        foreach ($other_events as $other_event):
        ?> 
        <a href="events.php?id=<?php echo $other_event['id']; ?>" class="block_dr_event" style="text-decoration: none; display: block;">
            <div class="image_event" style="background-image: url('uploads/<?php echo $other_event['image']?>');">
                <div class="price_event">От <?php echo $other_event['price']?> р.</div>
                <div class="data_event"><?php echo $other_event['date']?></div>
            </div>
            <div class="main_event"><?php echo $other_event['name']?></div>
            <div class="dop_event"><?php echo $other_event['place']?></div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<?php
require_once 'inc/footer.php';
?>