<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if(!isset($_GET['pokemon'])||empty($_GET['pokemon'])){
     echo json_encode([
        'success' => false,
        'message' => 'Nenhum Pokémon foi informado'
        ]);
        exit;
}
$pokemon = strtolower($_GET['pokemon']);

$url = "https://pokeapi.co/api/v2/pokemon/{$pokemon}";
$response = @file_get_contents($url);


if($response == false){
    echo json_encode([
        'success' => false,
        'message' => 'Pokémon não encontrado'
    ]);
    exit;
}
$dados = json_decode($response, true);
echo json_encode([
    'success' => true,
    'nome' => ucfirst($dados['name']),
    'imagem' => $dados['sprites']['front_default'],
    'altura' => $dados['height'],
    'peso' => $dados['weight'],
    'tipo' => $dados['types'][0]['type']['name']
]);
?>