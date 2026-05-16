<?php require 'config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
include 'header.php';

if($_POST && isset($_POST['them'])){
    $sql = "INSERT INTO sach (tensach, tacgia, nhaxuatban, namxb, theloai, soluong) VALUES (?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['tensach'], $_POST['tacgia'], $_POST['nhaxuatban'], $_POST['namxb'], $_POST['theloai'], $_POST['soluong']]);
    echo '<div class="alert alert-success">Thêm sách thành công!</div>';
}
if(isset($_GET['xoa'])){
    $pdo->prepare("DELETE FROM sach WHERE id=?")->execute([$_GET['xoa']]);
    echo '<div class="alert alert-info">Đã xóa sách.</div>';
}
$sach = $pdo->query("SELECT * FROM sach ORDER BY id DESC")->fetchAll();
?>
<h2>📖 Quản lý Sách</h2>
<div class="row">
    <div class="col-md-5">
        <div class="card mb-3"><div class="card-header bg-success text-white">Thêm Sách Mới</div><div class="card-body">
            <form method="post">
                <input type="text" name="tensach" class="form-control mb-2" placeholder="Tên sách" required>
                <input type="text" name="tacgia" class="form-control mb-2" placeholder="Tác giả">
                <input type="text" name="nhaxuatban" class="form-control mb-2" placeholder="Nhà xuất bản">
                <input type="number" name="namxb" class="form-control mb-2" placeholder="Năm XB">
                <input type="text" name="theloai" class="form-control mb-2" placeholder="Thể loại">
                <input type="number" name="soluong" class="form-control mb-2" placeholder="Số lượng" value="1">
                <button type="submit" name="them" class="btn btn-success">Thêm sách</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-7">
        <h5>Danh mục sách trong kho</h5>
        <table class="table table-bordered">
            <thead><tr><th>ID</th><th>Tên sách</th><th>Tác giả</th><th>Thể loại</th><th>SL</th><th>Tác vụ</th></tr></thead>
            <tbody>
            <?php foreach($sach as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td><td><?= htmlspecialchars($s['tensach']) ?></td>
                <td><?= $s['tacgia'] ?></td><td><?= $s['theloai'] ?></td>
                <td><?= $s['soluong'] ?></td>
                <td><a href="?xoa=<?= $s['id'] ?>" onclick="return confirm('Xóa?')" class="btn btn-sm btn-danger">Xóa</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>