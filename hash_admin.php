<?php
$password = "fitness77";

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;
