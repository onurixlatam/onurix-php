<?php
// Ejecutar: composer require guzzlehttp/guzzle:*
require'vendor/autoload.php';

$headers=array(
'Accept'=>'application/json',
);

$client= new \GuzzleHttp\Client();

// Define los parametros de la consulta.
$query = array(
     "client"=>"AQUI_SU_CLIENT",
     "key"=>"AQUI_SU_KEY",
     // El primer "id" de la respuesta del envio. No es el "id" que esta dentro de "data".
     "id"=>"AQUI_ID_DEL_ENVIO",
     // Mensajes por pagina, maximo 100.
     "limit"=>50,
     );

try{
do{
$response=$client->request('GET','https://www.onurix.com/api/v1/messages-state',array(
'headers'=>$headers,
'query'=>$query,
)
);
$result=json_decode($response->getBody()->getContents(),true);
print_r($result['messages']);
$query['page']=$result['next_page'];
// Una pagina puede llegar vacia: solo next_page en null indica que no hay mas mensajes.
}while($result['next_page']!==null);
}
catch(\GuzzleHttp\Exception\BadResponseException $e){
// Manejar excepciones o errores de API
print_r($e->getMessage());
}
