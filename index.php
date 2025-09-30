<?php
<?php
function fatorial($n) {
    if ($n <= 1) return 1;
    return $n * fatorial($n - 1);
}

function calcularIMC($peso, $altura) {
    if ($peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        return round($imc, 1);
    }
    return null;
}

header('Content-Type: application/json');

if (isset($_GET['num'])) {
    $numero = (int)$_GET['num'];
    $resultado = fatorial($numero);
    echo json_encode([
        'numero_original' => $numero,
        'resultado_fatorial' => $resultado,
        'algoritmo' => 'recursividade'
    ]);
} elseif (isset($_GET['peso']) && isset($_GET['altura'])) {
    $peso = (float)$_GET['peso'];
    $altura = (float)$_GET['altura'];
    $imc = calcularIMC($peso, $altura);

    if ($imc !== null) {
        if ($imc < 18.5) {
            $cat = "Abaixo do peso";
            $msg = "Cuidado: pode indicar desnutrição.";
            $classe = "bad";
        } elseif ($imc < 25) {
            $cat = "Peso normal";
            $msg = "Parabéns! Mantenha hábitos saudáveis.";
            $classe = "ok";
        } elseif ($imc < 30) {
            $cat = "Sobrepeso";
            $msg = "Atenção: risco aumentado de doenças.";
            $classe = "warn";
        } elseif ($imc < 35) {
            $cat = "Obesidade Grau I";
            $msg = "Procure orientação para reduzir riscos.";
            $classe = "bad";
        } elseif ($imc < 40) {
            $cat = "Obesidade Grau II";
            $msg = "Risco alto: acompanhamento médico recomendado.";
            $classe = "bad";
        } else {
            $cat = "Obesidade Grau III";
            $msg = "Risco muito alto: atenção médica urgente.";
            $classe = "bad";
        }
        echo json_encode([
            'imc' => $imc,
            'categoria' => $cat,
            'conselho' => $msg,
            'classe' => $classe,
            'algoritmo' => 'imc'
        ]);
    } else {
        echo json_encode([
            'erro' => 'Valores inválidos para peso ou altura.'
        ]);
    }
} else {
    echo json_encode([
        'erro' => 'Parâmetros insuficientes.'
    ]);
}
?>