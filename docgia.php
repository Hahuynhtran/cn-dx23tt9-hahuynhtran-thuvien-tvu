<?php require 'config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
include 'header.php';

if($_POST && isset($_POST['them'])){
    $sql = "INSERT INTO docgia (hoten, email, sdt, diachi) VALUES (?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['hoten'], $_POST['email'], $_POST['sdt'], $_POST['diachi']]);
    echo '<div class="alert alert-success">Thêm độc giả thành công!</div>';
}
if(isset($_GET['xoa'])){
    $pdo->prepare("DELETE FROM docgia WHERE id=?")->execute([$_GET['xoa']]);
    echo '<div class="alert alert-info">Đã xóa độc giả.</div>';
}
$docgia = $pdo->query("SELECT * FROM docgia ORDER BY id DESC")->fetchAll();
?>
<h2>👥 Quản lý Độc giả</h2>
<div class="row">
    <div class="col-md-5">
        <div class="card mb-3"><div class="card-header bg-success text-white">Đăng ký Độc giả</div><div class="card-body">
            <form method="post">
                <input type="text" name="hoten" class="form-control mb-2" placeholder="Họ và tên" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                <input type="text" name="sdt" class="form-control mb-2" placeholder="Số điện thoại">
                <textarea name="diachi" class="form-control mb-2" placeholder="Địa chỉ"></textarea>
                <button type="submit" name="them" class="btn btn-success">Thêm độc giả</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-7">
        <h5>Danh sách độc giả thư viện</h5>
        <table class="table table-bordered">
            <thead><tr><th>ID</th><th>Họ tên</th><th>SĐT</th><th>Email</th><th>Tác vụ</th></tr></thead>
            <tbody>
            <?php foreach($docgia as $dg): ?>
            <tr>
                <td><?= $dg['id'] ?></td><td><?= htmlspecialchars($dg['hoten']) ?></td>
                <td><?= $dg['sdt'] ?></td><td><?= $dg['email'] ?></td>
                <td><a href="?xoa=<?= $dg['id'] ?>" onclick="return confirm('Xóa?')" class="btn btn-sm btn-danger">Xóa</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>