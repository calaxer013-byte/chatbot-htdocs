<?php

header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pregunta_original = trim($_POST['pregunta'] ?? '');

    if (empty($pregunta_original)) {
        exit("Por favor escriba una consulta válida.");
    }

    /* =========================================
       NORMALIZAR TEXTO
    ========================================= */

    $pregunta = mb_strtolower($pregunta_original, 'UTF-8');

    /* =========================================
       ELIMINAR TILDES
    ========================================= */

    $pregunta = str_replace(
        ['á','é','í','ó','ú'],
        ['a','e','i','o','u'],
        $pregunta
    );

    /* =========================================
       RESPUESTA POR DEFECTO
    ========================================= */

    $respuesta = "
    ❓ <strong>No encontramos una respuesta exacta.</strong><br><br>

    Puede consultar sobre:<br><br>

    • Demandas<br>
    • Divorcios<br>
    • Derecho Penal<br>
    • Derecho Laboral<br>
    • Contratos<br>
    • Herencias<br><br>

    También puede escribir palabras más específicas como:<br>
    <em>demanda laboral</em>, <em>divorcio</em>,
    <em>denuncia penal</em>, <em>herencia</em>, etc.
    ";

    /* =========================================
       FUNCIÓN DE BÚSQUEDA INTELIGENTE
    ========================================= */

    function contiene($texto, $palabras)
    {
        foreach ($palabras as $palabra) {

            if (
                mb_strpos($texto, $palabra) !== false
            ) {
                return true;
            }

            similar_text($texto, $palabra, $porcentaje);

            if ($porcentaje >= 70) {
                return true;
            }
        }

        return false;
    }

    /* =========================================
       DEMANDAS
    ========================================= */

    if (contiene($pregunta, [
        'demanda',
        'demandas',
        'juicio',
        'proceso judicial',
        'denunciar',
        'denuncia judicial'
    ])) {

        $respuesta = "
        ⚖️ <strong>Demandas y Procesos Judiciales</strong><br><br>

        Podemos representarlo en:<br><br>

        • Demandas civiles<br>
        • Demandas laborales<br>
        • Demandas familiares<br>
        • Procesos judiciales<br>
        • Juicios penales<br><br>

        <strong>Requisitos principales:</strong><br>

        • DNI del demandante<br>
        • Pruebas documentales<br>
        • Contratos o evidencias<br>
        • Datos de la otra parte<br>
        • Resumen detallado del caso<br>
        • Capturas, fotos o mensajes (si existen)
        ";
    }

    /* =========================================
       DERECHO PENAL
    ========================================= */

    elseif (contiene($pregunta, [
        'penal',
        'fiscalia',
        'denuncia',
        'investigacion',
        'audiencia',
        'delito',
        'preso',
        'detenido'
    ])) {

        $respuesta = "
        🚨 <strong>Derecho Penal</strong><br><br>

        Brindamos defensa estratégica en:<br><br>

        • Denuncias penales<br>
        • Investigaciones fiscales<br>
        • Audiencias judiciales<br>
        • Defensa en comisarías<br>
        • Procesos penales complejos<br><br>

        <strong>Requisitos:</strong><br>

        • DNI<br>
        • Denuncia o citación fiscal<br>
        • Notificaciones judiciales<br>
        • Pruebas disponibles<br>
        • Relato detallado del caso<br>
        • Videos, fotos o audios (si existen)
        ";
    }

    /* =========================================
       DERECHO DE FAMILIA
    ========================================= */

    elseif (contiene($pregunta, [
        'divorcio',
        'separacion',
        'alimentos',
        'tenencia',
        'visitas',
        'familia',
        'patria potestad',
        'hijos'
    ])) {

        $respuesta = "
        👨‍⚖️ <strong>Derecho de Familia</strong><br><br>

        Asesoría especializada en:<br><br>

        • Divorcios<br>
        • Pensión de alimentos<br>
        • Tenencia de menores<br>
        • Régimen de visitas<br>
        • Patria potestad<br>
        • Procesos familiares<br><br>

        <strong>Requisitos:</strong><br>

        • DNI de ambas partes<br>
        • Partida de matrimonio<br>
        • Partida de nacimiento de hijos<br>
        • Dirección actual<br>
        • Pruebas del caso<br>
        • Documentos de bienes (si existen)
        ";
    }

    /* =========================================
       CONTRATOS
    ========================================= */

    elseif (contiene($pregunta, [
        'contrato',
        'contratos',
        'acuerdo',
        'documento legal',
        'alquiler',
        'compraventa',
        'servicio',
        'firma'
    ])) {

        $respuesta = "
        📄 <strong>Contratos y Documentos Legales</strong><br><br>

        Elaboramos y revisamos:<br><br>

        • Contratos civiles<br>
        • Contratos comerciales<br>
        • Contratos laborales<br>
        • Alquileres<br>
        • Compraventas<br>
        • Prestación de servicios<br><br>

        <strong>Requisitos:</strong><br>

        • DNI de ambas partes<br>
        • Información del acuerdo<br>
        • Datos del bien o servicio<br>
        • Dirección legal<br>
        • Firmas de las partes<br>
        • Documentación de respaldo
        ";
    }

    /* =========================================
       HERENCIAS
    ========================================= */

    elseif (contiene($pregunta, [
        'herencia',
        'sucesion',
        'testamento',
        'bienes',
        'heredar',
        'fallecio'
    ])) {

        $respuesta = "
        🏛️ <strong>Herencias y Sucesiones</strong><br><br>

        Lo asesoramos en:<br><br>

        • Sucesión intestada<br>
        • Testamentos<br>
        • Partición de bienes<br>
        • Regularización patrimonial<br><br>

        <strong>Requisitos:</strong><br>

        • DNI del solicitante<br>
        • Acta de defunción<br>
        • Partidas de nacimiento<br>
        • Documentos de propiedad<br>
        • Información de bienes<br>
        • Datos de herederos
        ";
    }

    /* =========================================
       DERECHO LABORAL
    ========================================= */

    elseif (contiene($pregunta, [
        'despido',
        'laboral',
        'trabajo',
        'indemnizacion',
        'liquidacion',
        'beneficios',
        'empresa',
        'empleador'
    ])) {

        $respuesta = "
        💼 <strong>Derecho Laboral</strong><br><br>

        Asesoría especializada en:<br><br>

        • Despidos arbitrarios<br>
        • Beneficios laborales<br>
        • Liquidaciones<br>
        • Indemnizaciones<br>
        • Conflictos laborales<br><br>

        <strong>Requisitos:</strong><br>

        • DNI<br>
        • Contrato laboral<br>
        • Boletas de pago<br>
        • Carta de despido<br>
        • Evidencias del conflicto<br>
        • Conversaciones o correos (si existen)
        ";
    }

    /* =========================================
       HORARIOS
    ========================================= */

    elseif (contiene($pregunta, [
        'horario',
        'atencion',
        'atienden',
        'hora',
        'abren'
    ])) {

        $respuesta = "
        🕒 <strong>Horario de Atención</strong><br><br>

        Lunes a viernes:<br>
        8:00 AM — 6:00 PM<br><br>

        Sábados:<br>
        Atención previa cita programada.
        ";
    }

    /* =========================================
       UBICACIÓN
    ========================================= */

    elseif (contiene($pregunta, [
        'ubicacion',
        'direccion',
        'donde estan',
        'oficina',
        'local',
        'huanuco'
    ])) {

        $respuesta = "
        📍 <strong>Ubicación de la Oficina</strong><br><br>

        Jr. Pedro Puelles 507<br>
        Huánuco - Perú<br><br>

        También realizamos consultas virtuales.
        ";
    }

    /* =========================================
       COSTOS
    ========================================= */

    elseif (contiene($pregunta, [
        'precio',
        'costo',
        'honorarios',
        'cuanto cuesta',
        'pago'
    ])) {

        $respuesta = "
        💰 <strong>Honorarios Profesionales</strong><br><br>

        Los costos dependen de:<br><br>

        • Tipo de proceso<br>
        • Complejidad del caso<br>
        • Duración estimada<br>
        • Cantidad de audiencias<br><br>

        Podemos brindarle una evaluación inicial y cotización personalizada.
        ";
    }

    /* =========================================
       CITAS
    ========================================= */

    elseif (contiene($pregunta, [
        'cita',
        'consulta',
        'agendar',
        'reservar'
    ])) {

        $respuesta = "
        📅 <strong>Consultas y Citas</strong><br><br>

        Puede agendar una consulta legal personalizada mediante WhatsApp.<br><br>

        Recibirá atención rápida y directa por parte del abogado especialista.
        ";
    }

    /* =========================================
       CONTACTO
    ========================================= */

    elseif (contiene($pregunta, [
        'numero',
        'telefono',
        'celular',
        'whatsapp',
        'contacto',
        'llamar'
    ])) {

        $respuesta = "
        📲 <strong>Contacto Directo</strong><br><br>

        Puede comunicarse mediante WhatsApp para:<br><br>

        • Consultas rápidas<br>
        • Coordinación de citas<br>
        • Asesoría inmediata<br><br>

        Atención directa con el Dr. Eduardo Verastegui Lazarte.
        ";
    }

    echo $respuesta;
}

?>