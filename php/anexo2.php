<?php 

$valorRBAs = (float) str_replace(',', '.', $_POST['rba']);
$valorFaturamentoMensal = (float) str_replace(',', '.', $_POST['faturamento-mensal']);



if ($valorRBAs <= 180000) {
    $deducao = 0;
    $valorAliquotaNominal = 4.50;
} elseif ($valorRBAs > 180000 && $valorRBAs <= 360000) {
    $deducao = 5940;
    $valorAliquotaNominal = 7.80;
} elseif ($valorRBAs > 360000 && $valorRBAs <= 720000) {
    $deducao = 13860;
    $valorAliquotaNominal = 10;
} elseif ($valorRBAs > 720000 && $valorRBAs <= 1800000) {
    $deducao = 22500;
    $valorAliquotaNominal = 11.20;
} elseif ($valorRBAs > 1800000 && $valorRBAs <= 3600000) {
    $deducao = 87300;
    $valorAliquotaNominal = 14.70;
} elseif ($valorRBAs > 3600000 && $valorRBAs <= 4800000) {
    $deducao = 7200000;
    $valorAliquotaNominal = 30.00;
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