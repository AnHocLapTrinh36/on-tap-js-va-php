    <?php
    require_once __DIR__ . "/model/categoryModel.php";
    require_once __DIR__ . "/config.php";
    require_once __DIR__."/model/postModel.php";
    $categoryModel = new categoryModel($conn);
    $postModel= new postModel($conn);
   
    $posts=$postModel->getGioiThieu();
    include_once __DIR__."/include/header.php";
    ?>
    <div class="container">
        <h2>Giới thiệu </h2>
        <p>
            <?php echo $posts['gioiThieu']; ?>
        </p>
    </div>
    <?php include_once __DIR__."/include/footer.php" ?>