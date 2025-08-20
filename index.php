<?php
// Função de soma
function soma($a, $b) {
    return $a + $b;
}

// Função de subtração
function subtracao($a, $b) {
    return $a - $b;
}

// Função de multiplicação
function multiplicacao($a, $b) {
    return $a * $b;
}

// Função de divisão
function divisao($a, $b) {
    if ($b == 0) {
        return "Erro: divisão por zero não é permitida!";
    }
    return $a / $b;
}

// --- Programa principal ---

// Variáveis de entrada
$numero1 = 10;
$numero2 = 0;
$operacao = 4; // 1 = soma, 2 = subtração, 3 = multiplicação, 4 = divisão

$resultado = null;

switch ($operacao) {
    case 1:
        $resultado = soma($numero1, $numero2);
        break;
    case 2:
        $resultado = subtracao($numero1, $numero2);
        break;
    case 3:
        $resultado = multiplicacao($numero1, $numero2);
        break;
    case 4:
        $resultado = divisao($numero1, $numero2);
        break;
    default:
        $resultado = "Operação inválida!";
}

// Exibe o resultado
echo "Resultado: " . $resultado;
