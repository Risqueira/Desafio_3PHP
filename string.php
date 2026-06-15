<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <?php
    //1. strlen()
    //Conta o número de caracteres em uma string.

    $texto = "Olá, mundo!";
    echo "O comprimento da string é: " . strlen($texto); //Saída:11

    //2. str_replace()
    //Parâmetros: (o_que_procurar, pelo_que_substituir, onde_procurar)

    $frase = "Eu gosto de bergamota.";
    $nova_frase = str_replace("bergamota", "laranjas", $frase);
    echo $nova_frase; //Saida: Eu gosto de laranjas.

    //3. substr()
    //Parâmetros: (string, inicio, [comprimento])

    $email = "henrique@example.com";
    $dominio = substr($email, 8); //Pega tudo a partir do índice 8
    echo $dominio; //saida: example.com

    $usuario = substr($email, 0, 7); //Pega os primeiros 7 caracteres apartie do indice 0
    echo $usuario; //Saida: henrique

    //4. strtolower()
    //Converte uma string para letras minúsculas.

    $texto = "TESTANDO TESTANDO TESTANDO";
    echo strtolower($texto); //Saída: teste teste testando

    //5. strtoupper()
    //Converte uma string para letras maiúsculas.

    $texto = "teste teste teste";
    echo strtoupper($texto); //Saída: TESTE TESTE TESTANDO

    //6. ucfirst()
    //Converte o primeiro caractere de uma string para maiúsculo.

    $nome = "henrique";
    echo ucfirst($nome); //Saída: Henrique

    //7. trim()
    //Remove espaços em branco do início e do fim de uma string.

    $entrada = "    BOM DIA NIGHT CITY        ";
    $limpo = trim($entrada);
    echo $limpo;
    //Saída: "BOM DIA NIGHT CITY"

    //8. explode()
    //Divide uma string em um array, usando um delimitador.

    //Parâmetros: (delimitador, string)
    $data = "07-07-2006";
    $partes = explode("-", $data);
    //$partes agora é um array: ["07", "07", "2006"]
    echo $partes[0]; //dia
    //saida 7

    //9. implode() (ou join())
    //Junta os elementos de um array em uma única string, usando um &quot;separador&quot;.

    //Parâmetros: (separador, array)
    $array = ["bergamota", "abacaxi", "uva"];
    $lista_compras = implode(", ", $array);
    echo $lista_compras;
    //saida: bergamota, abacaxi, uva

    //10. strpos()
    //Encontra a posição da primeira ocorrência de uma substring em uma string.
    //É muito usado para verificar se um texto contém outro.

    //Nota: Esta função retorna a posição (índice) ou false se não encontrar.
    //É importante usar a comparação !== false (diferente) ou === false (igual).

    $frase = "O ladrao subiu a torre";
    $posicao = strpos($frase, "ladrao");

    if ($posicao !== false) {
        echo "A palavra 'ladrao' foi encontrada na posição: " . $posicao;
    } else {
        echo "A palavra 'ladrao' não foi encontrada.";
    }
    //saida: A palavra 'ladrao' foi encontrada na posição: 2

    //11. sprintf()
    //Retorna uma string formatada, substituindo &quot;coringas&quot;
    // (como %s para string, %d paranúmero) por variáveis.

    $nome = "Henrique";
    $idade = 19;
    $texto = sprintf("Meu nome é %s e tenho %d anos.", $nome, $idade);
    echo $texto //Saida: O nome é Henrique e tenho 19 anos.

    ?>
</body>

</html>