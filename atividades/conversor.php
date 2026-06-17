<?php
$reais = $cotacao = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reais_str = str_replace(',', '.', trim($_POST['reais'] ?? ''));
    $cotacao_str = str_replace(',', '.', trim($_POST['cotacao'] ?? ''));

    $reais_valido = filter_var($reais_str, FILTER_VALIDATE_FLOAT);
    $cotacao_valido = filter_var($cotacao_str, FILTER_VALIDATE_FLOAT);

    if ($reais_valido === false || $reais_valido < 0) {
        $erros[] = "Valor em Reais inválido.";
        $reais = htmlspecialchars($_POST['reais']);
    } else { $reais = $reais_valido; }

    if ($cotacao_valido === false || $cotacao_valido <= 0) {
        $erros[] = "Cotação do Dólar inválida (deve ser maior que zero).";
        $cotacao = htmlspecialchars($_POST['cotacao']);
    } else { $cotacao = $cotacao_valido; }

    if (count($erros) == 0) {
        $resultado = $reais / $cotacao;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Moedas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background: #ffe8e8; padding: 10px; margin-bottom: 10px; border: 1px solid red; }
        .resultado { color: green; background: #e8ffe8; padding: 10px; margin-bottom: 10px; border: 1px solid green; }
        div { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Conversor de Reais para Dólar</h2>
    <?php
    if (count($erros) > 0) {
        foreach ($erros as $erro) { echo "<div class='erro'>$erro</div>"; }
    }
    if ($resultado !== null) {
        echo "<div class='resultado'>R$ " . number_format($reais, 2, ',', '.') . " equivalem a US$ " . number_format($resultado, 2, ',', '.') . "</div>";
    }
    ?>
    <form method="post">
        <div>
            <label>Valor em R$:</label><br>
            <input type="text" name="reais" value="<?= htmlspecialchars($reais) ?>">
        </div>
        <div>
            <label>Cotação do Dólar (US$):</label><br>
            <input type="text" name="cotacao" value="<?= htmlspecialchars($cotacao) ?>">
        </div>
        <input type="submit" value="Converter">
    </form>
</body>
</html>