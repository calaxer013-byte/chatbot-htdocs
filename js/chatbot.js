function abrirChatbot() {
    document.getElementById("chatbotBox").style.display = "block";
}

function cerrarChatbot() {
    document.getElementById("chatbotBox").style.display = "none";
}

document.getElementById("formChatbot").addEventListener("submit", function(e) {
    e.preventDefault();

    let pregunta = document.getElementById("pregunta").value;
    let mensajes = document.getElementById("chatbotMensajes");

    mensajes.innerHTML += `<div class="user">${pregunta}</div>`;

    fetch("chatbot_respuesta.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "pregunta=" + encodeURIComponent(pregunta)
    })
    .then(response => response.text())
    .then(data => {
        mensajes.innerHTML += `<div class="bot">${data}</div>`;
        document.getElementById("pregunta").value = "";
        mensajes.scrollTop = mensajes.scrollHeight;
    });

    fetch("guardar_chatbot.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "pregunta=" + encodeURIComponent(pregunta)
    });
});