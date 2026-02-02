    <?php
    require_once __DIR__ . "/../model/categoryModel.php";
    require_once __DIR__ . "/../config.php";
    require_once __DIR__."/../model/userModel.php";
   
    session_start();
     $userModel=new userModel($conn);
    if(!$userModel->checkLogin())
    {
        header("Location:../login.php");
        exit;
    }
    $categoryModel = new categoryModel($conn);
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
        $name = $_POST['name'];
        $categoryModel->insert($name);
        header("Location:category.php");
        exit;
    }
    //xoa 
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $categoryModel->delete("$id");
        header("Location:category.php");
        exit;
    }
    //sua
    $editing = false;
    $editItem = null;
    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $editItem = $categoryModel->getById($id);
        $editing=true;
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_id'])) {
        $name = $_POST['name'];
        $id = $_POST['update_id'];
        $categoryModel->update($id, $name);
        header("Location:category.php");
        exit;
    }
    $categories = $categoryModel->getAll();

    include_once __DIR__."/include/header.php";
    ?>
    <div class="container">
        <h2>Quản lí danh mục </h2>
        <div class="row">
            <div class="col-md-4">
                <form action="category.php" method="POST">
                    <label for="name" class="form-label">Tên danh mục</label>
                    <input type="text" name="name" id="name" class="form-control" required
                    value="<?php echo $editing?$editItem['name']:"" ?>"
                    >
                    <?php if ($editing):?>
                        <input type="hidden"name="update_id"value="<?php echo $editItem['id'] ?>">
                    <?php endif;
                    ?>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <button class="btn btn-primary mt-3"><?php echo  $editing ? "Cập nhật" : "Thêm" ?></button>
                </form>
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <thead>
                        <td>Id</td>
                        <td>Name</td>
                        <td>Hành động</td>
                    </thead>
                    <tbody>
                        <?php if(count($categories)==0):?>
                            <tr><td colspan="3"class="text-center">Không có danh mục nào</td></tr>
                        <?php else:?>
                        <?php for($i=0;$i<count($categories);$i++): ?>
                                <tr>
                                    <td><?php echo $categories[$i]['id']; ?></td>
                                    <td><?php echo $categories[$i]['name']; ?></td>
                                    <td>
                                        <a href="category.php?edit=<?php echo $categories[$i]['id']?>">Sửa</a>
                                        <a href="category.php?delete=<?php echo $categories[$i]['id']?>">Xóa</a>
                                    </td>
                                </tr>
                            <?php endfor;?>
                        <?php endif;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include_once __DIR__."/include/footer.php" ?>