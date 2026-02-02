<?php
// Cookie là gì?
// - Cookie là một tệp nhỏ được lưu trên trình duyệt của người dùng.
// - Dùng để ghi nhớ thông tin giữa các lần truy cập website, ví dụ: tên đăng nhập, giỏ hàng, ngôn ngữ, token ghi nhớ đăng nhập…
// - Cookie được gửi kèm theo mỗi lần trình duyệt gửi request đến server.

// cookie phục vụ kiểm tra mục đích người dùng đã từng đăng nhập hay chưa đúng không, nếu từng đăng nhập rồi thì không cần đăng nhập lại (trừ khi đăng xuất)

//như vậy khi đăng xuất thì ta phải xóa cookie

// - Session là một khu vực lưu trữ tạm thời trên server, dùng để lưu thông tin người dùng trong suốt phiên làm việc.
// - Mỗi người dùng sẽ có một session ID riêng, thường được lưu trong cookie để server nhận diện.
// - Session an toàn hơn cookie vì dữ liệu không nằm trên trình duyệt.

class userModel
{
    private $conn;
    public function __construct($connection)
    {
        $this->conn = $connection;
        //kiểm tra session đã được khởi động hay chưa
        // - PHP_SESSION_DISABLED: Session bị tắt
        // - PHP_SESSION_NONE: Chưa khởi động
        // - PHP_SESSION_ACTIVE: Đã khởi động
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
   
    // đăng nhập
    public function login($username, $password, $remember = false)
    {
        $stmt = $this->conn->prepare("select * from users where username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        // password_verify dùng để so sánh mật khẩu người dùng nhập với mật khẩu được mã hóa dưới db
        if ($user && password_verify($password, $user['password_hash'])) {
            //lưu session

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            //nếu chọn "ghi nhớ lựa đăng nhập"
            if ($remember) {    // {   random_bytes(32) tạo ra 32 dữ liệu nhị phân ngẫu nhiên
                //     bin2hex dùng để chuyển sang chuỗi hexa (gồm 0-9, a-z)
                $token = bin2hex(random_bytes(32));
                $this->saveRememberToken($user['id'], $token);
                setcookie("remember_token", $token, time() + (86400 * 30), "/");
                
            }
            return true;
        }
        return false;
    }


    //lưu token
    // nói chung  là tạo ra token khi vừa đăng nhập xong, 
    //sau đó lưu token này(mục đích để không cần đăng nhập nữa trừ khi đăng xuất)
    private function saveRememberToken($user_id, $token)
    {
        $stmt = $this->conn->prepare("update users set remember_token=? where id=?");
        $stmt->bind_param("si", $token, $user_id);
        $stmt->execute();
    }
    // kiểm tra xem người dùng đã đăng nhập hay chưa 
    public function checkLogin()
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        }
        //nếu có cookie, tức là đã từng đăng nhập nhưng chưa đăng xuất
        if (!empty($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            $stmt = $this->conn->prepare("select * from users where remember_token=?");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                return true;
            }
        }
        return false;
    }
    // đăng xuất
    public function logout()
    {
        // xóa session
        $_SESSION = [];
        session_destroy();
        // xóa cookie remember_token
        // remember_token là tên cookie muốn xóa
        // "" là giá trị mới sẽ được set cho cookie
        // time()-3600 là hạn côokie bị hết hạn 1 tiếng trước
        // - / nghĩa là cookie sẽ có hiệu lực trên toàn bộ website — tức là mọi trang, mọi thư mục đều có thể truy cập cookie này.
        // - Nếu bạn đặt /admin, thì cookie chỉ có hiệu lực trong thư mục /admin và các trang con bên trong.
        setcookie('remember_token', "", time() - 3600, "/");
    }
    // tạo csrf token
    //Bạn đang đăng nhập vào ngân hàng. 
    //Hacker gửi cho bạn một link chứa form ẩn,
    // khi bạn click vào,
    // nó tự động gửi yêu cầu chuyển tiền từ tài khoản của bạn → 
    //ngân hàng xử lý vì bạn đang đăng nhập → hacker thành công.

    //  CSRF Token dùng để làm gì?
    // - Là một mã bí mật ngẫu nhiên, gắn vào mỗi form hoặc yêu cầu POST.
    // - Khi người dùng gửi form, server sẽ kiểm tra xem token có hợp lệ không.
    // - Nếu token không khớp hoặc thiếu → từ chối xử lý → ngăn chặn tấn công giả mạo.

    // vậy nó dùng khi nào và khi nào xóa, có cần xóa thủ công hay không, hay để nó tự xóa khi hết phiên có phải mỗi lần đăng nhập là tạo csrf_token, khi thoát web tức là hết phiên rồi để nó tự xóa

    // dùng trong form đăng nhập mà xử lí 
    public function generateCSRF()
    {
        if (empty($_SESSION['csrf_token'])) {
            // random_bytes(32) tạo ra 32 byte ngẫu nhiên
            // bin2hex() chuyển dữ liệu nhị phân thành chuỗi hexa
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    //kiểm tra csrf token
    //dùng kèm khi gửi form
    public function verifyCSRF($token)
    {
        // - hash_equals() đảm bảo so sánh từng byte một cách đều nhau, tránh rò rỉ thông tin

        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    public function checkCookie($token)
    {
        $stmt=$this->conn->prepare("select * from users where remember_token =?");
        $stmt->bind_param("s",$token);
      $stmt->execute();
        $result=$stmt->get_result();
        return $result->num_rows>0;
    }
}
