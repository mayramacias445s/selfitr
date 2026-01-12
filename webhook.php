<?php
// webhook.php
$discord_webhook_url = "https://discord.com/api/webhooks/1457978328765173821/B-FE41gHhAwaWc9cdXYDGr0eVYmmooXRh1CntS3SxzJmuGSnS9VaYRONudAQ0LiETjzR";

// Función para enviar mensajes a Discord
function sendToDiscord($message) {
    global $discord_webhook_url;
    
    $data = array("content" => $message);
    $options = array(
        'http' => array(
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data)
        )
    );
    $context = stream_context_create($options);
    $result = file_get_contents($discord_webhook_url, false, $context);
    return $result !== false;
}

// Manejar solicitudes POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['content'])) {
        if (sendToDiscord($data['content'])) {
            echo json_encode(array("success" => true));
        } else {
            echo json_encode(array("success" => false, "error" => "Error sending to Discord"));
        }
    } else {
        echo json_encode(array("success" => false, "error" => "No content provided"));
    }
}
?>