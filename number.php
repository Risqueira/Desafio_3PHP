<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    //1. number_format()
//Formata um número com milhares separados e casas decimais.
//É excelente para exibir preços ou valores monetários.
    
    //Parâmetros: (numero, [casas_decimais], [separador_decimal],[separador_milhar])
    $preco = 1250.75;

    // Formato brasileiro (2 casas, vírgula decimal, ponto milhar)
    echo number_format($preco, 2, ',', '.'); //Saída: 1.250,75
    
    //formato simples (sem casas decimais, sem separadores)
    echo number_format($preco);
    //Saída: 1,251 (arredonda)
    
    //2. round()
//Arredonda um número de ponto flutuante (float) para o inteiro mais próximo.
    
    echo round(3.2); //Saída: 3
    echo round(3.8); //Saída: 4
    echo round(5.4256, 2); //Saída: 5.43 (arredonda para 2 casas decimais)
    
    //3. ceil()
//Arredonda um número para cima (teto), para o próximo inteiro.
    
    echo ceil(3.2); //Saída: 4
    echo ceil(2.3); //saida: 3
    
    //4. floor()
//Arredonda um número para baixo (piso), para o inteiro anterior.
    
    echo floor(7.7); //saida 7
    echo floor(6.7); //saida 6
    
    //5. abs()
//Retorna o valor absoluto (módulo) de um número. 
//Basicamente, remove o sinal negativo
    
    $diferenca = 5 - 10; // resultado -5
    echo abs($diferenca); // saida 5
    
    //6. rand() ou mt_rand()
//Gera um número inteiro aleatório. mt_rand() é considerado mais rápido
//e "mais aleatório", sendo geralmente preferido.
    
    //Parâmetros: (min, max)
// Gera um número aleatório entre 1 e 7
    echo mt_rand(1, 7);
    // Saída: (um número aleatório, ex: 7)
    
    //7. max()
//Retorna o maior valor de uma lista de argumentos ou de um array.
    
    echo max(75656, 15, 1, 56); //saida: 75656
    
    $notas = [1.4, 7.0, 7.7];
    echo max($notas); // saida 7.7
    
    //8. min()
//Retorna o menor valor de uma lista de argumentos ou de um array.
    
    echo min(7, 9, 1, 0987); // saida: 1
    
    $preco = [5.99, 43.79, 1.99];
    echo min($preco); // saída 1.99
    
    //9. pow()
//Calcula uma potência (exponenciação). Retorna a base elevada ao expoente.
    
    //Parâmetros: (base, expoente)
    
    //numero 7 elevado à potência 3 (7 * 7 * 7)
    echo pow(7, 3); // saida 343
    
    // 10. sqrt()
    //Calcula a raiz quadrada de um número.
    
    echo sqrt(4);
    //saida 2
    
    echo sqrt(81);
    //saida 9
    
    ?>

</body>

</html>