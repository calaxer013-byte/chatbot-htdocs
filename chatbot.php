<!-- =========================================
BOTÓN CHATBOT
========================================= -->

<div class="chatbot-btn" onclick="toggleChatbot()">
    <i class="fas fa-comments"></i>
</div>

<!-- =========================================
CHATBOT
========================================= -->

<div class="chatbot-box" id="chatbotBox">

    <!-- HEADER -->

    <div class="chatbot-header">

        <div class="chatbot-header-info">
            <strong>Asistente Legal</strong>

            <small>
                <span class="status-dot"></span>
                En línea
            </small>
        </div>

        <span class="chatbot-close" onclick="toggleChatbot()">
            ✕
        </span>

    </div>

    <!-- MENSAJES -->

    <div class="chatbot-messages" id="chatMessages">

        <div class="bot-message">

            Hola 👋 Bienvenido a <strong>EVL Abogados</strong>.<br><br>

            Estoy listo para ayudarle con consultas sobre:<br><br>

            • Derecho Penal<br>
            • Demandas<br>
            • Divorcios<br>
            • Herencias<br>
            • Contratos<br>
            • Derecho Laboral<br>
            • Horarios y ubicación

        </div>

    </div>

    <!-- FORM -->

    <form id="chatForm" autocomplete="off">

        <input
            type="text"
            id="userMessage"
            placeholder="Escriba su consulta..."
            required
        >

        <button type="submit">
            <i class="fas fa-paper-plane"></i>
        </button>

    </form>

</div>

<!-- =========================================
CSS
========================================= -->

<style>

/* =========================================
BOTÓN CHATBOT
========================================= */

.chatbot-btn{
position:fixed;
bottom:25px;
left:25px;
width:65px;
height:65px;
border-radius:50%;
background:#0a192f;
display:flex;
justify-content:center;
align-items:center;
color:white;
font-size:28px;
cursor:pointer;
z-index:99999;
box-shadow:0 10px 30px rgba(0,0,0,.25);
transition:.3s;
}

.chatbot-btn:hover{
transform:scale(1.08);
background:#132d4f;
}

/* =========================================
CAJA CHATBOT
========================================= */

.chatbot-box{
position:fixed;
left:25px;
bottom:105px;
width:390px;
max-width:95%;
height:600px;
background:white;
border-radius:22px;
overflow:hidden;
display:none;
flex-direction:column;
z-index:999999;
box-shadow:0 20px 60px rgba(0,0,0,.20);
animation:fadeUp .3s ease;
border:1px solid #e5e5e5;
}

/* =========================================
HEADER
========================================= */

.chatbot-header{
background:#0a192f;
padding:18px 20px;
display:flex;
justify-content:space-between;
align-items:center;
color:white;
}

.chatbot-header-info{
display:flex;
flex-direction:column;
gap:4px;
}

.chatbot-header strong{
font-size:16px;
}

.chatbot-header small{
display:flex;
align-items:center;
gap:6px;
color:#dcdcdc;
font-size:12px;
}

.status-dot{
width:8px;
height:8px;
background:#00ff66;
border-radius:50%;
display:inline-block;
}

.chatbot-close{
font-size:24px;
cursor:pointer;
transition:.3s;
}

.chatbot-close:hover{
transform:scale(1.1);
color:#d4af37;
}

/* =========================================
MENSAJES
========================================= */

.chatbot-messages{
flex:1;
padding:18px;
overflow-y:auto;
background:#f7f9fc;
display:flex;
flex-direction:column;
gap:14px;
scroll-behavior:smooth;
}

/* SCROLL */

.chatbot-messages::-webkit-scrollbar{
width:6px;
}

.chatbot-messages::-webkit-scrollbar-thumb{
background:#d4af37;
border-radius:10px;
}

/* MENSAJES */

.bot-message,
.user-message{
padding:14px 16px;
border-radius:16px;
font-size:14px;
line-height:1.7;
max-width:88%;
animation:fadeUp .25s ease;
word-wrap:break-word;
}

.bot-message{
background:#e9eef7;
color:#333;
align-self:flex-start;
border-bottom-left-radius:5px;
}

.user-message{
background:#d4af37;
color:white;
align-self:flex-end;
border-bottom-right-radius:5px;
}

/* =========================================
FORM
========================================= */

#chatForm{
display:flex;
align-items:center;
border-top:1px solid #eee;
background:white;
padding:10px;
gap:10px;
}

#chatForm input{
flex:1;
padding:15px;
border:none;
outline:none;
background:#f3f5f9;
border-radius:12px;
font-size:14px;
transition:.3s;
}

#chatForm input:focus{
background:#eef2f7;
}

#chatForm button{
width:52px;
height:52px;
border:none;
border-radius:12px;
background:#0a192f;
color:white;
font-size:18px;
cursor:pointer;
transition:.3s;
}

#chatForm button:hover{
background:#132d4f;
transform:scale(1.05);
}

/* =========================================
ANIMACIÓN
========================================= */

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* =========================================
RESPONSIVE
========================================= */

@media(max-width:600px){

.chatbot-box{
left:50%;
transform:translateX(-50%);
width:95%;
height:78vh;
bottom:90px;
border-radius:18px;
}

.chatbot-btn{
width:58px;
height:58px;
font-size:24px;
left:18px;
bottom:18px;
}

.bot-message,
.user-message{
font-size:13px;
max-width:94%;
}

#chatForm input{
padding:13px;
font-size:13px;
}

#chatForm button{
width:48px;
height:48px;
font-size:16px;
}

}

</style>

<!-- =========================================
JAVASCRIPT
========================================= -->

<script>

/* =========================================
ABRIR / CERRAR CHATBOT
========================================= */

function toggleChatbot(){

const chatbot = document.getElementById("chatbotBox");

if(chatbot.style.display === "flex"){
chatbot.style.display = "none";
}else{
chatbot.style.display = "flex";
}

}

/* =========================================
FORMULARIO
========================================= */

const form = document.getElementById("chatForm");

form.addEventListener("submit", function(e){

e.preventDefault();

const input = document.getElementById("userMessage");
const messages = document.getElementById("chatMessages");

const texto = input.value.trim();

if(texto === "") return;

/* MENSAJE USUARIO */

messages.innerHTML += `
<div class="user-message">
${texto}
</div>
`;

messages.scrollTop = messages.scrollHeight;

/* =========================================
CONSULTA A chatbot_respuesta.php
========================================= */

fetch("chatbot_respuesta.php", {

method: "POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body: "pregunta=" + encodeURIComponent(texto)

})

.then(response => response.text())

.then(data => {

setTimeout(() => {

messages.innerHTML += `
<div class="bot-message">
${data}
</div>
`;

messages.scrollTop = messages.scrollHeight;

},500);

})

.catch(error => {

messages.innerHTML += `
<div class="bot-message">
Ocurrió un error al procesar la consulta.
</div>
`;

});

/* LIMPIAR INPUT */

input.value = "";

});

</script>