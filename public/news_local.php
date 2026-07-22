<?php
        
        require_once 'inc/head.php';
        require_once '../config/database.php';
        $id = $_GET['id']??0;
        $id = (int)$id;
        if ($id<=0){
            header('Location:index.php');
            exit;
        }
        $sql = "SELECT * FROM News WHERE id =?";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([$id]);
        $news = $stmt->fetch();
        $pageTitle = $news['name'];
        ?>
    <div class="full_src_news">
        <div class="bock_menu">
            <div class="block_menu_name">ВСЕ НОВОСТИ</div>
            <div class="dops">
            <hr class="pol_menu_main">
            </div>
            <div>
                <?php
                $sql_all = "SELECT * FROM News";
                $result = $pdo->query($sql_all);
                $news_all = $result->fetchAll();
                $date = date('d.m.Y', strtotime($new['date'] ?? 'now'));
                foreach($news_all as $new):
                ?>
                <div class="news_bock">
                    <a class="decorate_link" href="news_local.php?id=<?php echo $new['id']; ?>">
                    <div class="name_news"><?php echo $new['name']?></div>
                    <div class="opis_dop_news">Турнир , <?php echo $date?></div>
                    <div class="rasp_pol_news"><hr></div>
                    </a>
                </div>
                <?php endforeach;?>
            </div>
        </div>
        <div class="main_news">
            <div class="name_news_local"><?php echo $news['name'];?></div>
            <div class="podname_news_local">
                <div>Новости |<?php echo " ".$date?></div>
                <img src="img/Group 41.png">
            </div>
            <div class="opis_news_local"><?php echo $news['description_mini'];?></div>
            <img class="image_news" src="uploads/<?php echo $news['image'];?>">
            <div class="main_text_news"><?php echo $news['description'];?></div>

        </div>
    </div>
    <?php
    require_once 'inc/footer.php';
    
    ?>