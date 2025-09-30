<?php
$links = array(
    "variables" => "Utilisation des variables",
    "arrays"    => "Utilisation des tableaux",
    "json"      => "Manipulation du JSON",
    "forms"     => "Gestion des formulaires",
    "htmx"    => "Introduction à HTMX"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <ul>
    <?php foreach ($links as $key => $value) { ?>
       <li>
        <a href="/learning/<?= $key ?>"><?= $value ?></a>
       </li>
    <?php } ?>
   </ul>
</body>
</html>