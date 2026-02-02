<?php
require_once __DIR__ ."/model/categoryModel.php";
require_once __DIR__ ."/model/postModel.php";
require_once __DIR__ ."/config.php";
$postModel = new postModel($conn);
$categoryMode = new categoryModel($conn);
$categories = $categoryMode->getAll();
$posts = $postModel->getAll();
include_once __DIR__ . "/include/header.php";
?>
<main>
    <div class="container">
        <div class="row">
            <h2 class="categoryName">Danh sách bài viết mới nhất</h2>
            <div class="col-md-2 mt-5">
                <?php foreach ($categories as $cat): ?>
                    <input type="checkbox" name="<?php echo $cat['name'] ?>" id="<?php echo $cat['id'] ?>" class="checkBox">
                    <label for="<?php echo $cat['id'] ?>"><?php echo $cat['name'] ?> </label>
                    <br>
                <?php endforeach; ?>
            </div>
            <div class="col-md-10">
                <?php $n = min(6, count($posts)) ?>
                <div class="row">
                    <?php for ($i = 0; $i < $n; $i++): ?>
                        <div class="col-md-4 mt-5">
                            <div class="card h-100">
                                <img src="<?php echo $path . $posts[$i]['images'] ?>" alt="anh">

                                <div class="card-body">
                                    <h5 class="card-title">
                                        <?php echo $posts[$i]['title'] ?>
                                    </h5>
                                    <p class="card-text">
                                        <?php echo $posts[$i]['demo'] ?>
                                    </p>
                                    <a href="<?php echo $posts[$i]['slug'] . "-" . $posts[$i]['id']; ?>" class="btn btn-primary detail" data="<?php echo $posts[$i]['id'] ?>">Xem thêm</a>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <div class="phanTrang" style="">

        </div>
    </div>
</main>
<script>
    const baiViet = document.querySelector(".col-md-10 .row");
    const phanTrang = document.querySelector(".phanTrang ");
    //thuc hien phan trang    
    function hienThiPhanTrang(viTri, soBangGhi) {
        console.log("so luong bang ghi la: "+soLuongBangGhi);
        viTri = parseInt(viTri);
        let html = ``;
        if (viTri > 1) {
            html += `<div class="truoc trang"id="${viTri-1}">prev</div>`
        }
        //trang hien tai
        html += `<div class="trang "id="${viTri}" style="background-color:pink"> ${viTri} </div>`
        for (let i = viTri+1; i <= viTri + 2; i++) {
            if ((i - 1) * 6 < soBangGhi)
                html += `<div class="trang "id="${i}" > ${i} </div>`
        }
        if (viTri * 6 < soBangGhi)
            html += `<div class="sau trang" id=${viTri+1}>next</div>`
        phanTrang.innerHTML = html;
        //gan lai su kien phan trang
        ganSuKienPhanTrang();

    }
    //xu li khi click vao nut phan trang
    function hienThiBaiVietKhiPhanTrang(viTri) {
        fetch(`getPost.php?action=getPostPagination&viTri=${viTri}`)
            .then(res => res.json())
            .then(da => {
                let html = ``;
                da.data.forEach(function(e, i) {
                    html += ` <div class="col-md-4 mt-5">
                            <div class="card h-100">
                                <img src="<?php echo $path ?>${e.images}" alt="anh">

                                <div class="card-body">
                                    <h5 class="card-title">
                                        ${e.title}
                                    </h5>
                                    <p class="card-text">
                                       ${e.demo}
                                    </p>
                                    <a href="${e.slug}-${e.id}" class="btn btn-primary detail" data="${e.id}">Xem thêm</a>
                                </div>
                            </div>
                        </div>`
                })
                baiViet.innerHTML = html;
            })
    }
    //goi phan trang khi vua tai bai viet 
    const soLuongBangGhi = <?php echo $postModel->soLuongHangDuLieu()["soLuong"] ?>;
    hienThiPhanTrang(1, soLuongBangGhi);
    //gan su kien cho cac nut phan trang
    //tai vi sau khi click phan trang thi no se tao moi nen ta phai them su kien lai tu dau
    function ganSuKienPhanTrang() {
        const trang = document.querySelectorAll(".trang");
        trang.forEach(function(e, i) {
            e.addEventListener("click", function() {
                const i = e.getAttribute("id");
                hienThiBaiVietKhiPhanTrang(i);
                hienThiPhanTrang(i, soLuongBangGhi);
            })
        })
    }
    //xu li danh muc
    //ham lay cac danh muc duoc chon
    function clickDanhMuc()
    {
        const checked=document.querySelectorAll(".checked");
        let categories_id="";
        for(let i=0;i<checked.length;i++)
        {   
            categories_id+=checked[i].getAttribute("id");
            if(i!=checked.length-1)
            categories_id+=',';
        }
        //neu có hơn 1 danh muc duoc chon
        const h2=document.querySelector(".categoryName");
        if(checked.length==1)
            h2.textContent=checked[0].getAttribute("name");
        else
            h2.textContent="Danh sách các bài viết được chọn";
        return categories_id;
    }
    //gan su kien cho danh muc
    const categories=document.querySelectorAll(".checkBox");
    categories.forEach(function(e,i){
        e.addEventListener("click",function()
        {
            if(e.classList.contains("checked"))
            {
                e.classList.remove("checked");
            }
            else{
                e.classList.add("checked");
            }
            //cap nhat danh muc khi click vao bai viet
            let categories_id=clickDanhMuc();
            fetch(`getPost.php?action=layBaiVietTheoDanhMuc&categories_id=${categories_id}`)
            .then(res => res.json())
            .then(da => {
                let html = ``;
                da.data.forEach(function(e, i) {
                    html += ` <div class="col-md-4 mt-5">
                            <div class="card h-100">
                                <img src="<?php echo $path ?>${e.images}" alt="anh">

                                <div class="card-body">
                                    <h5 class="card-title">
                                        ${e.title}
                                    </h5>
                                    <p class="card-text">
                                       ${e.demo}
                                    </p>
                                    <a href="${e.slug}-${e.id}" class="btn btn-primary detail" data="${e.id}">Xem thêm</a>
                                </div>
                            </div>
                        </div>`
                })
                console.log("an");
                console.log(html);
                baiViet.innerHTML = html;
            })
        })
    })
</script>
<?php include_once __DIR__ . "/include/footer.php";
