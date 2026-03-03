<?php
    $nome = "Ribieck";
    $idade = 20;
    $altura = 1.80;
    echo "meu nome e $nome minha idade e $idade e minha altura e $altura<br><br>";

    $n1 = 10;
    $n2 = 2;
    echo ($n1 + $n2) . "<br>";
    echo ($n1 - $n2) . "<br>";
    echo ($n1 * $n2) . "<br>";
    echo ($n1 / $n2) . "<br><br>";

    $Celcius = 25;
    $fahrenheit = ($Celcius * 9 / 5 ) + 32;
    echo "{$Celcius} celcius e igual a {$fahrenheit} F<br><br>";

    $Nome = "feldspato";
    $sobrenome = "nomai";
    echo "$Nome $sobrenome<br><br>";

    $Idade  = 17;
    if ($Idade > 18) {
        echo "maior de idade<br><br>";
    } else {
        echo "menor de idade<br><br>";
    } 

    $Numero = 14;
    if ($Numero > 0){
        echo "este numero e positivo<br><br>";
    } elseif ($Numero == 0) {
        echo "este numero e igual a 0<br><br>";
    } else {
        echo "este numero e negativo<br><br>";
    }

    $Number = 2;
    if ($Number % 2 == 0) {
        echo "O número $Number é Par<br><br>";
    } else {
        echo "O número $Number é Ímpar<br><br>";
    }

    $numero1 = 10;
    $numero2 = 5;
    $operacao = "+"; 

    if ($operacao == "+") {
        echo "resultado: " . ($numero1 + $numero2) . "<br><br>";
    } elseif ($operacao == "-") {
        echo "resultado: " . ($numero1 - $numero2) . "<br><br>";
    } elseif ($operacao == "*") {
        echo "resultado: " . ($numero1 * $numero2) . "<br><br>";
    } elseif ($operacao == "/") {
        if ($numero2 != 0) {
            echo "resultado: " . ($numero1 / $numero2) . "<br><br>";
        } else {
            echo "erro<br><br>";
        }
    } else {
        echo "nao pode<br><br>";
    }

    for ($x = 0; $x <= 10; $x++) {
        echo "o numero e: $x<br>";
    }

    echo "<br>";

    for ($y = 10; $y >= 0; $y--) {
        echo "o numero e: $y<br>";
    }

    $tabuada = 5;

    for ($l = 1; $l <=10; $l++) {
        $resultado = $tabuada * $l;
        echo "$tabuada x $l = $resultado <br>";
    }

    $soma = 0;

    for ($p = 1; $p <=100; $p++)
        $soma += $p ;
    echo "A soma dos números de 1 a 100 é: " . $soma;
?>