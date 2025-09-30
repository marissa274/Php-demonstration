<?php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

echo $username , " " , $password;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
    <h1>FORMULAIRE</h1>
    <form method="post">
        <label for="username">Nom d'utilisateur :</label>
        <input value="<?= $username ?>" type="text" name="username" id="username" placeholder="bob">

        <br><br>

        <label for="password">Mot de passe :</label>
        <input  value="<?= $password ?>" type="password" name="password" id="password" placeholder="password">

        <br><br>

        <button type="submit">Envoyer</button>
    </form>
</body>
</html>
