<?php
// Ejecutar: composer require guzzlehttp/guzzle:*
require 'vendor/autoload.php';

$clientId = "AQUI_SU_CLIENT_ID";
$key = "AQUI_SU_SECRET_KEY";
$phoneSenderId = "AQUI_EL_ID_DEL_NUMERO_DE_TELEFONO_REMITENTE";
$from_phone_meta_id = "AQUI_EL_META_ID_DEL_TELEFONO";
$phone = "AQUI_EL_TELEFONO_DESTINO";
$message = "AQUI_EL_MENSAJE";

$client = new \GuzzleHttp\Client();

$body = [
    "from_phone_meta_id" => $from_phone_meta_id,
    "phone" => $phone,
    "message" => [
        "type" => "text",
        "value" => $message
    ]
];

// Para enviar un archivo, quite los comentarios de este bloque. Tipos: "image", "document", "video" o "audio".
// $body["message"] = [
//     "type" => "document",
//     "value" => [
//         "link" => "AQUI_URL_HTTPS_PUBLICA_DEL_ARCHIVO", // O "meta_media_id" con el ID de un archivo ya subido a Meta, nunca ambos
//         "filename" => "AQUI_NOMBRE_DEL_ARCHIVO.pdf", // Solo para "document", donde es obligatorio
//         "caption" => "AQUI_TEXTO_QUE_ACOMPANA_AL_ARCHIVO" // Opcional, hasta 1024 caracteres. No aplica a "audio"
//     ]
// ];

$response = $client->post("https://www.onurix.com/api/v1/whatsapp/send/no-template?key=$key&client=$clientId&phone-sender-id=$phoneSenderId", [
    'headers' => ['Content-Type' => 'application/json'],
    'body' => json_encode($body)
]);

echo $response->getBody()->getContents();
