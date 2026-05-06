<?php

$pokemon = "";

if (isset($_GET["pokemon"])) {
    $pokemon = strtolower(trim($_GET["pokemon"]));
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado Pokémon</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="container">

        <h1>Resultado da Busca</h1>

        <?php

        if ($pokemon == "") {

            echo "<p class='erro'>Digite o nome de um Pokémon.</p>";

        } else {

            $url = "https://pokeapi.co/api/v2/pokemon/" . $pokemon;

            $resposta = @file_get_contents($url);

            if ($resposta === FALSE) {

                echo "<p class='erro'>Pokémon não encontrado.</p>";

            } else {

                $dados = json_decode($resposta, true);

                $nome = ucfirst($dados["name"]);

                $imagem = $dados["sprites"]["front_default"];

                $altura = $dados["height"];

                $peso = $dados["weight"];

                $tipo = ucfirst($dados["types"][0]["type"]["name"]);

                echo "

                <div class='pokemon-card'>

                    <div class='pokemon-imagem'>
                        <img src='$imagem' alt='$nome'>
                    </div>

                    <div class='pokemon-info'>

                        <h2>$nome</h2>

                        <p>
                            <strong>Tipo:</strong> $tipo
                        </p>

                        <p>
                            <strong>Altura:</strong> $altura
                        </p>

                        <p>
                            <strong>Peso:</strong> $peso
                        </p>

                    </div>

                </div>

                ";
            }
        }

        ?>

        <a href="index.html" class="btn-voltar">
            Voltar
        </a>

    </main>

</body>

</html>