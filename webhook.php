<?php
// Recibir la solicitud de MercadoPago
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Guardar en log para depuración
file_put_contents("log.txt", $input . PHP_EOL, FILE_APPEND);

// Verificar si hay datos válidos
if (!$data || !isset($data["data"]["id"])) {
    http_response_code(400);
    echo json_encode(["error" => "Datos inválidos"]);
    exit;
}

// ID del pago recibido
$payment_id = $data["data"]["id"];

// 🔹 Consultar detalles del pago en MercadoPago
$access_token = "TU_ACCESS_TOKEN";  // Reemplázalo con tu token real
$mp_url = "https://api.mercadopago.com/v1/payments/$payment_id?access_token=$access_token";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $mp_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Guardar respuesta en log para depuración
file_put_contents("log.txt", "MP Response: " . $response . PHP_EOL, FILE_APPEND);

// Decodificar la respuesta de MercadoPago
$payment_info = json_decode($response, true);

// 🔹 Verificar si el pago es válido y aprobado
if ($payment_info && isset($payment_info["status"]) && $payment_info["status"] == "approved") {
    // Datos a enviar a Firebase
    $firebase_data = [
        "ultimoId" => $payment_id,
        "monto" => $payment_info["transaction_amount"],
        "estado" => $payment_info["status"],
        "timestamp" => time()
    ];

    // 🔹 Enviar datos a Firebase en la subruta "/pagos"
    $firebase_url = "https://pagos-58644-default-rtdb.firebaseio.com/pagos.json";

    $ch = curl_init($firebase_url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($firebase_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    $firebase_response = curl_exec($ch);
    curl_close($ch);

    // Guardar en log la respuesta de Firebase
    file_put_contents("log.txt", "Firebase Response: " . $firebase_response . PHP_EOL, FILE_APPEND);

    // Responder a MercadoPago
    http_response_code(200);
    echo json_encode(["status" => "OK", "firebase" => json_decode($firebase_response, true)]);
} else {
    http_response_code(400);
    echo json_encode(["error" => "Pago no aprobado"]);
}
?>
