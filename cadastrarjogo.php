<?php
$turmas = ["9° ANO", "1° EM", "2° EM", "3° EM"];

$modalidades = [
    "VOLEIBOL",
    "PEBOLIM",
    "CABO DE GUERRA",
    "PENALIDADES",
    "TÊNIS DE MESA",
    "EMBAIXADINHA",
    "CAMPO MINADO",
    "LANCE LIVRE",
    "QUEIMADA"
];

$jogos = [];
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $equipe1 = $_POST["equipe1"];
    $equipe2 = $_POST["equipe2"];
    $modalidade = $_POST["modalidade"];
    $vencedor = $_POST["vencedor"];

    if ($equipe1 == $equipe2) {
        $mensagem = "As equipes não podem ser iguais!";
    } else {
        $jogos[] = [
            "equipe1" => $equipe1,
            "equipe2" => $equipe2,
            "modalidade" => $modalidade,
            "vencedor" => $vencedor
        ];

        $mensagem = "Jogo cadastrado com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Jogos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<header>
  <h1>Gincana SENAI</h1>
  <p></p><br>
  <nav style="max-width: 50%; margin:auto;">
    <a href="index.php">Início</a>
    <a href="classificacao.php">Classificação</a>
  </nav>
</header>

<section class="sobre">
    <h2>Cadastro de Jogos</h2>

    <form style="max-width: 50%; margin:auto;" method="POST" action="classificacao.php" class="form-jogo">

        <label>Equipe 1</label>
        <select name="equipe1" required>
            <?php foreach ($turmas as $turma) echo "<option>$turma</option>"; ?>
        </select>

        <label>Equipe 2</label>
        <select name="equipe2" required>
            <?php foreach ($turmas as $turma) echo "<option>$turma</option>"; ?>
        </select>

        <label>Modalidade</label>
        <select name="modalidade" required>
            <?php foreach ($modalidades as $modalidade) echo "<option>$modalidade</option>"; ?>
        </select>

        <label>Vencedor</label>
        <select name="vencedor" required>
            <?php foreach ($turmas as $turma) echo "<option>$turma</option>"; ?>
        </select>

        <button type="submit">Salvar Jogo</button>

        <?php if ($mensagem != "") echo "<p class='mensagem'>$mensagem</p>"; ?>
    </form>
</section>

<?php
$arquivo = 'dados.json';
$dados = [];
    if (file_exists($arquivo)) {
        $conteudo = file_get_contents($arquivo);
        $dados = json_decode($conteudo, true) ?? [];
    }
?>
<section class="sobre">
    <h2>Jogos Cadastrados</h2>

    <table>
        <tr>
            <th>Equipe 1</th>
            <th>Equipe 2</th>
            <th>Modalidade</th>
            <th>Vencedor</th>
        </tr>

        <?php
        foreach ($dados as $jogo) {
            echo "<tr>
                    <td>{$jogo['equipe1']}</td>
                    <td>{$jogo['equipe2']}</td>
                    <td>{$jogo['modalidade']}</td>
                    <td>{$jogo['vencedor']}</td>
                  </tr>";
        }
        ?>
    </table>
</section>

</body>
</html>