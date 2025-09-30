<?php
// Afficher toutes les erreurs — utile pour debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Tes tableaux (inchangés, juste formatés proprement)
$array1 = array("foo", "bar");
$array2 = ["foo", "bar"];

print_r($array1);
echo "<br /><br />";

echo $array1[0];
echo "<br />";
echo $array1[1];
echo "<br />";

echo "<br />";
foreach ($array1 as $value) {
    echo $value;
    echo "<br />";
}
echo "<br />";

$array3 = array(
    "key1" => "value1",
    "key2" => 24.99,
    "key3" => 10
);

foreach ($array3 as $key => $value) {
    echo  $key . ": " . $value;
    echo "<br />";
}

$array4 = array(
   "key1" => array("keyvalue1","keyvalue2","keyvalue3"),
   "key2" => array("keyvalue1",44,33.33),
   "key3" => 10,
   "key4" => array("H","e","l","l","o")
);

// Boucle corrigée
foreach ($array4 as $key => $value) {
    if (is_array($value)) {
      
        foreach ($value as $subKey => $arrayValue) {
           
            echo "[array] clé parent = {$key}, sous-clé = {$subKey}, valeur = {$arrayValue}";
            echo "<br />";
        }
    } else {
        echo "[not an array] clé = {$key}, valeur = {$value}";
        echo "<br />";
    }
}
