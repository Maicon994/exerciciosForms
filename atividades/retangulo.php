<?php
$base = $altura = "";
$area = $perimetro = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base_str = str_replace(',', '.', trim($_POST['base'] ?? ''));
    $altura_str = str_replace(',', '.', trim($_POST['altura'] ?? ''));

    $base_valida = filter_var($base_str, FILTER_VALIDATE_FLOAT);
    $altura_valida = filter_var($altura_str, FILTER_VALIDATE_FLOAT);

    if ($base_valida === false || $base_valida <= 0) {
        $erros[] = "A base deve ser um número maior que zero.";
        $base = htmlspecialchars($_POST['base']);
    } else { $base = $base_valida; }

    if ($altura_valida === false || $altura_valida <= 0) {
        $erros[] = "A altura deve ser um número maior que zero.";
        $altura = htmlspecialchars($_POST['altura']);
    } else { $altura = $altura_valida; }

    if (count($erros) == 0) {
        $area = $base * $altura;
        $perimetro = 2 * ($base + $altura);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Retângulo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background: #ffe8e8; padding: 10px; margin-bottom: 10px; }
        .resultado { background: #e8f0ff; padding: 10px; border: 1px solid #0056b3; }
        div { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Área e Perímetro do Retângulo</h2>
    <?php
    if (count($erros) > 0) {
        foreach ($erros as $erro) { echo "<div class='erro'>$erro</div>"; }
    }
    if ($area !== null) {
        echo "<div class='resultado'>";
        echo "Área: <strong>" . number_format($area, 2, ',', '.') . " m²</strong><br>";
        echo "Perímetro: <strong>" . number_format($perimetro, 2, ',', '.') . " m</strong>";
        echo "</div><br>";
    }
    ?>
    <form method="post">
        <div>
            <label>Base (metros):</label><br>
            <input type="text" name="base" value="<?= htmlspecialchars($base) ?>">
        </div>
        <div>
            <label>Altura (metros):</label><br>
            <input type="text" name="altura" value="<?= htmlspecialchars($altura) ?>">
        </div>
        <input type="submit" value="Calcular">
    </form>
</body>
</html>