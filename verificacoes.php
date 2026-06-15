<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

<?php

    //11. is_numeric()
    //Verifica se uma variável é um número ou uma string numérica.

    var_dump(is_numeric(123)); // saida: bool (true)
    var_dump(is_numeric("123456790")); //saida bool (true)
    var_dump(is_numeric("meia")); //saida bool (false)

    //12. is_int() (ou is_integer())
    //Verifica se uma variável é um número inteiro.

    var_dump(is_int(675)); //Saída: bool(true)
    var_dump(is_int(675.23)); //Saída: bool(false)
    var_dump(is_int("77")); //Saída: bool(false) - É uma string!

    //13. is_float() (ou is_double())
    //Verifica se uma variável é um número de ponto flutuante (decimal).

    var_dump(is_int(675.23)); //Saída: bool(true)
    var_dump(is_int("77")); //Saída: bool(false)
?>

</body>

</html>