<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/style.css">
    <link rel="stylesheet" href="./src/reset.css">
    <title>Document</title>
</head>
<body>
    <div class="resultado">
        <b>
            <?php
                $peso = $_GET['peso']?? "";
                $altura= $_GET['altura']?? '';

                $imc = "";
            
                $faixa = "";

                if ($peso && $altura && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        if ($imc < 18.5) {
            $faixa = "Você está abaixo do peso";
        } elseif ($imc < 25) {
            $faixa = "Você está no peso ideal";
        } elseif ($imc < 30) {
            $faixa = "Você está acima do peso";
        } else {
            $faixa = "Obesidade";
        }
        echo "Seu IMC é: " . number_format($imc, 2) . "<br>$faixa";
    }
               
            ?>
        </b>
    </div>
    <main class="container">
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <label for="peso">peso</label>
            <input type="number" name="peso" id="peso" step="0.01"  required="<?=$peso?>">
            <br>
            <label for="altura">altura</label>
            <input type="number" name="altura" id="altura" step="0.01" required="<?=$altura?>">
            <br>
            <input type="submit" value="calcular, imc">
        </form>
    </main>
    
</body>
</html>