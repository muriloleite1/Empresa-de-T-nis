<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Tênis - Frete</title>

    <style>
        body {
            font-family: Arial;
            background: #eaeaea;
        }

        .container {
            width: 400px;
            margin: 400px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: green;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input,
        select {
            width: 100%;
            padding: 6px;
            margin-top: 5px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Cálculo de Frete</h2>

        <?php
        // Exemplo de valor fixo de compra 
        $valorCompra = 450;
        ?>

        <p><strong>Valor da Compra:</strong> R$ <?php echo number_format($valorCompra, 2, ',', '.');
        ?></p>

        <form action="processa.php" method="POST">

            <label>Nome do Cliente:</label>
            <input type="text" name="nome" required>

            <label>Peso do Produto (KG):</label>
            <input type="number" name="peso" required>

            <label>Distância (KM):</label>
            <input type="number" name="distancia" required>

            <label>Tipo de Produto:</label>
            <select name="tipo_produto">
                <option value="normal">Normal</option>
                <option value="fragil">Frágil</option>
            </select>

            <label>Tipo de Entrega:</label>
            <select name="tipo_entrega">
                <option value="economica">Econômica</option>
                <option value="normal">Normal</option>
                <option value="expressa">Expressa</option>
                <option value="retirada">Retirada</option>
            </select>

            <!-- valor oculto -->
            <input type="hidden" name="valor_compra" value="<?php echo $valorCompra; ?>">

            <button type="submit">Calcular Frete</button>
        </form>
    </div>

</body>

</html>