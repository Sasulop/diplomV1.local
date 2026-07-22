<?php
        $pageTitle = 'Новости'; 
        require_once 'inc/head.php';
        require_once '../config/database.php';
        require_once 'moduls/news_cart_modul.php'; 
        ?>
    <div class="str1">
        <div class="event ns">Новости</div>
        <div class="globals">
            <div class="news_global">
                 <?php
                  $sql = "SELECT * FROM news ORDER BY name";
                $stmt = $pdo->query($sql);
                $ne = $stmt->fetchAll();
                $limit= count($ne);?>
                
                <?=news_cart($pdo, $limit);?>
        </div>
    </div>
   
<?php
    require_once 'inc/footer.php';
    
    ?>