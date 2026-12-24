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
if (!isset($_SESSION['panier']))
    header("Location: index.php");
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
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            foreach ($_SESSION['panier'] as $panier) {
                $sql = $pdo->prepare("SELECT produits.nom as nom, description, prix, categories.nom as categorie, produits.id as id FROM produits JOIN categories ON categorie_id = categories.id WHERE produits.id = $panier");
                $sql->execute();
                $row = $sql->fetch(PDO::FETCH_ASSOC);
                    echo "<tr>" .
                        "<td>" . $row['nom'] . "</td>" .
                        "<td>" . $row['description'] . "</td>" .
                        "<td>" . $row['prix'] . "</td>" .
                        "<td>" . $row['categorie'] . "</td>" .
                        "</tr>";
            $total += 1;
            }
            ?>
        </tbody>
    </table>
    <?php
        echo "<h2>" . $total . ' produits dans le panier.' . "</h2>";
    ?>
</form>
</body>
</html>

<?php
$sql = null;
?>