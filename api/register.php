<?php
session_start();
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config.php';
$sql = $pdo->prepare("SELECT produits.nom as nom, prix, categories.nom as categorie, produits.id as id FROM produits JOIN categories ON categorie_id = categories.id");
$sql->execute();
?>

<?php include 'navbar.php'; ?>

<form method="post" action="register_traitement.php">
    <label for="nom">Nom</label>
    <input
      type="text"
      id="nom"
      name="nom" />
    <label for="prenom">Prénom</label>
    <input
      type="text"
      id="prenom"
      name="prenom" />
    <label for="email">Email</label>
    <input
      type="text"
      id="email"
      name="email" />
    <label for="mot_de_passe">Mot de passe</label>
    <input
      type="text"
      id="mot_de_passe"
      name="mot_de_passe" />
    <button type="submit">Enregistrer</button>
</form>
</body>
</html>

<?php
$sql = null;
?>