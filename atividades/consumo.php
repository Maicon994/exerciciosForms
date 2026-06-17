<?php
$distancia = $combustivel = "";
$consumo = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $distancia_str = str_replace(',', '.', trim($_POST['distancia'] ?? ''));
    $combustivel_str = str_replace(',', '.', trim($_POST['combustivel'] ?? ''));

    $distancia_valida = filter_var($distancia_str, FILTER_VALIDATE_FLOAT);
    $combustivel_valido = filter_var($combustivel_str, FILTER_VALIDATE_FLOAT);

    if ($distancia_valida === false || $distancia_valida <= 0) {
        $erros[] = "A distância percorrida deve ser maior que zero.";
        $distancia = htmlspecialchars($_POST['distancia']);
    } else { $distancia = $distancia_valida; }

    if ($combustivel_valido === false || $combustivel_valido <= 0) {
        $erros[] = "O combustível gasto deve ser maior que zero.";
        $combustivel = htmlspecialchars($_POST['combustivel']);
    } else { $combustivel = $combustivel_valido; }

    if (count($erros) == 0) {
        $consumo = $distancia / $combustivel;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consumo de Combustível</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background: #ffe8e8; padding: 10px; margin-bottom: 10px; }
        .resultado { background: #f4f4f4; padding: 10px; border-left: 5px solid #333; }
        div { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Consumo Médio de Combustível</h2>
    <?php
    if (count($erros) > 0) {
        foreach ($erros as $erro) { echo "<div class='erro'>$erro</div>"; }
    }
    if ($consumo !== null) {
        echo "<div class='resultado'>O consumo médio do veículo é de: <strong>" . number_format($consumo, 2, ',', '.') . " Km/L</strong></div><br>";
    }
    ?>
    <form method="post">
        <div>
            <label>Distância percorrida (Km):</label><br>
            <input type="text" name="distancia" value="<?= htmlspecialchars($distancia) ?>">
        </div>
        <div>
            <label>Combustível gasto (Litros):</label><br>
            <input type="text" name="combustivel" value="<?= htmlspecialchars($combustivel) ?>">
        </div>
        <input type="submit" value="Calcular Consumo">
    </form>
</body>
</html>