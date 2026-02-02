<?php
require_once __DIR__ . "/model/categoryModel.php";
require_once __DIR__ . "/model/postModel.php";
require_once __DIR__ . "/config.php";
$categoryModel = new categoryModel($conn);
$postModel = new postModel($conn);
$categories = $categoryModel->getAll();
//chi tiet bai viet
$id = $_GET['id'];
$post = $postModel->getById($id);
$posts = $postModel->getAll();
include_once __DIR__ . "/include/header.php";
?>
<section>
    <div class="container">
        <h2>Chi tiết bài viết</h2>
        <div class="card ">
            <img src="<?php echo $path . $post['images'] ?>" alt="anh" class="card-img-top">
            <div class="card-body">
                <h5 class="card-title">
                    <?php echo $post['title'] ?>
                </h5>
                <p class="card-text">
                    <?php echo $post['content'] ?>
                </p>
                <div class="like" data="<?php echo $post['id'] ?>">Thích</div>
            </div>
        </div>
        <div class="row mt-5">
            <?php for ($j = 0; $j < 3; $j++): ?>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <img src="<?php echo $path . $posts[$j]['images'] ?>" alt="anh">

                                <div class="card-body">
                                    <h5 class="card-title">
                                        <?php echo $posts[$j]['title'] ?>
                                    </h5>
                                    <p class="card-text">
                                        <?php echo $posts[$j]['demo'] ?>
                                    </p>
                                    <a href="<?php echo $posts[$j]['slug']."-".$posts[$j]['id']; ?>" class="btn btn-primary detail" data="<?php echo $posts[$j]['id']; ?>">Xem thêm</a>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
        </div>
    </div>
</section>
<?php include_once __DIR__ . "/include/footer.php" ?>
<script>
  const detail = document.querySelectorAll(".detail");
    detail.forEach(function(e, i) {
        e.addEventListener("click", function() {
            console.log("da click vao nut");
            const id = e.getAttribute("data");
            fetch(`getPost.php?action=detail&id=${id}`)
                .then(res => res.json())
                .then($data => {
                    if ($data.status == 'success') {
                        console.log("tang thanh cong");
                    } else {
                        console.log("khong thanh cong");
                    }
                })
        })
    })
    //xu li su kien nut thich
    let ok=false;
    const like=document.querySelector(".like");
    like.addEventListener("click",function(){
        if(ok)
        return;
        like.style.background="pink";
        const id=like.getAttribute("data");
        fetch(`getPost.php?action=like&id=${id}`)
        .then(res=>res.json())
        .then(data=>{
            if(data.status=='success')
               { console.log("ok");
                ok=true;}
            else
                console.log("no");    
        })
    })
</script>