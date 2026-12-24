<?php
session_start();
$session['id'] = $_SESSION['id'];
if (!isset($session['id']))
    header("Location: login.php");
$id = $_GET['id'];
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
}
array_push($_SESSION['panier'], $id);
header("Location: panier.php");
?>