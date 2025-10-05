<?php
$url = "https://gamers-a1763.firebaseio.com/datos_programados.json";

$data = [
    "mensaje" => "Dato enviado desde PHP",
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
?>
