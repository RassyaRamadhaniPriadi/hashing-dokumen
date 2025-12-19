<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Biodata Pembuat Sistem</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    margin:0;
    font-family:Segoe UI, Arial, sans-serif;
    background:linear-gradient(135deg,#020617,#0f172a);
    color:#e5e7eb;
}
.container{
    max-width:900px;
    margin:60px auto;
    padding:30px;
}
.card{
    background:#020617;
    border-radius:20px;
    padding:40px;
    box-shadow:0 30px 80px rgba(0,0,0,.6);
}
.profile{
    display:flex;
    flex-wrap:wrap;
    gap:40px;
    align-items:center;
}
.photo{
    flex:0 0 180px;
    text-align:center;
}
.photo img{
    width:180px;
    height:180px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid #38bdf8;
}
.info{
    flex:1;
}
.info h1{
    margin:0;
    font-size:28px;
}
.role{
    color:#38bdf8;
    margin-top:6px;
    font-size:15px;
}
.table{
    margin-top:25px;
}
.row{
    display:flex;
    border-bottom:1px solid #334155;
    padding:10px 0;
}
.row div:first-child{
    width:180px;
    color:#94a3b8;
}
.section{
    margin-top:40px;
}
.section h2{
    font-size:20px;
    border-left:4px solid #38bdf8;
    padding-left:12px;
}
.tech span{
    display:inline-block;
    margin:8px 8px 0 0;
    padding:8px 14px;
    background:#020617;
    border:1px solid #38bdf8;
    border-radius:20px;
    font-size:13px;
}
.back{
    display:inline-block;
    margin-top:40px;
    color:#38bdf8;
    text-decoration:none;
    font-weight:500;
}
.footer{
    text-align:center;
    margin-top:60px;
    font-size:12px;
    color:#64748b;
}
</style>
</head>

<body>
<div class="container">
<div class="card">

<div class="profile">
    <div class="photo">
        <img src="profile.jpg" alt="Foto Pembuat Sistem">
    </div>
    <div class="info">
        <h1>Rassya Ramadhani Priadi</h1>
        <div class="role">Mahasiswa Teknik Informatika | Blockchain Enthusiast</div>

        <div class="table">
            <div class="row">
                <div>NIM</div><div>20230040142</div>
            </div>
            <div class="row">
                <div>Program Studi</div><div>Teknik Informatika</div>
            </div>
            <div class="row">
                <div>Universitas</div><div>Universitas Nusa Putra</div>
            </div>
            <div class="row">
                <div>Semester</div><div>5</div>
            </div>
            <div class="row">
                <div>Mata Kuliah</div><div>Teknologi Blockchain</div>
            </div>
            <div class="row">
                <div>Lokasi</div><div>Sukabumi</div>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <h2>Tujuan Sistem</h2>
    <p>
        Sistem ini dibuat untuk mendemonstrasikan konsep <b>integritas dan keaslian dokumen</b>
        menggunakan algoritma hashing <b>SHA-256</b>, yang merupakan salah satu konsep dasar
        dalam teknologi blockchain.
    </p>
</div>

<div class="section">
    <h2>Teknologi yang Digunakan</h2>
    <div class="tech">
        <span>PHP</span>
        <span>XAMPP</span>
        <span>SHA-256</span>
        <span>HTML</span>
        <span>CSS</span>
    </div>
</div>

<a class="back" href="index.php">⬅ Kembali ke Sistem Verifikasi</a>

</div>

<div class="footer">
    Sistem dijalankan secara lokal menggunakan XAMPP (Apache & PHP)
</div>
</div>
</body>
</html>
