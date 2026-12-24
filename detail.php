<?php
session_start();
$session['id'] = $_SESSION['id'];
if (!isset($session['id']))
    header("Location: login.php");
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config.php';
$id = $_GET['id'];
if (!isset($id))
    header("Location: index.php");
$sql = $pdo->prepare("SELECT produits.nom as nom, description, prix, categories.nom as categorie, produits.id as id FROM produits JOIN categories ON categorie_id = categories.id WHERE produits.id = $id");
$sql->execute();
?>

<?php include 'navbar.php'; ?>

<form method="post" action="register_traitement.php">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Categorie</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $rows = $sql->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                    echo "<tr>" .
                        "<td>" . $row['nom'] . "</td>" .
                        "<td>" . $row['description'] . "</td>" .
                        "<td>" . $row['prix'] . "</td>" .
                        "<td>" . $row['categorie'] . "</td>" .
                        "<td>" .
                        '<a href="ajouter_panier.php?id=' . $row['id'] . '">Panier</a> ' .
                        "</td>" .
                        "</tr>";
                }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>

<?php
$sql = null;
?>