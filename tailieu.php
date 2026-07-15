<?php
include 'helpers/Content.php';
$sections = nshSections();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="img/favicon.svg" type="image/svg+xml">
<title>Tài liệu Nhân Số Học</title>

<style>

body{
    font-family:Segoe UI, Arial, sans-serif;
    max-width:820px;
    margin:40px auto;
    padding:20px;
    color:#222;
    line-height:1.6;
}

h1{
    text-align:center;
    margin-bottom:6px;
}

.top-actions{
    text-align:center;
    margin-bottom:30px;
}

.top-actions a{
    color:#3949ab;
    text-decoration:none;
    font-size:14px;
}

.top-actions a:hover{ text-decoration:underline; }

.doc-section{
    border:1px solid #e3e3e3;
    border-radius:8px;
    margin:12px 0;
    overflow:hidden;
}

.doc-section > summary{
    cursor:pointer;
    padding:16px 18px;
    font-weight:700;
    font-size:16px;
    background:#f5f6fa;
    color:#1a237e;
    list-style:none;
}

.doc-section > summary::-webkit-details-marker{ display:none; }

.doc-section > summary::before{
    content:"▸";
    display:inline-block;
    margin-right:10px;
    color:#7986cb;
    transition:transform .15s;
}

.doc-section[open] > summary::before{ transform:rotate(90deg); }

.doc-body{
    padding:8px 22px 18px;
}

.doc-body ul{ padding-left:20px; margin:8px 0; }
.doc-body li{ margin:4px 0; }
.doc-body p{ margin:8px 0; }
.doc-body img{ max-width:100%; height:auto; border:1px solid #eee; border-radius:6px; }
.doc-body strong{ color:#000; }

.img-note{
    background:#fff8e1;
    border:1px solid #ffe082;
    border-radius:6px;
    padding:10px 14px;
    font-size:13px;
    color:#8d6e00;
    margin-bottom:20px;
}

</style>
</head>
<body>

<h1>Tài liệu Nhân Số Học</h1>

<div class="top-actions">
    <a href="index.php">← Quay lại trang tính</a>
</div>

<div class="img-note">
    Lưu ý: tài liệu có 2 hình minh hoạ. Hãy tải 2 file ảnh
    <em>bang-chu-cai-than-so-hoc.jpeg</em> và
    <em>10530225-2B53-4171-9D84-7DB764D1AADD.jpeg</em>
    vào thư mục <strong>img/</strong> (cùng cấp với trang này) để hình hiển thị.
</div>

<?php foreach($sections as $i => $sec): ?>
<details class="doc-section"<?= $i === 0 ? ' open' : '' ?>>
    <summary><?= htmlspecialchars($sec['title']) ?></summary>
    <div class="doc-body">
        <?= $sec['html'] ?>
    </div>
</details>
<?php endforeach; ?>

<div class="top-actions" style="margin-top:30px;">
    <a href="index.php">← Quay lại trang tính</a>
</div>

</body>
</html>
