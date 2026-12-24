<?php
session_start();
?>

<?php include 'navbar.php'; ?>

<form method="post" action="login_traitement.php">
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