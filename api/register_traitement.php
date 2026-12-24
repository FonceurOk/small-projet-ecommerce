<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $motDePasse = trim($_POST['mot_de_passe']);
    if (empty($nom) || empty($prenom) || empty($email) || empty($motDePasse)) {
        echo "❌ Le champ ne peut pas etre vide.";
    } else {
        header("Location: login.php");
        $sql = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :mot_de_passe);");
        $sql->bindValue(':nom', $nom);
        $sql->bindValue(':prenom', $prenom);
        $sql->bindValue(':email', $email);
        $sql->bindValue(':mot_de_passe', $motDePasse);
        $sql->execute();
        exit();
    }
}
?>