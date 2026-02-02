<?php
$username="admin";
$password="admin123";
$hash=password_hash($password,PASSWORD_DEFAULT);
echo "mật khẩu gốc là: $password <br>";
echo "mật khẩu khi được mã hóa là: $hash";