<?php
include_once 'connexion/Connexion.php';
$c = new Connexion();
$res = $c->getConnexion()->query("SELECT * FROM `position` ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>"; print_r($res); echo "</pre>";
?>