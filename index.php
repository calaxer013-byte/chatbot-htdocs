<?php
$mensaje_exito = false;

if(isset($_GET['success'])){
    $mensaje_exito = true;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Eduardo Verastegui Lazarte | Abogados & Asociados</title>

<meta name="description" content="Estudio jurídico especializado en derecho penal, civil y laboral en Huánuco. Defensa legal estratégica y profesional.">
<meta name="keywords" content="abogado Huánuco, abogado penal, estudio jurídico, derecho civil, derecho laboral">
<meta name="author" content="Eduardo Verastegui Lazarte">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =========================
RESET
========================= */

*{
margin:0;
padding:0;
box-sizing:border-box;
scroll-behavior:smooth;
}

body{
font-family:'Poppins',sans-serif;
background:#f5f7fb;
color:#1d1d1d;
overflow-x:hidden;
}

/* =========================
LOADER
========================= */

#loader{
position:fixed;
inset:0;
background:white;
display:flex;
justify-content:center;
align-items:center;
z-index:999999;
transition:.5s;
}

.loader-content{
text-align:center;
}

.spinner{
width:60px;
height:60px;
border:5px solid #eee;
border-top:5px solid #c8a64d;
border-radius:50%;
animation:spin .8s linear infinite;
margin:auto;
}

.loader-content p{
margin-top:15px;
font-size:14px;
color:#555;
letter-spacing:1px;
}

@keyframes spin{
100%{
transform:rotate(360deg);
}
}

/* =========================
TOPBAR
========================= */

.topbar{
background:#08121c;
color:#fff;
padding:10px 8%;
display:flex;
justify-content:space-between;
align-items:center;
font-size:13px;
}

.topbar div{
display:flex;
gap:25px;
}

.topbar i{
color:#d4af37;
margin-right:7px;
}

/* =========================
HEADER
========================= */

header{
position:fixed;
top:0;
left:0;
width:100%;
padding:18px 8%;
background:rgba(10,25,47,.93);
backdrop-filter:blur(12px);
display:flex;
justify-content:space-between;
align-items:center;
z-index:9999;
transition:.4s;
border-bottom:1px solid rgba(255,255,255,.05);
}

