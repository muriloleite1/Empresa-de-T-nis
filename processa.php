<?php
$nome = $_POST['nome'];
$peso = $_POST['peso'];
$distancia = $_POST['distancia'];
$tipoProduto = $_POST['tipo_produto'];
$tipoEntrega = $_POST['tipo_entrega'];
$valorCompra = $_POST['valor_compra'];

$frete = 0;
$detalhes = "";
$prazo = "";

if ($valorCompra > 500) {
    $frete = 0;
    $detalhes .= "Frete grátis (compra acima de R$500)<br>";
    $prazo = "Prazo padrão";
} else {
    switch ($tipoEntrega) {

        case "economica":
            if ($peso <= 5) {
                $frete += 10;
                $detalhes .= "Base econômica até 5KG: R$10<br>";
            } else {
                $frete += 20;
                $detalhes .= "Base econômica acima de 5kg: R$20<br>";
            }

            if ($distancia > 100) {
                $frete += 10;
                $detalhes .= "Taxa distãncia >100km: +R$10<br>";
            }

            if ($distancia <= 5) {
                $prazo = "3 dias";
            } elseif ($distancia <= 200) {
                $prazo = "5 dias";
            } else {
                $prazo = "8 dias";
            }

            break;

        case "normal":
            if ($peso <= 5) {
                $frete += 20;
                $detalhes .= "Base até 5kg: R$20<br>";
            } elseif ($peso <= 10) {
                $frete += 35;
                $detalhes .= "Base até 10kg: R$35<br>";
            } else {
                $frete += 50;
                $detalhes .= "Base acima de 10kg: R$50<br>";
            }

            if ($distancia > 100) {
                $frete += 15;
                $detalhes .= "Taxa distância >100km: +R$15<br>";
            }

            if ($distancia <= 5) {
                $prazo = "2 dias";
            } elseif ($distancia <= 200) {
                $prazo = "4 dias";
            } else {
                $prazo = "6 dias";
            }

            break;

        case "expressa":
            $frete += 50;
            $detalhes .= "Base expressa: R$50<br>";

            if ($peso > 10) {
                $frete += 20;
                $detalhes .= "Peso >10kg: +R$20<br>";
            }

            if ($distancia > 100) {
                $frete += 20;
                $detalhes .= "Distância >100km: +R$20<br>";
            }

            if ($distancia <= 100) {
                $prazo = "1 dia";
            } else {
                $prazo = "2 dias";
            }

            break;

        case "retirada":
            $frete = 0;
            $detalhes .= "Retirada no Local: R$50<br>";
            $prazo = "Imediato";
            break;

        default:
            $detalhes .= "Tipo de entrega inválido<br>";
            break;
    }

    if ($distancia > 200) {
        $extraKm = $distancia - 200;
        $frete += $extraKm;
        $detalhes .= "KM extra ($extraKm km): =R$$extraKm<br>";
    }

    if ($tipoProduto == "fragil") {
        $frete += 15;
        $detalhes .= "Taxa produto frágil: +R$15<br>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Nota Fiscal</title>
</head>

<body style="font-family: Arial; background: #f4f4f4">

    <div style="width:500px; margin:40px auto; background:white; padding: 20px; border-radius:8px;">

        <h2 style="text-align:center;">Nota Fiscal</h2>

        <?php
        echo "<p><strong>Cliente:</strong> $nome</p>";
        echo "<p><strong>Peso:</strong> $peso</p>";
        echo "<p><strong>Distância:</strong> $distancia</p>";
        echo "<p><strong>Tipo de Produto:</strong> $tipoProduto</p>";
        echo "<p><strong>Tipo de Entrega:</strong> $tipoEntrega</p>";
        echo "<p><strong>Valor da Compra:</strong> $valorCompra</p>";

        echo "<hr>";

        echo "<h3> Cálculo do Frete: </h3>";
        echo $detalhes;

        echo "<hr>";

        echo "<p><strong>Prazo:</strong> $prazo</p>";
        echo "<h3 style= 'color:green;'>Frete Total: R$ " . number_format($frete, 2, ',', '.') . "</h3>";
        ?>

    </div>

</body>

</html>