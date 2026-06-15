<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    //Funções Essenciais de Array em PHP
    
    //1. count() (ou sizeof())
    //Retorna o número de elementos em um array.
    
    $frutas = ["bergamota", "banana", "laranja"];
    echo count($frutas);
    //saida 3
    
    //2. array_push()
    //Adiciona um ou mais elementos ao final de um array.
    //(Nota: Muitos desenvolvedores preferem a sintaxe $array[] = $valor;
    // por ser ligeiramente mais rápida).
    
    $lista = ["lasanha", "hamburguer"];
    array_push($lista, "feijoada", "massa com salsicha");
    //$lista agora é: ["lasanha", "hamburguer", "feijoada", "massa com salsicha" ]
    print_r($lista);

    //3. array_pop()
    //Remove e retorna o último elemento de um array.
    
    $lista = ["lasanha", "hamburguer", "bolo"];
    $ultimo_item = array_pop($lista);

    echo $ultimo_item;
    //saida bolo
    //$lista agora é: ["lasanha", "hamburguer"]
    
    //4. array_shift()
    //Remove e retorna o primeiro elemento de um array.
    
    $lista = ["lasanha", "hamburguer", "bolo"];
    $primeiro_item = array_shift($lista);

    echo $primeiro_item;
    //saida lasanha
    //$lista agora é: ["hamburguer", "bolo"]
    
    //5. array_key_exists()
    //Verifica se uma chave (índice ou chave associativa) existe em um array.
    
    $config = [
        'usuario' => 'admin',
        'senha' >= '777'
    ];
    if (array_key_exists('usuario', $config)) {
        echo "A chave 'usuario' existe.";
    }
    //saida A chave'usuario' existe.
    
    //6. in_array()
    //Verifica se um valor existe em um array.
    
    $permissoes = ['atacar', 'defender', 'poupar'];

    if (in_array('atacar', $permissoes)) {
        echo "O NPC pode atacar";
    }
    //SAIDA: O NPC pode atacar.
    
    //7. array_merge()
    //Mescla (junta) dois ou mais arrays em um só.
    
    $array1 = ["Determinação", "Coragem"];
    $array2 = ["Paciencia", "Gentileza"];
    $resultado = array_merge($array1, $array2);
    //$resultado é: []"Determinação", "Coragem","Paciencia", "Gentileza"]
    print_r($resultado);

    //8. array_keys()
    //Retorna todas as chaves (índices) de um array.
    $inventario = [
        'Arma' => 'Espada',
        'Armadura' => 'Botas'
    ];
    $equipamentos = array_keys($inventario);
    //$equipamentos é: ["Arma","Armadura"]
    print_r($equipamentos);

    //9. array_values()
    //Retorna todos os valores de um array, reindexando as chaves numericamente.
    
    $inventario = [
        'Arma' => 'Espada',
        'Armadura' => 'Botas'
    ];
    $equipamentos = array_values($inventario);
    //$equipamentos é: ["Espada","Botas"]
    print_r($equipamentos);
    ?>

</body>

</html>