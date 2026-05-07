<?php
/*
$action = "Show_version";
$show_separators = true;


// == É um separador que testa
// igual e retorna boleano

if($action == "Show_version") {
    echo "The Version is: 1.23";
}

//isso não é necessário

if($show_separators == true) {
    echo "<hr>\n";
}

// ... porque pode simplesmente ser escrito assim
if($show_separators) {
    echo "<hr>\n";
}

$a = 1.23456789;
$b = 1.23456780;

$epsilon = 0.00001;

if (abs($a - $b) < $epsilon) {
    echo "Iguais";
}


echo "ARRAY";

echo "<hr>";


$arrayI = array(
    "foo" => "bar",
    "bar" => "foo",
);

//utilizando sintaxe curta
$arrayII = [
    "foo" => "bar",
    "bar" => "foo",
];

var_dump($arrayI, $arrayII);

$array = array(

    "foo" => "bar",
    "bar" => "foo",
    100   => -100,  
    -100  => 100,

);


echo "<pre>";
var_dump($array);
echo "</pre>";

$arrIII = array(
    "foo",
    "bar",
    "hello",
    "world"
);


echo "<pre>";
var_dump($arrIII);
echo "</pre>";


$arrIV = array(
    "a",
    "b",
    6 => "c",
    "d"
);

echo "<pre>";
var_dump($arrIV);
echo "</pre>";

echo "<hr>";
*/

echo "<hr>";
echo "<strong>Objetos PHP</strong>";
echo "<hr>";

class foo 
{
    function do_foo()
    {
        echo "Doing Foo";
    }
}

$bar =new foo;
$bar->do_foo();


echo "<hr>";


