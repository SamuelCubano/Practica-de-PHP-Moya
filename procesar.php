<?php

$inicio = $_POST["inicio"];
$limite = $_POST["limite"];

//fIBONACCI

$a = 0;
$b = 1;
$c = 0;

echo "fibonnacci: ";
echo "$a, $b";

for ($i = 3; $i <= $limite ; $i++) {

    $a = $b;
    $b = $c;
    $c = $a + $b;
    echo ", $c";

}

echo ("<br><br>");


//PRIMO Y COMPUESTO

$es_primo = true; 
$i = 2; 

if ($inicio <= 1) {
    $es_primo = false;
} 
else {
    for ($i = 2; $i * $i <= $inicio; $i = $i + 1) {
        if ($inicio % $i == 0) {
            $es_primo = false; 
            $i = $inicio; 
        }
    }
}

if ($es_primo) {
    echo ("Tu numero:   $inicio   ES PRIMO");
} else {
    echo ("Tu numero:   $inicio   NO ES PRIMO");
}

echo ("<br><br>");


//RANGO

$rango_a = $inicio + 1;
$rango_b = $limite - 1;

for ($i = $rango_a ; $i <= $rango_b ; $i++){

    echo (",$i");
    
}

//PAR E IMPAR

echo ("<br><br>");

$numero = 15;

if ($numero % 2 == 0)  {
    echo ("PAR");
}else {
    echo("IMPAR");
}

echo ("<br><br>");

?>



