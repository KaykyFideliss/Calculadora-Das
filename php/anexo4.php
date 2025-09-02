<?php 

$valorRBAs = (float) str_replace(',', '.', $_POST['rba']);
$valorFaturamentoMensal = (float) str_replace(',', '.', $_POST['faturamento-mensal']);



if ($valorRBAs <= 180000) {
    $deducao = 0;
    $valorAliquotaNominal = 4.50;
} elseif ($valorRBAs > 180000 && $valorRBAs <= 360000) {
    $deducao = 8.100;
    $valorAliquotaNominal = 9.00;
} elseif ($valorRBAs > 360000 && $valorRBAs <= 720000) {
    $deducao = 12.420;
    $valorAliquotaNominal = 10.20;
} elseif ($valorRBAs > 720000 && $valorRBAs <= 1800000) {
    $deducao = 39.780;
    $valorAliquotaNominal = 14.00;
} elseif ($valorRBAs > 1800000 && $valorRBAs <= 3600000) {
    $deducao = 183.780;
    $valorAliquotaNominal = 22.00;
} elseif ($valorRBAs > 3600000 && $valorRBAs <= 4800000) {
    $deducao = 828.000;
    $valorAliquotaNominal = 33.00;
} else {
    echo "RBA fora do limite do Simples Nacional.";
    exit;
}

// Corrigindo variáveis e sintaxe
$valorAliquotaNominalDec = $valorAliquotaNominal / 100;
$aliquotaEfetiva = (($valorRBAs * $valorAliquotaNominalDec) - $deducao) / $valorRBAs;
$das = $aliquotaEfetiva * $valorFaturamentoMensal;

// Exibindo
echo "Alíquota Efetiva: " . number_format($aliquotaEfetiva * 100, 2, ',', '.') . "%<br>";
echo "Valor do DAS: R$ " . number_format($das, 2, ',', '.');



//MOSTRAR VALORES 
//echo $valorAliquotaNominal . "<br>";
//echo $valorRBAs . "<br>";
//echo $deducao . "<br>";
//echo $valorFaturamentoMensal . "<br>";

?>