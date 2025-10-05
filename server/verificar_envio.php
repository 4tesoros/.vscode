<?php
date_default_timezone_set("America/Argentina/Buenos_Aires");

$horaActual = date("H:i");

// Cargar hora programada
$archivo = "hora_programada.json";
if (!file_exists($archivo)) {
    exit("No hay hora programada.");
}

$data = json_decode(file_get_contents($archivo), true);
$horaProgramada = $data["hora"] ?? "";

if ($horaActual === $horaProgramada) {
    // Enviar a Firebase
    $url = "https://gamers-a1763.firebaseio.com/datos_programados.json";

    $data = [
        "mensaje" => "Dato enviado automáticamente desde el cron PHP",
        "timestamp" => time()
    ];
    
    $options = [
        'http' => [
            'header'  => "Content-type: application/json",
            'method'  => 'POST',
            'content' => json_encode($data)
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === FALSE) {
        echo "Error al enviar a Firebase.";
    } else {
        echo "Enviado correctamente: $result";
    }
} else {
    echo "No es hora todavía. Ahora: $horaActual | Programada: $horaProgramada";
}
?>
