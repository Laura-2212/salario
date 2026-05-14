<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Salários</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $minimo = 1621.00;
        $salario = $_GET['salario'] ?? 0;
    ?>

    <div class="container">
        <h1>Analisador de Renda</h1>
        
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <span class="footer-info">Mínimo atual: R$ <?=number_format($minimo, 2, ",", ".")?></span>
            
            <div class="input-group">
                <input type="number" name="salario" step="0.01" placeholder="Digite seu salário" value="<?=$salario?>" required>
            </div>
            
            <button type="submit">Calcular Equivalência</button>
        </form>

        <?php if($salario > 0): 
            $total = (int)($salario / $minimo);
            $resto = $salario % $minimo;
        ?>
            <div class="result-area">
                <div class="result-item">
                    <span>Salário Informado:</span>
                    <span>R$ <?=number_format($salario, 2, ",", ".")?></span>
                </div>
                <div class="result-item">
                    <span>Qtd. de Salários:</span>
                    <span><?=$total?> unidades</span>
                </div>
                <div class="result-item">
                    <span>Diferença:</span>
                    <span>R$ <?=number_format($resto, 2, ",", ".")?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>