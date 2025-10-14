<?php

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

function validate($field, $value){
    return !empty($field) && $field == $value;
}

?>

<?php if (validate $username, 'marissa'
    && validate($password, 'banane')){ ?>

<?php } else { ?>

<?php } ?>