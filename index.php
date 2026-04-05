<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Dance Portal</title>
    <link rel="shortcut icon" href="image.png" type="image/png">
    <link rel="stylesheet" href="css\style.css">
</head>
<body>
<?php include 'includes\header.php'; ?>
<main>
    <h1>Портал обучения танцам</h1>
    <p><h3>Добро пожаловать в студию танцев! Выберите направление и запишитесь на занятия.<h3></p>
    <div class="slider">
    <div class="slides">
        <img src="images\photo_2026-04-02_06-42-45.jpg" class="slide active">
        <img src="images\photo_2026-04-02_06-42-40.jpg" class="slide">
        <img src="images\photo_2026-04-02_21-00-13.jpg" class="slide">
    </div>

    <button class="nav-btn prev">&#10094;</button>
    <button class="nav-btn next">&#10095;</button>
</div>
    
    <hr>
    
    <h2>О нас</h2>
    <p>Часы работы: Пн-Пт с 11:00 до 21:00</p>
    <section class="features">
    <div class="container-1">
        <div class="feature">
            <div class="icon">✔</div>
            <h3>ПРЕПОДАВАТЕЛИ</h3>
            <p>В нашей студии вас ждут чемпионы России по своим направлениям,  квалифицированные эксперты и хореографы.</p>
        </div>

        <div class="feature">
            <div class="icon">%</div>
            <h3>100% ГАРАНТИЯ</h3>
            <p>Вы купили абонемент и вам не понравилось на первом занятии, мы вернём вам деньги.</p>
        </div>

        <div class="feature">
            <div class="icon">💬</div>
            <h3>ОТЗЫВЫ</h3>
            <p>Студия танцев — идеальное место для новичков, погружение на 100% в танцевальный мир.</p>
        </div>

    </div>
</section>
<br>
<hr>
<h2>Контакты</h2>
<p>Телефон для связи:</p>
<p><span style="font-size: 120%;"> +7 (902) 135-21-40 </span></p>
<p><span style="font-family: helvetica;">Адрес:</span></p>
<p><span style="font-family: helvetica; font-size: 120%; line-height: 1.5;">г. Улан-Удэ, ул. Кирова, 26</span></p>
<iframe src="https://yandex.ru/map-widget/v1/?indoorLevel=1&ll=107.586921%2C51.826093&mode=search&oid=107168260664&ol=biz&z=16.59" width="900" height="400" frameborder="0" style="box-shadow: 5px 5px 10px 0px rgba(0,0,0,0.5);"></iframe>
<br>
<hr>
<h2>Цены</h2>
<p>Ниже будут представлены расценки на занятия:</p>
<span style=" box-shadow: 5px 5px 10px 0px rgba(0,0,0,0.5);">&nbsp;<img src="images\photo_2026-04-02_22-52-25.jpg" width="500" height="800" /></span>
<p>Подробная информация у администратора по тел:&nbsp; +7 (924) 391-06-00</p></div>
</main>
<?php include 'includes\footer.php'; ?>
<script>
const slides = document.querySelectorAll(".slide");
let index = 0;

function showSlide(i) {
    slides.forEach(s => s.classList.remove("active"));
    slides[i].classList.add("active");
}

function nextSlide() {
    index = (index + 1) % slides.length;
    showSlide(index);
}

function prevSlide() {
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
}

document.querySelector(".next").onclick = nextSlide;
document.querySelector(".prev").onclick = prevSlide;

setInterval(nextSlide, 3000);
</script>
</body>
</html>