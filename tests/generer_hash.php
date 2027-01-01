<?php

$mot_de_passe = "AdminPasskey!";
$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

echo $hash;
