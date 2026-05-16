<?php require 'config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
include 'header.php';
$ketqua = [];
if(isset($_GET['q'])){
    $q = '%'.$_GET['q'].'%';
    $stmt = $pdo->prepare("SELECT * FROM sach WHERE tensach LIKE ? OR tacgia LIKE ?");
    $stmt->execute([$q, $q]);
    $ketqua = $stmt->fetchAll();
}
?>
<h2>🔍 Tìm kiếm sách</h2>
<form method="get" class="row g-3 mb-3">
    <div class="col-auto"><input type="text" name="q" class="form-control" placeholder="Nhập tên sách hoặc tác giả"></div>
    <div class="col-auto"><button class="btn btn-success">Tìm</button></div>
</form>
<?php if($ketqua): ?>
<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Tên sách</th><th>Tác giả</th><th>Nhà XB</th><th>Năm</th><th>Số lượng</th></tr></thead>
    <tbody>
    <?php foreach($ketqua as $s): ?>
    <tr><td><?= $s['id'] ?></td><td><?= htmlspecialchars($s['tensach']) ?></td><td><?= $s['tacgia'] ?></td><td><?= $s['nhaxuatban'] ?></td><td><?= $s['namxb'] ?></td><td><?= $s['soluong'] ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php elseif(isset($_GET['q'])): echo '<div class="alert alert-warning">Không tìm thấy sách.</div>'; endif;
include 'footer.php';
?>