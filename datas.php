<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    //1. new DateTime()
    //Cria um objeto DateTime. Pode ser usado para obter a data e hora atuais ou para
    // especificar uma data.
    
    //Data e hora atuais
    $agora = new DateTime();

    //// Uma data específica
    $natal = new DateTime('2006-07-07');

    //2. format() (Método de DateTime)
    //Formata o objeto DateTime em uma string legível.
    
    /*Caracteres comuns de formatação:
    o Y: Ano com 4 dígitos (ex: 2025)
    o m: Mês com 2 dígitos (01 a 12)
    o d: Dia do mês com 2 dígitos (01 a 31)
    o H: Hora no formato 24h (00 a 23)
    o i: Minutos (00 a 59)
    o s: Segundos (00 a 59) */

    $agora = new DateTime();
    
    // Formato Brasileiro
    echo $agora->format ('d/m/Y H:i:s');
    // Saída: 29/10/2025 20:14:15 (ou a hora atual)

    // Formato de Banco de Dados (ISO 8601)
    echo $agora->format('Y-m-d H:i:s');
    // Saída: 2025-10-29 20:14:15

    //3. modify() (Método de DateTime)
    //Altera a data do objeto DateTime (adiciona ou subtrai tempo).

    $hoje = new DateTime();
    echo "Hoje é" .  $hoje->format('d/m/Y') . "\n";

    // Adiciona 10 dias
    $hoje->modify('+10 days');
    echo "Daqui a 10 dias será:" . $hoje->format('d/m/Y') . "\n";
    
    // Subtrai 1 mês
    $hoje->modify('-1 month');
    echo "1 mês atrás era:" . $hoje->format('d/m/Y') . "\n";

    //4. diff() (Método de DateTime)
    //Calcula a diferença (intervalo) entre duas datas.

    $data_nascimento = new DateTime('2006-07-07');
    $hoje = new DateTime();

    $intervalo = $hoje->diff($data_nascimento);

    // O $intervalo é um objeto DateInterval
    echo "Você tem " . $intervalo->y . " anos.";
    // Saída: Você tem 19 anos.

    // Você também pode ver a diferença total em dias
    echo "Diferença total de dias: " . $intervalo->days;

    //5. DateTime::createFromFormat()
    //Cria um objeto DateTime a partir de uma string que não está em um formato padrão
    // (como uma data em formato brasileiro).

    $data_string = '07/07/2026';
    $formato = 'd/m/Y'; //Informa ao PHP como a string está formatada

    $data_obj = DateTime::createFromFormat ($formato, $data_string)
    // Saída: O ano é: 2026

    ?>

</body>

</html>