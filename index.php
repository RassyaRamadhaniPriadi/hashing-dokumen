<?php
$storage = "storage";
if (!is_dir($storage)) mkdir($storage);

/* RESET DEMO */
if (isset($_GET['reset'])) {
    foreach (glob("$storage/*") as $file) {
        unlink($file);
    }
    header("Location: index.php");
    exit;
}

/* SIMPAN BIODATA */
if (isset($_POST['save_biodata'])) {
    $biodata = [
        "nama" => $_POST['nama'],
        "nim" => $_POST['nim'],
        "prodi" => $_POST['prodi'],
        "waktu" => date("Y-m-d H:i:s")
    ];
    file_put_contents("$storage/biodata.json", json_encode($biodata, JSON_PRETTY_PRINT));
    $info = "Biodata berhasil disimpan";
}

/* REGISTRASI DOKUMEN */
if (isset($_POST['register_doc'])) {
    $hash = hash_file("sha256", $_FILES['doc']['tmp_name']);
    file_put_contents("$storage/original_hash.txt", $hash);
    $info = "Dokumen berhasil diregistrasi";
}

/* VERIFIKASI DOKUMEN */
if (isset($_POST['verify_doc'])) {
    $hashUpload = hash_file("sha256", $_FILES['doc']['tmp_name']);
    $hashAsli = file_exists("$storage/original_hash.txt")
        ? trim(file_get_contents("$storage/original_hash.txt"))
        : "";

    $valid = ($hashUpload === $hashAsli);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Document Integrity Checker</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, Arial, sans-serif;
    background:linear-gradient(135deg,#020617,#0f172a);
    color:#e5e7eb;
}
.container{
    max-width:620px;
    margin:60px auto;
    background:#020617;
    padding:32px;
    border-radius:18px;
    box-shadow:0 25px 60px rgba(0,0,0,.6);
}
h1{text-align:center;margin-bottom:8px}
.subtitle{text-align:center;color:#94a3b8;font-size:14px;margin-bottom:25px}
.step{color:#38bdf8;font-size:13px;margin-top:30px}
input,button{
    width:100%;
    padding:12px;
    margin-top:12px;
    border-radius:12px;
    border:1px solid #334155;
    background:#020617;
    color:#e5e7eb;
}
button{
    background:linear-gradient(135deg,#38bdf8,#2563eb);
    color:#020617;
    font-weight:600;
    cursor:pointer;
}
.msg{
    margin-top:18px;
    padding:14px;
    background:rgba(34,197,94,.15);
    border:1px solid #22c55e;
    border-radius:12px;
}
.error{
    background:rgba(239,68,68,.15);
    border-color:#ef4444;
}
.hash{
    margin-top:10px;
    font-family:monospace;
    font-size:12px;
    word-break:break-all;
}
.reset{
    display:block;
    text-align:center;
    margin-top:25px;
    color:#ef4444;
    text-decoration:none;
}
</style>
</head>

<body>
<div class="container">
<h1>Document Integrity Checker</h1>
<p class="subtitle">
Sistem Verifikasi Keaslian Dokumen<br>
Menggunakan Hash SHA-256
</p>

<form method="post">
<div class="step">1️⃣ Biodata Pemilik</div>
<input name="nama" placeholder="Nama Lengkap" required>
<input name="nim" placeholder="NIM / ID" required>
<input name="prodi" placeholder="Program Studi" required>
<button name="save_biodata">Simpan Biodata</button>
</form>

<form method="post" enctype="multipart/form-data">
<div class="step">2️⃣ Registrasi Dokumen</div>
<input type="file" name="doc" required>
<button name="register_doc">Registrasi Dokumen</button>
</form>

<form method="post" enctype="multipart/form-data">
<div class="step">3️⃣ Verifikasi Dokumen</div>
<input type="file" name="doc" required>
<button name="verify_doc">Verifikasi Dokumen</button>
</form>

<?php if (!empty($info)): ?>
<div class="msg"><?= $info ?></div>
<?php endif; ?>

<?php if (isset($valid)): ?>
<div class="msg <?= $valid ? '' : 'error' ?>">
<?= $valid ? '✔ DOKUMEN ASLI' : '✖ DOKUMEN PALSU / TELAH DIUBAH' ?>
<div class="hash">Hash Upload: <?= $hashUpload ?></div>
<div class="hash">Hash Asli: <?= $hashAsli ?></div>
</div>
<?php endif; ?>

<a href="?reset=true" class="reset">🔄 Reset Demo</a>
</div>
</body>
</html>
<a href="biodata.php" style="color:#38bdf8;display:block;text-align:center;margin-bottom:20px">
👤 Biodata Pembuat Sistem
</a>
