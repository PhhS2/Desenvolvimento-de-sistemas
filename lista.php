<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercícios Interativos PHP</title>
</head>
<body>
    <h1>Exercícios Interativos PHP</h1>

    <!-- ex1: Nome, idade e altura -->
    <h2>Ex1: Dados pessoais</h2>
    <form method="post">
        Nome: <input type="text" name="nome" required><br>
        Idade: <input type="number" name="idade" required><br>
        Altura: <input type="number" step="0.01" name="altura" required><br>
        <input type="submit" value="Enviar">
    </form>
    <?php
    if(isset($_POST['nome'])){
        $nome = $_POST['nome'];
        $idade = $_POST['idade'];
        $altura = $_POST['altura'];
        echo "Meu nome é $nome, tenho $idade anos e minha altura é $altura m.<br><br>";
    }
    ?>

    <!-- ex2: Operações com dois números -->
    <h2>Ex2: Operações matemáticas</h2>
    <form method="post">
        Número 1: <input type="number" name="n1" required><br>
        Número 2: <input type="number" name="n2" required><br>
        <input type="submit" value="Calcular">
    </form>
    <?php
    if(isset($_POST['n1'])){
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        echo "Soma: " . ($n1 + $n2) . "<br>";
        echo "Subtração: " . ($n1 - $n2) . "<br>";
        echo "Multiplicação: " . ($n1 * $n2) . "<br>";
        if($n2 != 0){
            echo "Divisão: " . ($n1 / $n2) . "<br><br>";
        } else {
            echo "Divisão: impossível dividir por zero<br><br>";
        }
    }
    ?>

    <!-- ex3: Celsius para Fahrenheit -->
    <h2>Ex3: Converter Celsius para Fahrenheit</h2>
    <form method="post">
        Temperatura em Celsius: <input type="number" step="0.1" name="celsius" required><br>
        <input type="submit" value="Converter">
    </form>
    <?php
    if(isset($_POST['celsius'])){
        $c = $_POST['celsius'];
        $f = ($c * 9/5) + 32;
        echo "$c °C é igual a $f °F<br><br>";
    }
    ?>



    <!-- ex4: Nome e sobrenome -->
    <h2>Ex4: Nome e Sobrenome</h2>
    <form method="post">
        Nome: <input type="text" name="nomeEx4" required><br>
        Sobrenome: <input type="text" name="sobrenomeEx4" required><br>
        <input type="submit" value="Enviar">
    </form>
    <?php
    if(isset($_POST['nomeEx4'])){
        $Nome = $_POST['nomeEx4'];
        $sobrenome = $_POST['sobrenomeEx4'];
        echo "Nome completo: $Nome $sobrenome<br><br>";
    }
    ?>

    <!-- ex5: Maior ou menor de idade -->
    <h2>Ex5: Maior ou menor de idade</h2>
    <form method="post">
        Idade: <input type="number" name="idadeEx5" required><br>
        <input type="submit" value="Verificar">
    </form>
    <?php
    if(isset($_POST['idadeEx5'])){
        $Idade = $_POST['idadeEx5'];
        if ($Idade >= 18) {
            echo "Maior de idade<br><br>";
        } else {
            echo "Menor de idade<br><br>";
        }
    }
    ?>

    <!-- ex6: Número positivo, negativo ou zero -->
    <h2>Ex6: Verificar se número é positivo, negativo ou zero</h2>
    <form method="post">
        Número: <input type="number" name="numeroEx6" required><br>
        <input type="submit" value="Verificar">
    </form>
    <?php
    if(isset($_POST['numeroEx6'])){
        $Numero = $_POST['numeroEx6'];
        if ($Numero > 0) {
            echo "O número $Numero é positivo<br><br>";
        } elseif ($Numero == 0) {
            echo "O número é igual a 0<br><br>";
        } else {
            echo "O número $Numero é negativo<br><br>";
        }
    }
    ?>

    <!-- ex7: Verificar se número é par ou ímpar -->
    <h2>Ex7: Número par ou ímpar</h2>
    <form method="post">
        Número: <input type="number" name="numeroEx7" required><br>
        <input type="submit" value="Verificar">
    </form>
    <?php
    if(isset($_POST['numeroEx7'])){
        $Number = $_POST['numeroEx7'];
        if ($Number % 2 == 0) {
            echo "O número $Number é Par<br><br>";
        } else {
            echo "O número $Number é Ímpar<br><br>";
        }
    }
    ?>

    <!-- ex8: Calculadora com operação escolhida -->
    <h2>Ex8: Calculadora Simples</h2>
    <form method="post">
        Número 1: <input type="number" name="num1" required><br>
        Número 2: <input type="number" name="num2" required><br>
        Operação:
        <select name="op">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br>
        <input type="submit" value="Calcular">
    </form>
    <?php
    if(isset($_POST['num1'])){
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $op = $_POST['op'];
        if($op == "+") echo "$num1 + $num2 = " . ($num1 + $num2) . "<br>";
        elseif($op == "-") echo "$num1 - $num2 = " . ($num1 - $num2) . "<br>";
        elseif($op == "*") echo "$num1 * $num2 = " . ($num1 * $num2) . "<br>";
        elseif($op == "/"){
            if($num2 != 0) echo "$num1 / $num2 = " . ($num1 / $num2) . "<br>";
            else echo "Divisão por zero não é permitida.<br>";
        }
    }
    ?>

    <!-- ex11: Tabuada -->
    <h2>Ex11: Tabuada</h2>
    <form method="post">
        Número da tabuada: <input type="number" name="tabuada" required><br>
        <input type="submit" value="Ver tabuada">
    </form>
    <?php
    if(isset($_POST['tabuada'])){
        $t = $_POST['tabuada'];
        echo "<h3>Tabuada do $t</h3>";
        for($i=1;$i<=10;$i++){
            echo "$t x $i = " . ($t*$i) . "<br>";
        }
    }
    ?>

    <!-- ex12: Soma de 1 a 100 -->
    <h2>Ex12: Soma de 1 a 100</h2>
    <?php
    $soma = 0;
    for($i=1;$i<=100;$i++){
        $soma += $i;
    }
    echo "A soma dos números de 1 a 100 é: $soma<br>";
    ?>
</body>
</html>