   <?php
        $pageTitle = 'Трасса какая-то';
        require_once 'inc/head.php';
        require_once '../config/database.php';
        $id = $_GET['id']??0;
        $id = (int)$id;
        if ($id<=0){
            header('Location:trass_all.php');
            exit;
        }
        $sql = "SELECT * FROM highways WHERE id =?";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([$id]);
        $highway = $stmt->fetch();
        ?>
    <div class="okak">
        <div class="box_trass">
            <div class="mini_box_trass">
                <div class="width_trass"><img class="mobile_img" src="uploads/<?php echo $highway['image']?>"></div>
                <div class="for_endblock">
                    <div class="for_text_trass">
                        <div class="main_for_tras"><?php echo $highway['name']?></div>
                        <div>Место расположения: <?php echo $highway['Location']?></div>
                        <div>Ширина трассы: <?php echo $highway['Width']?></div>
                        <div>Длина: <?php echo $highway['length']?></div>
                        <div>Тип покрытия: <?php echo $highway['Coverage']?></div>
                        <div>Повороты:<?php echo $highway['turns']?></div>
                    </div>
                    <div class="for_bottom_trass">
                        <div class="mobile_button"><a href="zayv.php" class="ofor" class="but_tras">Оформить</a></div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $price=$highway['price']
        ?>
    <div class="box_podr_trass">
        <div class="mob_flex">
            <div class="block_for_price">
                <div class="name_price">Цена</div>
                <div>
                    <div class="block_for_price_p">
                        <div><?php echo $price?></div>
                    </div>
                    <div class="block_for_price_t">
                        <div>10 минут</div>
                    </div>
                </div>
            </div>
            <div class="block_for_price_alse ">
                <div>
                    <div class="block_for_price_p">
                        <div><?php echo $price*2?></div>
                    </div>
                    <div class="block_for_price_t_two">
                        <div>20 минут</div>
                    </div>
                </div>
            </div>
            <div class="block_for_price_alse ">
                <div>
                    <div class="block_for_price_p">
                        <div><?php echo $price*3?></div>
                    </div>
                    <div class="block_for_price_t_three">
                        <div>40 минут</div>
                    </div>
                </div>
            </div>
            <div class="block_for_price_alse ">

                    <div class="block_for_price_p">
                        <div><?php echo $price*4?></div>
                    </div>
                    <div class="block_for_price_t_four">
                        <div>Час</div>
                    </div>

            </div>
        </div>
        <div class="dr_trass">
            <div class="dr_trass_name">Сервисы на территории:</div>
            <div class="opis_trass_dr">
Пункт проката дрифт-автомобилей
Шлема в аренду
Шиномонтаж
Мастерская или техническая зона для подготовке автомобиля..</div>
        </div>
    </div>
    <div class="qvest_for_tras dop_car">Часто задаваемые вопросы по аренде трасс</div>
        <div class="block_for_quection">
             <div class="box_vopr_car">
                <details class="box_for_quection">
                    <summary>1.1. Как забронировать трассу или автомобиль</summary>
                    <p class="p_details">Стиль обучения: Энергичный и практичный. Ставит базовую технику до автоматизма,
                        затем
                        добавляет сложные элементы. Развивает уверенность за рулемСтиль обучения: Энергичный и
                        практичный. Ставит базовую технику до автоматизма, затем
                        добавляет сложные элементы. Развивает уверенность за рулем</p>
                </details>
                <details class="box_for_quection">
                    <summary>1.1. Как забронировать трассу или автомобиль</summary>
                    <p class="p_details">Стиль обучения: Энергичный и практичный. Ставит базовую технику до автоматизма,
                        затем
                        добавляет сложные элементы. Развивает уверенность за рулем</p>
                </details>
                <details class="box_for_quection">
                    <summary>1.1. Как забронировать трассу или автомобиль</summary>
                    <p class="p_details">Стиль обучения: Энергичный и практичный. Ставит базовую технику до автоматизма,
                        затем
                        добавляет сложные элементы. Развивает уверенность за рулемСтиль обучения: Энергичный и
                        практичный. Ставит базовую технику до автоматизма, затем
                        добавляет сложные элементы. Развивает уверенность за рулемСтиль обучения: Энергичный и
                        практичный. Ставит базовую технику до автоматизма, затем
                        добавляет сложные элементы. Развивает уверенность за рулемСтиль обучения: Энергичный и
                        практичный. Ставит базовую технику до автоматизма, затем
                        добавляет сложные элементы. Развивает уверенность за рулем</p>
                </details>
            </div>
        </div>
    </div>

    <?php
    require_once 'inc/footer.php';
    
    ?>