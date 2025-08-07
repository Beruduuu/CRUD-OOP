<?php

include("auth_1/classes/user.php");

$user = new User("localhost", "root", "", "auth");



var_dump($user->getAll());
// var_dump($user->getById(3));
// var_dump($user->create("apala", "well well", "awduayuguyaedg"));
// var_dump($user->update(3, "doremi", "budi", "aiwhduaygudihauoywd"));
// var_dump($user->delete(3));
echo("bonjour sahabat");


?>