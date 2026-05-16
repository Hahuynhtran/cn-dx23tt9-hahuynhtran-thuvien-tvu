<?php require 'config.php';
if(isset($_SESSION['user'])) header('Location: dashboard.php');
if($_POST){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username=? AND password=?");
    $stmt->execute([$user, $pass]);
    if($stmt->rowCount()){
        $_SESSION['user'] = $user;
        header('Location: dashboard.php');
    } else $error = "Sai tên đăng nhập hoặc mật khẩu";
}
?>
<!DOCTYPE html>
<html>
<head><title>Đăng nhập - Thư viện TVU</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5" style="max-width:400px">
    <div class="card shadow">
        <div class="card-header bg-success text-white text-center">ĐẠI HỌC TRÀ VINH - THƯ VIỆN SỐ</div>
        <div class="card-body">
            <form method="post">
                <input type="text" name="username" class="form-control mb-2" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Mật khẩu" required>
                <button class="btn btn-success w-100">Đăng nhập</button>
                <?php if(isset($error)) echo "<div class='alert alert-danger mt-2'>$error</div>"; ?>
            </form>
            <div class="mt-3 text-muted small">Tài khoản mặc định: admin / 123456</div>
        </div>
    </div>
</div>
</body>
</html>