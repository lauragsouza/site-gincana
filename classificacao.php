<?php
$turmas = [
    "9° ANO" => 0,
    "1° EM" => 0,
    "2° EM" => 0,
    "3° EM" => 0,
];

$arquivo = "dados.json";

// Carregar dados antigos
if (file_exists($arquivo)) {
    $dados = json_decode(file_get_contents($arquivo), true);

    if ($dados) {
        foreach ($dados as $jogo) {
            if ($jogo["vencedor"] == "Equipe 1") {
                $turmas[$jogo["equipe1"]] += 1;
            } else {
                $turmas[$jogo["equipe2"]] += 1;
            }
        }
    }
}

 
if (isset($_POST['vencedor'])) {
    $ganhador = $_POST['vencedor'];

    if (isset($turmas[$ganhador])) {
        $turmas[$ganhador] += 1;
    }
}

if (isset($_POST['vencedor'])) {

    $novoJogo = [
        "equipe1" => $_POST['equipe1'],
        "equipe2" => $_POST['equipe2'],
        "modalidade" => $_POST['modalidade'],
        "vencedor" => $_POST['vencedor']
    ];

    // Ler dados antigos
    $dados = [];
    if (file_exists($arquivo)) {
        $conteudo = file_get_contents($arquivo);
        $dados = json_decode($conteudo, true) ?? [];
    }

    // Adiciona novo jogo
    $dados[] = $novoJogo;

    
    $fp = fopen($arquivo, "w"); // abre para escrita
    fwrite($fp, json_encode($dados, JSON_PRETTY_PRINT));
    fclose($fp);
}

// Ordena ranking
arsort($turmas);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Classificação</title>
</head>

<body>
    <div class="container">

        <div class="card-form">

            <h2>Classificação</h2>

            <table>
                <tr>
                    <th>Posição</th>
                    <th>Turma</th>
                    <th>Pontos</th>
                </tr>

                <?php
                $posicao = 1;
                foreach ($turmas as $turma => $pontos) {
                    echo "<tr>
                        <td>$posicao</td>
                        <td>$turma</td>
                        <td>$pontos</td>
                    </tr>";
                    $posicao++;
                }
                ?>

            </table>
            <br>
            <a href="index.php">Voltar</a>

        </div>

    </div>
</body>

</html>