header.scrolled{
padding:12px 8%;
background:#0a192f;
box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.logo{
font-size:28px;
font-weight:700;
color:#fff;
}

.logo span{
color:#d4af37;
}

nav{
display:flex;
align-items:center;
gap:30px;
}

nav a{
text-decoration:none;
color:white;
font-size:15px;
font-weight:500;
transition:.3s;
position:relative;
}

nav a:hover{
color:#d4af37;
}

nav a::after{
content:"";
position:absolute;
left:0;
bottom:-6px;
width:0;
height:2px;
background:#d4af37;
transition:.3s;
}

nav a:hover::after{
width:100%;
}

.menu-toggle{
display:none;
font-size:28px;
color:white;
cursor:pointer;
}

/* =========================
HERO
========================= */

.hero{
height:100vh;
background:
linear-gradient(rgba(0,0,0,.72),rgba(0,0,0,.72)),
url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=1600&auto=format&fit=crop');
background-size:cover;
background-position:center;
display:flex;
align-items:center;
padding:0 8%;
color:white;
position:relative;
}

.hero-content{
max-width:750px;
animation:fadeUp 1s ease;
}

.hero h1{
font-size:62px;
line-height:1.1;
margin-bottom:20px;
}

.hero p{
font-size:20px;
line-height:1.7;
color:#ddd;
margin-bottom:35px;
}

.hero-buttons{
display:flex;
gap:18px;
flex-wrap:wrap;
}

.btn{
padding:15px 28px;
border-radius:8px;
text-decoration:none;
font-weight:600;
transition:.3s;
display:inline-block;
}

.btn-primary{
background:#d4af37;
color:#111;
}

.btn-primary:hover{
transform:translateY(-3px);
background:#e6bf4b;
}

.btn-secondary{
border:2px solid rgba(255,255,255,.4);
color:white;
}

.btn-secondary:hover{
background:white;
color:#111;
}

/* =========================
SECTIONS
========================= */

section{
padding:110px 8%;
}

.section-title{
text-align:center;
margin-bottom:60px;
}

.section-title h2{
font-size:40px;
color:#0a192f;
margin-bottom:10px;
}

.section-title p{
color:#666;
max-width:700px;
margin:auto;
line-height:1.8;
}

/* =========================
ABOUT
========================= */

.about{
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
}

.about-image img{
width:100%;
border-radius:18px;
box-shadow:0 20px 50px rgba(0,0,0,.12);
}

.about-content h3{
font-size:34px;
margin-bottom:20px;
color:#0a192f;
}

.about-content p{
line-height:1.9;
color:#555;
margin-bottom:18px;
}

/* =========================
SERVICIOS
========================= */

.services{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.service-card{
background:white;
padding:35px;
border-radius:18px;
transition:.4s;
box-shadow:0 10px 30px rgba(0,0,0,.06);
border:1px solid #eee;
}

.service-card:hover{
transform:translateY(-10px);
box-shadow:0 25px 50px rgba(0,0,0,.10);
}

.service-card i{
width:75px;
height:75px;
display:flex;
align-items:center;
justify-content:center;
border-radius:18px;
background:#0a192f;
color:#d4af37;
font-size:30px;
margin-bottom:25px;
}

.service-card h3{
margin-bottom:15px;
color:#0a192f;
}

.service-card p{
line-height:1.8;
color:#666;
}

/* =========================
STATS
========================= */

.stats{
background:#0a192f;
color:white;
border-radius:25px;
padding:60px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:30px;
text-align:center;
}

.stat h3{
font-size:50px;
color:#d4af37;
margin-bottom:10px;
}

/* =========================
PROCESO
========================= */

.process{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.process-card{
background:white;
padding:35px;
border-radius:18px;
position:relative;
box-shadow:0 10px 30px rgba(0,0,0,.06);
overflow:hidden;
}

.process-card span{
position:absolute;
top:20px;
right:20px;
font-size:60px;
font-weight:700;
color:rgba(212,175,55,.12);
}

.process-card h3{
margin-bottom:15px;
color:#0a192f;
}

.process-card p{
line-height:1.8;
color:#666;
}

/* =========================
CONTACTO
========================= */

.contact-box{
display:grid;
grid-template-columns:1fr 1fr;
gap:40px;
}

.contact-info{
background:#0a192f;
padding:45px;
border-radius:20px;
color:white;
}

.contact-info h3{
font-size:32px;
margin-bottom:20px;
}

.contact-info p{
margin-bottom:20px;
line-height:1.8;
color:#ddd;
}

.contact-item{
display:flex;
align-items:center;
margin-bottom:22px;
gap:15px;
}

.contact-item i{
width:50px;
height:50px;
display:flex;
align-items:center;
justify-content:center;
background:#d4af37;
border-radius:50%;
color:#111;
font-size:18px;
}

.contact-form{
background:white;
padding:45px;
border-radius:20px;
box-shadow:0 10px 40px rgba(0,0,0,.08);
}

.contact-form input,
.contact-form textarea{
width:100%;
padding:15px;
margin-bottom:18px;
border:1px solid #ddd;
border-radius:10px;
font-size:15px;
outline:none;
transition:.3s;
}

.contact-form input:focus,
.contact-form textarea:focus{
border-color:#d4af37;
box-shadow:0 0 0 4px rgba(212,175,55,.15);
}

.contact-form textarea{
height:150px;
resize:none;
}

.contact-form button{
width:100%;
padding:16px;
background:#0a192f;
border:none;
color:white;
font-size:16px;
font-weight:600;
border-radius:10px;
cursor:pointer;
transition:.3s;
}

.contact-form button:hover{
background:#132d4f;
}

iframe{
width:100%;
height:250px;
border:none;
border-radius:18px;
margin-top:20px;
}

/* =========================
ALERT
========================= */

.alert{
position:fixed;
top:120px;
right:20px;
background:#28a745;
color:white;
padding:18px 25px;
border-radius:10px;
z-index:99999;
box-shadow:0 10px 30px rgba(0,0,0,.15);
animation:fadeUp .5s ease;
}

/* =========================
FOOTER
========================= */

footer{
background:#08121c;
color:white;
padding:70px 8% 25px;
margin-top:100px;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:40px;
margin-bottom:40px;
}

.footer-box h3{
margin-bottom:20px;
color:#d4af37;
}

.footer-box p,
.footer-box a{
color:#bbb;
line-height:1.9;
text-decoration:none;
display:block;
margin-bottom:10px;
}

.footer-bottom{
text-align:center;
padding-top:20px;
border-top:1px solid rgba(255,255,255,.08);
font-size:14px;
color:#999;
}

/* =========================
WHATSAPP
========================= */

.whatsapp{
position:fixed;
bottom:25px;
right:25px;
width:65px;
height:65px;
background:#25D366;
color:white;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
font-size:30px;
text-decoration:none;
z-index:99999;
box-shadow:0 10px 30px rgba(0,0,0,.25);
transition:.3s;
}

.whatsapp:hover{
transform:scale(1.1);
}

/* =========================
CHATBOT
========================= */

.chatbot-toggle{
position:fixed;
left:25px;
bottom:25px;
width:65px;
height:65px;
background:#0a192f;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
font-size:26px;
color:white;
cursor:pointer;
z-index:99999;
box-shadow:0 10px 30px rgba(0,0,0,.25);
transition:.3s;
}

.chatbot-toggle:hover{
transform:scale(1.1);
}

.chatbot-window{
position:fixed;
left:25px;
bottom:100px;
width:390px;
max-width:95%;
background:white;
border-radius:22px;
overflow:hidden;
display:none;
z-index:999999;
box-shadow:0 20px 60px rgba(0,0,0,.20);
}

.chatbot-header{
background:#0a192f;
padding:18px;
display:flex;
justify-content:space-between;
align-items:center;
color:white;
}

.chatbot-body{
height:380px;
overflow-y:auto;
padding:18px;
background:#f7f9fc;
}

.bot-msg,
.user-msg{
padding:14px 16px;
margin-bottom:12px;
border-radius:14px;
font-size:14px;
line-height:1.7;
max-width:85%;
animation:fadeUp .3s ease;
}

.bot-msg{
background:#e8edf5;
color:#333;
}

.user-msg{
background:#d4af37;
color:white;
margin-left:auto;
}

.chatbot-form{
display:flex;
border-top:1px solid #eee;
}

.chatbot-form input{
flex:1;
padding:16px;
border:none;
outline:none;
font-size:14px;
}

.chatbot-form button{
width:70px;
border:none;
background:#0a192f;
color:white;
font-size:18px;
cursor:pointer;
}

/* =========================
ANIMACIONES
========================= */

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(25px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* =========================
RESPONSIVE MEJORADO
========================= */

@media(max-width:950px){

.topbar{
display:none;
}

.menu-toggle{
display:block;
z-index:10000;
}

nav{
position:fixed;
top:80px;
right:-100%;
width:280px;
height:100vh;
background:#0a192f;
flex-direction:column;
padding-top:40px;
transition:.4s;
gap:25px;
}

nav.active{
right:0;
}

nav a{
font-size:17px;
}

header{
padding:16px 6%;
}

header.scrolled{
padding:14px 6%;
}

.hero{
padding:0 6%;
text-align:center;
justify-content:center;
}

.hero-content{
max-width:100%;
}

.hero h1{
font-size:42px;
line-height:1.2;
}

.hero p{
font-size:17px;
}

.hero-buttons{
justify-content:center;
}

.about,
.contact-box{
grid-template-columns:1fr;
gap:40px;
}

.about-image img{
height:350px;
object-fit:cover;
}

section{
padding:90px 6%;
}

.services{
grid-template-columns:1fr;
}

.process{
grid-template-columns:1fr;
}

.stats{
grid-template-columns:1fr 1fr;
padding:40px 25px;
}

.contact-info,
.contact-form{
padding:35px;
}

.chatbot-window{
left:50%;
transform:translateX(-50%);
width:95%;
bottom:90px;
}

}

/* =========================
CELULARES
========================= */

@media(max-width:600px){

.logo{
font-size:22px;
}

.hero{
height:auto;
padding-top:140px;
padding-bottom:90px;
}

.hero h1{
font-size:32px;
}

.hero p{
font-size:15px;
line-height:1.8;
}

.hero-buttons{
flex-direction:column;
width:100%;
}

.btn{
width:100%;
text-align:center;
}

.section-title{
margin-bottom:40px;
}

.section-title h2{
font-size:28px;
}

.section-title p{
font-size:15px;
}

.about-content h3{
font-size:28px;
}

.about-image img{
height:260px;
border-radius:15px;
}

.service-card,
.process-card{
padding:28px;
}

.service-card i{
width:65px;
height:65px;
font-size:26px;
}

.stats{
grid-template-columns:1fr;
gap:25px;
padding:35px 20px;
}

.stat h3{
font-size:40px;
}

.contact-info,
.contact-form{
padding:25px;
}

.contact-info h3{
font-size:26px;
}

.contact-item{
align-items:flex-start;
}

iframe{
height:220px;
}

.footer-grid{
grid-template-columns:1fr;
gap:30px;
}

.footer-bottom{
font-size:13px;
line-height:1.6;
}

.whatsapp,
.chatbot-toggle{
width:58px;
height:58px;
font-size:26px;
}

.chatbot-window{
width:95%;
left:50%;
transform:translateX(-50%);
bottom:85px;
border-radius:18px;
}

.chatbot-body{
height:320px;
padding:15px;
}

.bot-msg,
.user-msg{
font-size:13px;
max-width:92%;
}

.chatbot-form input{
padding:14px;
font-size:13px;
}

.chatbot-form button{
width:65px;
}

}

</style>

</head>

<body>

<!-- LOADER -->

<div id="loader">

<div class="loader-content">

<div class="spinner"></div>
<p>Cargando sitio web...</p>

</div>

</div>

<!-- TOPBAR -->

<div class="topbar">

<div>
<span><i class="fas fa-phone"></i> +51 963 694 971</span>
<span><i class="fas fa-envelope"></i> evlabogados.sac@gmail.com</span>
</div>

<div>
<span><i class="fas fa-location-dot"></i> Huánuco - Perú</span>
</div>

</div>

<!-- ALERT -->

<?php if($mensaje_exito): ?>
<div class="alert">
Mensaje enviado correctamente.
</div>
<?php endif; ?>

<!-- HEADER -->

<header id="header">

<div class="logo">
EVL <span>Abogados</span>
</div>

<nav id="menu">

<a href="#inicio">Inicio</a>
<a href="#sobre">Nosotros</a>
<a href="#servicios">Especialidades</a>
<a href="#proceso">Proceso</a>
<a href="#contacto">Contacto</a>

</nav>

<div class="menu-toggle" id="menuToggle">
<i class="fas fa-bars"></i>
</div>

</header>

<!-- HERO -->

<section class="hero" id="inicio">

<div class="hero-content">

<h1>
Defensa Legal Estratégica y Profesional
</h1>

<p>
Brindamos asesoría jurídica especializada en derecho penal,
civil y laboral, ofreciendo soluciones legales eficientes
y representación profesional en cada proceso.
</p>

<div class="hero-buttons">

<a href="#contacto" class="btn btn-primary">
Solicitar Consulta
</a>

<a href="https://wa.me/51963694971" class="btn btn-secondary">
WhatsApp
</a>

</div>

</div>

</section>

<!-- SOBRE -->

<section id="sobre">

<div class="section-title">

<h2>Sobre el Estudio Jurídico</h2>

<p>
Experiencia, compromiso y defensa profesional orientada
a proteger los derechos e intereses de nuestros clientes.
</p>

</div>

<div class="about">

<div class="about-image">
<img 
src="https://images.unsplash.com/photo-1589578527966-fdac0f44566c?q=80&w=1200&auto=format&fit=crop" 
alt="Estudio jurídico profesional"
>
</div>

<div class="about-content">

<h3>Eduardo Verastegui Lazarte</h3>

<p>
Abogado con sólida experiencia en litigación, defensa jurídica
y asesoría legal integral.
</p>

<p>
Representamos casos ante fiscalías, juzgados y tribunales
del Poder Judicial, desarrollando estrategias legales
orientadas a obtener resultados favorables.
</p>

<p>
Nuestro compromiso es brindar atención personalizada,
confidencialidad y soluciones jurídicas efectivas.
</p>

</div>

</div>

</section>

<!-- SERVICIOS -->

<section id="servicios">

<div class="section-title">

<h2>Áreas de Especialización</h2>

<p>
Servicios legales profesionales adaptados a cada necesidad jurídica.
</p>

</div>

<div class="services">

<div class="service-card">
<i class="fas fa-gavel"></i>
<h3>Derecho Penal</h3>
<p>
Defensa estratégica en investigaciones fiscales,
procesos judiciales y representación penal especializada.
</p>
</div>

<div class="service-card">
<i class="fas fa-scale-balanced"></i>
<h3>Derecho Civil</h3>
<p>
Contratos, sucesiones, herencias, propiedad,
indemnizaciones y conflictos patrimoniales.
</p>
</div>

<div class="service-card">
<i class="fas fa-briefcase"></i>
<h3>Derecho Laboral</h3>
<p>
Despidos arbitrarios, beneficios laborales,
indemnizaciones y asesoría empresarial.
</p>
</div>

</div>

</section>

<!-- ESTADÍSTICAS -->

<section>

<div class="stats">

<div class="stat">
<h3 class="contador" data-target="300">0</h3>
<p>Casos Atendidos</p>
</div>

<div class="stat">
<h3 class="contador" data-target="92">0</h3>
<p>Resultados Favorables</p>
</div>

<div class="stat">
<h3 class="contador" data-target="15">0</h3>
<p>Años de Experiencia</p>
</div>

<div class="stat">
<h3 class="contador" data-target="200">0</h3>
<p>Clientes Asesorados</p>
</div>

</div>

</section>

<!-- PROCESO -->

<section id="proceso">

<div class="section-title">

<h2>Nuestro Proceso</h2>

<p>
Atención jurídica clara, profesional y personalizada.
</p>

</div>

<div class="process">

<div class="process-card">
<span>01</span>
<h3>Consulta Legal</h3>
<p>
Evaluación inicial y análisis profesional del caso.
</p>
</div>

<div class="process-card">
<span>02</span>
<h3>Estrategia Jurídica</h3>
<p>
Diseño de una estrategia legal adaptada al caso.
</p>
</div>

<div class="process-card">
<span>03</span>
<h3>Representación</h3>
<p>
Defensa y acompañamiento en todas las etapas del proceso.
</p>
</div>

<div class="process-card">
<span>04</span>
<h3>Resultados</h3>
<p>
Búsqueda de la solución legal más favorable para el cliente.
</p>
</div>

</div>

</section>

<!-- CONTACTO -->

<section id="contacto">

<div class="section-title">

<h2>Contáctenos</h2>

<p>
Estamos listos para atender su consulta legal.
</p>

</div>

<div class="contact-box">

<div class="contact-info">

<h3>Información de Contacto</h3>

<p>
Puede comunicarse directamente con nuestro estudio jurídico
para consultas, asesorías o coordinación de citas.
</p>

<div class="contact-item">
<i class="fas fa-phone"></i>
<div>
<strong>Teléfono</strong><br>
+51 963 694 971
</div>
</div>

<div class="contact-item">
<i class="fas fa-envelope"></i>
<div>
<strong>Correo</strong><br>
evlabogados.sac@gmail.com
</div>
</div>

<div class="contact-item">
<i class="fas fa-location-dot"></i>
<div>
<strong>Dirección</strong><br>
Jr. Pedro Puelles 507 - Huánuco
</div>
</div>

<iframe src="https://www.google.com/maps?q=Jr.%20Pedro%20Puelles%20507%20Huanuco&output=embed"></iframe>

</div>

<div class="contact-form">

<form action="guardar_contacto.php" method="POST">

<input type="text" name="nombre" placeholder="Nombre completo" required>

<input type="email" name="correo" placeholder="Correo electrónico" required>

<input type="text" name="telefono" placeholder="Número telefónico">

<textarea name="mensaje" placeholder="Escriba su consulta legal..." required></textarea>

<button type="submit">
Enviar Consulta
</button>

</form>

</div>

</div>

</section>

<!-- FOOTER -->

<footer>

<div class="footer-grid">

<div class="footer-box">

<h3>EVL Abogados</h3>

<p>
Defensa legal estratégica, asesoría jurídica profesional
y representación legal especializada en Huánuco.
</p>

</div>

<div class="footer-box">

<h3>Especialidades</h3>

<a href="#">Derecho Penal</a>
<a href="#">Derecho Civil</a>
<a href="#">Derecho Laboral</a>

</div>

<div class="footer-box">

<h3>Contacto</h3>

<p>+51 963 694 971</p>
<p>evlabogados.sac@gmail.com</p>
<p>Huánuco - Perú</p>

</div>

</div>

<div class="footer-bottom">
© 2026 Eduardo Verastegui Lazarte | Todos los derechos reservados
</div>

</footer>

<!-- WHATSAPP -->

<a class="whatsapp" href="https://wa.me/51963694971?text=Hola,%20deseo%20realizar%20una%20consulta%20legal">
<i class="fab fa-whatsapp"></i>
</a>

<!-- CHATBOT -->

<div class="chatbot-toggle" onclick="toggleChatbot()">
<i class="fas fa-comments"></i>
</div>

<div class="chatbot-window" id="chatbotWindow">

<div class="chatbot-header">

<div>
<h3>Asistente Legal</h3>
<small>● En línea</small>
</div>

<div style="cursor:pointer;font-size:24px;" onclick="cerrarChatbot()">
×
</div>

</div>

<div class="chatbot-body" id="chatArea"></div>

<form class="chatbot-form" onsubmit="enviarMensaje(event)">

<input
type="text"
id="mensajeUsuario"
placeholder="Escriba su consulta..."
required
>

<button type="submit">
<i class="fas fa-paper-plane"></i>
</button>

</form>

</div>

<!-- JAVASCRIPT -->

<script>

/* LOADER */

window.addEventListener("load", () => {

const loader = document.getElementById("loader");

loader.style.opacity = "0";

setTimeout(() => {
loader.style.display = "none";
},500);

});

/* HEADER */

const header = document.getElementById("header");

window.addEventListener("scroll", () => {

if(window.scrollY > 50){
header.classList.add("scrolled");
}else{
header.classList.remove("scrolled");
}

});

/* MENU MOBILE */

const menu = document.getElementById("menu");
const menuToggle = document.getElementById("menuToggle");

menuToggle.addEventListener("click", () => {
menu.classList.toggle("active");
});

/* CONTADORES */

const counters = document.querySelectorAll(".contador");

counters.forEach(counter => {

const updateCounter = () => {

const target = +counter.getAttribute("data-target");
const current = +counter.innerText;

const increment = target / 80;

if(current < target){

counter.innerText = `${Math.ceil(current + increment)}`;

setTimeout(updateCounter,20);

}else{

counter.innerText = target;

}

};

updateCounter();

});

/* CHATBOT */

function mensajeInicial(){

return `
<div class="bot-msg">
Hola 👋 Bienvenido a EVL Abogados.<br><br>

Soy su asistente legal virtual.<br><br>

Puede consultar sobre:<br><br>

• Derecho Penal<br>
• Derecho Civil<br>
• Derecho Laboral<br>
• Herencias<br>
• Contratos<br>
• Demandas<br>
• Horarios<br>
• Ubicación<br>
• Honorarios
</div>
`;

}

function toggleChatbot(){

const box = document.getElementById("chatbotWindow");
const area = document.getElementById("chatArea");

if(box.style.display === "block"){

cerrarChatbot();

}else{

box.style.display = "block";

if(area.innerHTML.trim() === ""){
area.innerHTML = mensajeInicial();
}

}

}

function cerrarChatbot(){

document.getElementById("chatbotWindow").style.display = "none";

}

function enviarMensaje(e){

e.preventDefault();

const input = document.getElementById("mensajeUsuario");
const area = document.getElementById("chatArea");

let mensaje = input.value.trim();

if(mensaje === "") return;

area.innerHTML += `
<div class="user-msg">
${mensaje}
</div>
`;

let texto = mensaje.toLowerCase();
let respuesta = "";

if(
texto.includes("divorcio") ||
texto.includes("familia") ||
texto.includes("alimentos")
){

respuesta = "Brindamos asesoría especializada en divorcios, alimentos, tenencia y procesos familiares.";

}

else if(
texto.includes("penal") ||
texto.includes("denuncia") ||
texto.includes("fiscalia")
){

respuesta = "Contamos con defensa penal estratégica y representación jurídica profesional.";

}

else if(
texto.includes("contrato")
){

respuesta = "Elaboramos y revisamos contratos civiles, laborales y comerciales.";

}

else if(
texto.includes("horario")
){

respuesta = "Atendemos de lunes a viernes de 8:00 AM a 6:00 PM.";

}

else if(
texto.includes("ubicacion") ||
texto.includes("direccion")
){

respuesta = "Nos ubicamos en Jr. Pedro Puelles 507 - Huánuco.";

}

else{

respuesta = "Gracias por comunicarse con EVL Abogados. Podemos orientarlo mejor mediante WhatsApp o una consulta personalizada.";

}

setTimeout(() => {

area.innerHTML += `
<div class="bot-msg">
${respuesta}
</div>
`;

area.scrollTop = area.scrollHeight;

},500);

input.value = "";

}

</script>

</body>
</html>