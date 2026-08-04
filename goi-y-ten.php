<!DOCTYPE html>
<html lang="vi">

<head>
<?php require_once __DIR__ . '/inc/analytics.php'; nsh_analytics(); ?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="/date-input.js" defer></script>
<link rel="icon" href="img/favicon.svg" type="image/svg+xml">
<title>Gợi ý đặt tên — Nhân Số Học</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">

<style>
:root{
    --ink:#221C46;
    --indigo:#43398A;
    --violet:#6D5DD3;
    --violet-soft:#EEEBFB;
    --gold:#B8954A;
    --line:#E7E4F3;
    --muted:#8B87A8;
    --card:#FFFFFF;
}

*{ box-sizing:border-box; }

body{
    margin:0;
    min-height:100vh;
    font-family:'Be Vietnam Pro',system-ui,Segoe UI,sans-serif;
    color:var(--ink);
    background:
        radial-gradient(1100px 600px at 85% -10%, #ECEAFB 0%, rgba(236,234,251,0) 55%),
        radial-gradient(900px 500px at -10% 110%, #F3ECDC 0%, rgba(243,236,220,0) 50%),
        linear-gradient(180deg,#F6F5FC 0%,#FBFAFD 100%);
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    justify-content:center;
    padding:48px 18px;
}

.orbit{ position:fixed; border-radius:50%; border:1px solid var(--line); pointer-events:none; }
.orbit.a{ width:520px; height:520px; top:-180px; right:-160px; opacity:.7; }
.orbit.b{ width:340px; height:340px; top:-90px; right:-70px; border-color:#E6DCC2; opacity:.7; }
.orbit.c{ width:460px; height:460px; bottom:-200px; left:-170px; opacity:.6; }

.card{
    position:relative;
    width:100%;
    max-width:560px;
    background:var(--card);
    border:1px solid var(--line);
    border-radius:24px;
    padding:44px 42px 40px;
    box-shadow:0 30px 60px -28px rgba(67,57,138,.35);
}

.head{ text-align:center; margin-bottom:34px; }
.eyebrow{
    text-transform:uppercase;
    letter-spacing:.3em;
    font-size:11px;
    font-weight:600;
    color:var(--gold);
    margin:0 0 10px;
}
h1{
    font-family:'Playfair Display',Georgia,serif;
    font-weight:600;
    font-size:36px;
    line-height:1.1;
    margin:0;
    color:var(--ink);
}
.head .sub{ margin:12px 0 0; color:var(--muted); font-size:14.5px; }
.head .rule{ width:40px; height:2px; background:var(--gold); border-radius:2px; margin:18px auto 0; }

.field{ margin-top:20px; }
.field > label{
    display:block;
    font-weight:600;
    font-size:14px;
    margin-bottom:7px;
    color:var(--ink);
}
.label-note{ font-weight:400; color:var(--muted); font-size:12.5px; }

.field input,
.field select{
    width:100%;
    padding:13px 15px;
    border:1.5px solid var(--line);
    border-radius:13px;
    font-family:inherit;
    font-size:15px;
    color:var(--ink);
    background:#fff;
    transition:border-color .15s, box-shadow .15s;
}
.field input::placeholder{ color:#B6B3C9; }
.field input:focus,
.field select:focus{
    outline:none;
    border-color:var(--violet);
    box-shadow:0 0 0 4px var(--violet-soft);
}

.field select{
    appearance:none;
    -webkit-appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236D5DD3' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat:no-repeat;
    background-position:right 15px center;
    padding-right:42px;
    cursor:pointer;
}

.btn{
    width:100%;
    margin-top:30px;
    padding:15px;
    border:none;
    border-radius:13px;
    cursor:pointer;
    font-family:inherit;
    font-weight:600;
    font-size:16px;
    color:#fff;
    letter-spacing:.01em;
    background:linear-gradient(135deg,#7A69E0 0%,#4A3F8C 100%);
    box-shadow:0 12px 24px -8px rgba(74,63,140,.55);
    transition:transform .15s, box-shadow .15s;
}
.btn:hover{ transform:translateY(-2px); box-shadow:0 18px 30px -10px rgba(74,63,140,.6); }
.btn:active{ transform:translateY(0); }

@media (max-width:540px){
    .card{ padding:34px 24px 30px; border-radius:20px; }
    h1{ font-size:29px; }
}
</style>
</head>

<body>

<div class="orbit a"></div>
<div class="orbit b"></div>
<div class="orbit c"></div>

<div class="card">

    <div class="head">
        <p class="eyebrow">Thần số học · Pythagoras</p>
        <h1>Gợi ý đặt tên</h1>
        <p class="sub">Tìm những con số còn thiếu trong biểu đồ ngày sinh, và chữ cái nên có trong tên để bổ sung</p>
        <div class="rule"></div>
        <p style="margin:14px 0 0;text-align:center;font-size:14.5px"><a href="index.php" style="color:var(--violet);font-weight:600;text-decoration:none">Trang chủ</a> &nbsp;·&nbsp; <a href="hop.php" style="color:var(--violet);font-weight:600;text-decoration:none">Tra độ hợp đôi</a> &nbsp;·&nbsp; <a href="kien-thuc.php" style="color:var(--violet);font-weight:600;text-decoration:none">Kiến thức</a></p>
    </div>

    <form action="goi-y-ten-calculate.php" method="post" data-nsh-event="name_suggestion_started">

        <div class="field">
            <label>Ngày sinh dương lịch</label>
            <input type="text" name="solar_birth" placeholder="dd/mm/yyyy" inputmode="numeric" data-date-input autocomplete="bday" maxlength="10" enterkeyhint="go"
                pattern="\d{1,2}/\d{1,2}/\d{4}" title="Nhập ngày/tháng/năm sinh, ví dụ 9/1/1991 hoặc 09/01/1991" required>
        </div>

        <div class="field">
            <label>Giới tính</label>
            <select name="gender">
                <option value="female">Nữ</option>
                <option value="male">Nam</option>
            </select>
        </div>

        <button class="btn" type="submit">Xem gợi ý</button>

    </form>

</div>

<?php require_once __DIR__ . '/inc/support.php'; nsh_zalo_float(); ?>

</body>
</html>
