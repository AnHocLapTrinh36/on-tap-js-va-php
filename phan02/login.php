<?php
require_once __DIR__ . "/model/userModel.php";
require_once __DIR__ . "/config.php";
session_start();
$userModel = new userModel($conn);
$message = "";
$userModel->generateCSRF();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';
    $remember=isset($_POST['remember']);
    if ($userModel->login($username, $password,$remember)) {
        // echo "đúng";
        // exit;
        
        header("Location:admin/post.php");
        exit;
    }
    $message = "an";
}
include_once __DIR__ . "/include/header.php";
?>
<div class="container mt-5">
    <h2>Đăng nhập</h2>
    <div class="mx-auto" style="max-width: 400px;">
        <?php if ($message): ?>
            <p class="mx-auto">Sai tài khoản hoặc mật khẩu</p>
        <?php endif; ?>
    </div>

    <form action="" method="POST" class="form-control">
        <div>
            <label for="username">Tên đăng nhập</label><br>
            <input type="text" name="username" id="username" require>
        </div>
        <div class="mt-2">
            <label for="password">Mật khẩu</label><br>
            <input type="password" name="password" id="password" require>
        </div>
        <div class="mt-2">
            <label for="">
                <input type="checkbox" name="remember" id="">Ghi nhớ đăng nhập
            </label>
        </div>
        <div class="mt-5">
            <button type="submit">Đăng nhập</button>
        </div>
    </form>
</div>
<?php include_once __DIR__ . "/include/footer.php" ?>