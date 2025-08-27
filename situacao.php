<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // PEga os dados
    $p1 = $_POST["p1"];
    $ai1 = $_POST["ai1"];
    $p2 = $_POST["p2"];
    $ai2 = $_POST["ai2"];
    $frequencia = $_POST["frequencia"];

    //média
    $media = (($p1 + $ai1) + ($p2 + $ai2)) / 2;
    $mediaFormatada = number_format($media, 2, ',', '.');

    // situação 
    if ($media >= 6 && $frequencia >= 75) {
        $situacao = "Aprovado";
    } elseif ($media >= 6 && $frequencia < 75) {
        $situacao = "Reprovado por frequência";
    } elseif ($media < 6 && $frequencia >= 75) {
        $situacao = "Reprovado por nota";
    } else {
        $situacao = "Reprovado por nota e frequência";
    }

    // Retorna pro html
    echo "<h2>Resultado Final</h2>";
    echo "Média final: <strong>{$mediaFormatada}</strong><br>";
    echo "Frequência: <strong>{$frequencia}%</strong><br>";
    echo "Situação: <strong>{$situacao}</strong>";
} else {
    echo "Acesso inválido.";
}
?>
