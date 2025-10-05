<?php
if (isset($_POST['hora'])) {
    $hora = $_POST['hora'];
    file_put_contents("hora_programada.json", json_encode(["hora" => $hora]));
    echo "Hora programada: $hora";
} else {
    echo "No se recibió la hora.";
}
?>
