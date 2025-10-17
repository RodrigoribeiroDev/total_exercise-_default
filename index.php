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
        $datapag = $dado['datapag'];
        $numedoc = $dado['numedoc'];
        $codifor = $dado['codifor'];
        $nomefor = $dado['nomefor'];
        $valorve = (double)$dado['valorve'];
        
        if($dataven < $dataHoje){
            $totalAtraso += $valorve;
        }
        else if($dataven > $dataHoje){
            $totalaVencer += $valorve;
        }

        $totalValorve += $valorve;

    }
    echo "<pre>";
    echo "Total do Valor: {$totalValorve}";
    echo "<pre>";
    echo "Valor total faltante: {$totalAtraso}";
    echo "<pre>";
    echo "Valor a vencer: {$totalaVencer}";
    echo "<pre>";

    $taxaInadimplencia = ($totalAtraso / $totalValorve) * 100;
    echo "A taxa de inadimplência é: " . $taxaInadimplencia;

}
/*


            echo "<pre>";
            echo "<br>";
            echo "<pre>";
            echo "<b>N DOCUMENTO</b> " . $numedoc;
            echo "<br>";
            echo "<b>CODIGO FORNECEDOR - NOME FORNECEDOR</b> " . $nomefor . $codifor;
            echo "<br>";
            echo "</pre>";


*/
?>
 