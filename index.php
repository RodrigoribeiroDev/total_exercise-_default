<?php
ini_set('display_errors', 1);
$caminho = __DIR__ . "/contas_a_pagar.csv";

$dados = [];

if (($handle = fopen($caminho, "r")) !== FALSE) {

    
    $header = fgetcsv($handle, 1000, ";");

    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
   
    $dados[] = [
            'dataven' => $data[3],
            'datapag' => $data[9],
            'numedoc' => $data[0],
            'codifor' => $data[1],
            'nomefor' => $data[13],
            'valorve' => $data[10],

        ];

    }

    fclose($handle);

    echo "<pre>";
    
    $dataHoje = date('Y-m-d');

    $totalValorve = 0;
    $totalAtraso = 0;
    $totalaVencer = 0;


foreach ($dados as $dado) {

    $dataven = $dado['dataven'];
    $datapag = trim($dado['datapag'] ?? null);
    $numedoc = $dado['numedoc'];
    $codifor = $dado['codifor'];
    $nomefor = $dado['nomefor'];

    
    $valorve = $dado['valorve'];
    $valorve = str_replace(',', '.', $valorve); 

    $valorve = (float)$valorve;
    $totalValorve += $valorve;


    if ($datapag != '\N') {
        continue;
    }


    if ($dataven < $dataHoje) {
        $totalAtraso += $valorve;
    } else if ($dataven > $dataHoje) {
        $totalaVencer += $valorve;
    }
}

echo "<pre>";
echo "Total do Valor: " . number_format($totalValorve, 2, ',', '.');
echo "<pre>";
echo "Valor total faltante: " . number_format($totalAtraso, 2, ',', '.');
echo "<pre>";
echo "Valor a vencer: " . number_format($totalaVencer, 2, ',', '.');
echo "<pre>";

if ($totalValorve > 0) {
    $taxaInadimplencia = ($totalAtraso / $totalValorve) * 100;
    echo "A taxa de inadimplência é: " . number_format($taxaInadimplencia, 2, ',', '.') . "%";
} else {
    echo "A taxa de inadimplência é: 0%";
}
}
?>
 