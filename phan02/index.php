<?php
require_once __DIR__ . "/model/categoryModel.php";
require_once __DIR__ . "/model/postModel.php";
require_once __DIR__ . "/config.php";
$categoryModel = new categoryModel($conn);
$postModel = new postModel($conn);
$categories = $categoryModel->getAll();
include_once __DIR__ . "/include/header.php";
?>
<section>
    <?php for ($i = 0; $i < count($categories); $i++): ?>
        <div class="container">
            <h2><?php echo $categories[$i]['name'] ?></h2>
            <?php //lay bai viet theo danh muc
            $posts = $postModel->getPostsByCategory($categories[$i]['id']);
            ?>
            <div class="row my-5">
                <?php if (count($posts) == 0): ?>
                    <p>Không có bài viết nào cho chuyên mục này </p>
                <?php else: ?>
                    <?php for ($j = 0; $j < count($posts); $j++): ?>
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
                                    <a href="<?php echo $posts[$j]['slug'] . "-" . $posts[$j]['id']; ?>" class="btn btn-primary detail" data="<?php echo $posts[$j]['id'] ?>">Xem thêm</a>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>

        </div>
    <?php endfor; ?>
    <div class="text-center">
        <button class="btn btn-primary taiThem text-center">Tải thêm</button>
    </div>
</section>
<?php include_once __DIR__ . "/include/footer.php" ?>
<script>
    const section = document.querySelector("section");
    const button = document.querySelector(".taiThem");

    button.addEventListener("click", function() {
        fetch("getPost.php?action=layToanBoBaiViet")
            .then(res => res.json())
            .then(da => {
                let html = `<div class="container">
                        <div class="row">`;
                da.data.forEach(function(e, i) {
                    html += `
                <div class="col-md-4 mt-5">
                <div class="card h-100">
                  <img src="<?php echo $path ?>${e.images}" alt="anh">
                  <div class="card-body">
                    <h5 class="card-title">
                      ${e.title}
                    </h5>
                    <p class="card-text">
                        ${e.demo}
                      </p>
                       <a href="${e.slug}-${e.id}"data='${e.id}' class="btn btn-primary detail">Xem thêm </a>
                  </div>
                </div>
              </div>
                `
                })
                html += `</div>
                  </div>`;
                console.log("ok");
                section.innerHTML = html;
            })
            //ta goi ham ganSuKienView ben trong nay vi khi bam nut tai them se co them mot so bai viet va no chua duoc gan su kien 
            ganSuKienView();
    })
   function ganSuKienView()
   {
    console.log("da gan su kien");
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
   }
   ganSuKienView();
</script>