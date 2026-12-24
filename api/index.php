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

<main>
    <!-- Bandeau principal -->
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__content">
                <h1 class="hero__title">Raspberry Pi, écrans & composants pour tes projets</h1>
                <p class="hero__subtitle">
                    Monte ton propre mini-PC, upgrade ton setup et découvre du matériel sélectionné pour les makers,
                    les gamers et les curieux de tech.
                </p>
                <div class="hero__actions">
                    <a href="produits.php" class="btn btn--primary">Voir tous les produits</a>
                    <a href="register.php" class="btn btn--ghost">Créer un compte</a>
                </div>
                <ul class="hero__highlights">
                    <li>Livraison rapide</li>
                    <li>Matériel compatible Raspberry Pi</li>
                    <li>Support pour débuter</li>
                </ul>
            </div>
            <div class="hero__image">
                <!-- Image générique tech, tu peux la remplacer par une vraie -->
                <div class="hero__device">
                    <div class="hero__screen">
                        <span class="hero__code-line">> boot raspberry_pi_5...</span>
                        <span class="hero__code-line">> loading sensors...</span>
                        <span class="hero__code-line">> system ready.</span>
                    </div>
                    <div class="hero__board"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Catégories principales -->
    <section class="categories">
        <div class="container">
            <h2 class="section-title">Catégories principales</h2>
            <div class="categories__grid">
                <article class="category-card">
                    <h3>Micro-ordinateurs</h3>
                    <p>Raspberry Pi et cartes compactes pour serveurs, émulation, domotique et projets scolaires.</p>
                    <a href="produits.php?cat=micro" class="category-card__link">Voir la sélection</a>
                </article>
                <article class="category-card">
                    <h3>Écrans</h3>
                    <p>Écrans tactiles, moniteurs 24"&nbsp;et 27", parfaits pour coder, jouer ou prototyper.</p>
                    <a href="produits.php?cat=ecrans" class="category-card__link">Voir la sélection</a>
                </article>
                <article class="category-card">
                    <h3>Accessoires</h3>
                    <p>Alimentations, boîtiers, cartes microSD, claviers, souris, hubs USB et plus encore.</p>
                    <a href="produits.php?cat=accessoires" class="category-card__link">Voir la sélection</a>
                </article>
                <article class="category-card">
                    <h3>Composants</h3>
                    <p>SSD, RAM, cartes NVMe, ventilateurs et pièces pour booster tes configurations.</p>
                    <a href="produits.php?cat=composants" class="category-card__link">Voir la sélection</a>
                </article>
            </div>
        </div>
    </section>

    <!-- Produits mis en avant -->
     <table>
        <thead>
            <tr>
                <th>Nom</th>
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
                        "<td>" . $row['prix'] . "</td>" .
                        "<td>" . $row['categorie'] . "</td>" .
                        "<td>" .
                        '<a href="detail.php?id=' . $row['id'] . '">Détails</a> ' .
                        "</td>" .
                        "</tr>";
                }
            ?>
        </tbody>
    </table>

    <section class="products">
        <div class="container">
            <h2 class="section-title">Produits mis en avant</h2>
            <div class="products__grid">
                <!-- Exemple 1 : Raspberry Pi 4 -->
                <article class="product-card">
                    <div class="product-card__badge">Best-seller</div>
                    <div class="product-card__image product-card__image--pi4"></div>
                    <div class="product-card__body">
                        <h3 class="product-card__title">Raspberry Pi 4 - 4Go</h3>
                        <p class="product-card__desc">
                            Mini-ordinateur compact idéal pour apprendre Linux, Python, le web et la domotique.
                        </p>
                        <div class="product-card__footer">
                            <span class="product-card__price">69,99&nbsp;€</span>
                            <div class="product-card__actions">
                                <a href="detail.php?id=1" class="btn btn--small">Détails</a>
                                <a href="ajouter_panier.php?id=1" class="btn btn--small btn--outline">Ajouter</a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Exemple 2 : Raspberry Pi 5 -->
                <article class="product-card">
                    <div class="product-card__badge product-card__badge--new">Nouveau</div>
                    <div class="product-card__image product-card__image--pi5"></div>
                    <div class="product-card__body">
                        <h3 class="product-card__title">Raspberry Pi 5 - 8Go</h3>
                        <p class="product-card__desc">
                            Nouvelle génération plus rapide, parfaite pour un mini-PC de dev ou un serveur maison.
                        </p>
                        <div class="product-card__footer">
                            <span class="product-card__price">89,99&nbsp;€</span>
                            <div class="product-card__actions">
                                <a href="detail.php?id=2" class="btn btn--small">Détails</a>
                                <a href="ajouter_panier.php?id=2" class="btn btn--small btn--outline">Ajouter</a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Exemple 3 : Écran 7" -->
                <article class="product-card">
                    <div class="product-card__image product-card__image--screen"></div>
                    <div class="product-card__body">
                        <h3 class="product-card__title">Écran 7 pouces HDMI</h3>
                        <p class="product-card__desc">
                            Écran compact pour créer une console portable, un tableau de bord ou un assistant connecté.
                        </p>
                        <div class="product-card__footer">
                            <span class="product-card__price">69,90&nbsp;€</span>
                            <div class="product-card__actions">
                                <a href="detail.php?id=6" class="btn btn--small">Détails</a>
                                <a href="ajouter_panier.php?id=6" class="btn btn--small btn--outline">Ajouter</a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Exemple 4 : Accessoire -->
                <article class="product-card">
                    <div class="product-card__image product-card__image--accessory"></div>
                    <div class="product-card__body">
                        <h3 class="product-card__title">Kit accessoires Raspberry Pi</h3>
                        <p class="product-card__desc">
                            Boîtier, alimentation, carte microSD et ventilateur pour démarrer ton projet sans stress.
                        </p>
                        <div class="product-card__footer">
                            <span class="product-card__price">39,90&nbsp;€</span>
                            <div class="product-card__actions">
                                <a href="detail.php?id=3" class="btn btn--small">Détails</a>
                                <a href="ajouter_panier.php?id=3" class="btn btn--small btn--outline">Ajouter</a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="products__more">
                <a href="index.php" class="btn btn--ghost">Voir tous les produits</a>
            </div>
        </div>
    </section>

    <!-- Bandeau info -->
    <section class="info-strip">
        <div class="container info-strip__grid">
            <div class="info-strip__item">
                <h3>Pour les débutants comme pour les avancés</h3>
                <p>Le site est pensé pour t’accompagner en cours, en TP ou pour tes projets perso.</p>
            </div>
            <div class="info-strip__item">
                <h3>Compatible avec ton TP PHP</h3>
                <p>Tu peux brancher cette page sur ta base MySQL, tes sessions, ton panier et tes pages privées.</p>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <p>&copy; 2025 TechStore — Site pédagogique e-commerce tech.</p>
        <p class="footer__links">
            <a href="#">Mentions légales</a> ·
            <a href="#">Conditions d'utilisation</a>
        </p>
    </div>
</footer>
</body>
</html>

<?php
$sql = null;
?>