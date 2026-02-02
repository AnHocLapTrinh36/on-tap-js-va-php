    <?php
    require_once __DIR__ . "/../model/categoryModel.php";
    require_once __DIR__ . "/../config.php";
    require_once __DIR__ . "/../model/postModel.php";
    require_once __DIR__ . "/../model/userModel.php";

    session_start();
    $userModel = new userModel($conn);
    if (!$userModel->checkLogin()) {
        header("Location:../login.php");
        exit;
    }
    $categoryModel = new categoryModel($conn);
    $postModel = new postModel($conn);
    if (!isset($_SESSION['csrf_token']) && isset($_COOKIE['remember_token']))
        if ($userModel->checkCookie($_COOKIE['remember_token']))
            $userModel->generateCSRF();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || !$userModel->verifyCSRF($_POST['csrf_token'])) {
            die("csrf khong hop le");
            exit;
        }
    }
    //them 
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['update_id'])) {
        $demo = $_POST['demo'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $image = time() . $_FILES['image']['name'];
        $category_id = $_POST['category_id'];
        move_uploaded_file($_FILES['image']['tmp_name'], $upload . $image);
        $postModel->insert($demo, $title, $content, $image, $category_id);
        header("Location:post.php");
        exit;
    }
    //xoa 
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $postModel->delete("$id");
        header("Location:post.php");
        exit;
    }
    //sua
    $editing = false;
    $editItem = null;
    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $editItem = $postModel->getById($id);
        $editing = true;
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_id'])) {
        $id = $_POST['update_id'];
        $demo = $_POST['demo'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        if ($_FILES['image']['name'] == "")
            $image = $_POST['img'];
        else
            $image = time() . $_FILES['image']['name'];
        $category_id = $_POST['category_id'];
        move_uploaded_file($_FILES['image']['tmp_name'], $upload . $image);
        $postModel->update($id, $demo, $title, $content, $image, $category_id);
        header("Location:post.php");
        exit;
    }
    $categories = $categoryModel->getAll();
    $posts = $postModel->getAll();
    include_once __DIR__ . "/include/header.php";
    ?>
    <div class="container">
        <h2>Quản lí bài viết </h2>
        <div class="row">
            <div class="col-md-12">
                <form action="post.php" method="POST" enctype="multipart/form-data">
                    <label for="demo" class="form-label">demo bài viết </label>
                    <input type="text" name="demo" id="demo" class="form-control" required value="<?php echo $editing ? $editItem['demo'] : ""; ?> ">
                    <label for="title" class="form-label">Tiêu đề </label>
                    <input type="text" name="title" id="title" class="form-control" required value="<?php echo $editing ? $editItem['title'] : ""; ?>">
                    <label for="content" class="form-label">Nôi dung bài viết </label>
                    <textarea name="content" id="content" class="form-control">
                        <?php echo $editing ? $editItem['content'] : ""; ?>
                    </textarea>
                    <label for="image" class="form-control">Ảnh</label>
                    <input type="file" name="image" id="image">
                    <?php if ($editing): ?>
                        <img src="<?php echo $path . $editItem['images'] ?>" alt="hinh anh" class="img-fluid" style="width:70px;">
                        <input type="hidden" name="img" value="<?php echo $editItem['images'] ?>">
                        <input type="hidden" name="update_id" value="<?php echo $editItem['id'] ?>">
                    <?php endif; ?>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Chọn danh mục</option>
                        <?php for ($i = 0; $i < count($categories); $i++): ?>
                            <option value="<?php echo $categories[$i]['id'] ?>"
                                <?php echo $editing && $editItem['category_id'] == $categories[$i]['id'] ? 'selected' : "" ?>><?php echo $categories[$i]['name'] ?></option>
                        <?php endfor; ?>
                    </select>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <button class="btn btn-primary mt-3"><?php echo  $editing ? "Cập nhật" : "Thêm" ?></button>
                </form>
            </div>
            <div class="col-md-12">
                <table class="table table-bordered">
                    <thead>
                        <td>Id</td>
                        <td>demo</td>
                        <td>Tiêu đề</td>
                        <td>Nội dung</td>
                        <td>Ảnh</td>
                        <td>danh mục</td>
                        <td>Hành động</td>
                    </thead>
                    <tbody>
                        <?php if (count($posts) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center">Không có bài viết nào</td>
                            </tr>
                        <?php else: ?>
                            <?php for ($i = 0; $i < count($posts); $i++): ?>
                                <tr>
                                    <td><?php echo $posts[$i]['id']; ?></td>
                                    <td><?php echo $posts[$i]['demo']; ?></td>
                                    <td><?php echo $posts[$i]['title']; ?></td>
                                    <td><?php echo $posts[$i]['content']; ?></td>
                                    <td><img src="<?php echo $path . $posts[$i]['images']; ?>" alt="ảnh" style="width:200px;"></td>
                                    <td><?php echo $posts[$i]['category_name']; ?></td>
                                    <td>
                                        <a href="post.php?edit=<?php echo $posts[$i]['id'] ?>">Sửa</a>
                                        <a href="post.php?delete=<?php echo $posts[$i]['id'] ?>">Xóa</a>
                                    </td>
                                </tr>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include_once __DIR__ . "/include/footer.php" ?>