<?php require 'config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
include 'header.php';
$totalSach = $pdo->query("SELECT COUNT(*) FROM sach")->fetchColumn();
$totalDocgia = $pdo->query("SELECT COUNT(*) FROM docgia")->fetchColumn();
$dangMuon = $pdo->query("SELECT COUNT(*) FROM muontra WHERE trangthai='dang_muon'")->fetchColumn();
?>
<h2 class="mb-4">Xin chào, <?= htmlspecialchars($_SESSION['user']) ?> 👋</h2>
<div class="row">
    <div class="col-md-4"><div class="card text-white bg-info"><div class="card-body"><h5 class="card-title">📚 Tổng số sách</h5><h2><?= $totalSach ?></h2></div></div></div>
    <div class="col-md-4"><div class="card text-white bg-success"><div class="card-body"><h5 class="card-title">👥 Tổng độc giả</h5><h2><?= $totalDocgia ?></h2></div></div></div>
    <div class="col-md-4"><div class="card text-white bg-warning"><div class="card-body"><h5 class="card-title">📖 Sách đang mượn</h5><h2><?= $dangMuon ?></h2></div></div></div>
</div>
<div class="alert alert-success mt-4">
    <strong>Chào mừng bạn quay trở lại hệ thống, hệ thống đã sẵn sàng vận hành!</strong><br>
    Chọn các chức năng trên thanh menu để thực hiện quản lý các nghiệp vụ.
</div>
<?php include 'footer.php'; ?>