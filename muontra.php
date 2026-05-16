<?php require 'config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
include 'header.php';

if($_POST && isset($_POST['muon'])){
    $stmt = $pdo->prepare("INSERT INTO muontra (id_sach, id_docgia, ngaymuon, ngaytra, trangthai) VALUES (?,?,CURDATE(),DATE_ADD(CURDATE(), INTERVAL 14 DAY),'dang_muon')");
    $stmt->execute([$_POST['id_sach'], $_POST['id_docgia']]);
    $pdo->prepare("UPDATE sach SET soluong = soluong - 1 WHERE id=?")->execute([$_POST['id_sach']]);
    echo '<div class="alert alert-success">Đã ghi nhận mượn sách.</div>';
}
if(isset($_GET['tra'])){
    $idMuon = $_GET['tra'];
    $stmt = $pdo->prepare("SELECT id_sach FROM muontra WHERE id=?");
    $stmt->execute([$idMuon]);
    $idSach = $stmt->fetchColumn();
    $pdo->prepare("UPDATE muontra SET trangthai='da_tra', ngaytra=CURDATE() WHERE id=?")->execute([$idMuon]);
    $pdo->prepare("UPDATE sach SET soluong = soluong + 1 WHERE id=?")->execute([$idSach]);
    echo '<div class="alert alert-success">Trả sách thành công.</div>';
}

$dangMuon = $pdo->query("SELECT m.*, s.tensach, d.hoten FROM muontra m JOIN sach s ON m.id_sach=s.id JOIN docgia d ON m.id_docgia=d.id WHERE trangthai='dang_muon' ORDER BY m.ngaymuon DESC")->fetchAll();
$sachCon = $pdo->query("SELECT id, tensach FROM sach WHERE soluong > 0")->fetchAll();
$docgia = $pdo->query("SELECT id, hoten FROM docgia")->fetchAll();
?>
<h2>📌 Lập Phiếu Mượn Sách</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card"><div class="card-header bg-success text-white">Thông tin mượn</div><div class="card-body">
            <form method="post">
                <label>Chọn Độc giả:</label>
                <select name="id_docgia" class="form-control mb-2" required>
                    <option value="">-- Chọn độc giả --</option>
                    <?php foreach($docgia as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['hoten']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Chọn Sách mượn:</label>
                <select name="id_sach" class="form-control mb-2" required>
                    <option value="">-- Chọn sách --</option>
                    <?php foreach($sachCon as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['tensach']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="muon" class="btn btn-success">Xác nhận mượn sách</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-8">
        <h5>Danh sách Sách đang lưu hành</h5>
        <table class="table table-bordered">
            <thead><tr><th>Mã phiếu</th><th>Độc giả</th><th>Tên Sách</th><th>Hạn Trả</th><th>Trạng thái</th><th>Tác vụ</th></tr></thead>
            <tbody>
            <?php foreach($dangMuon as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td><td><?= htmlspecialchars($m['hoten']) ?></td>
                <td><?= htmlspecialchars($m['tensach']) ?></td><td><?= $m['ngaytra'] ?></td>
                <td><span class="badge bg-warning">Đang mượn</span></td>
                <td><a href="?tra=<?= $m['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Trả sách?')">Trả sách</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>