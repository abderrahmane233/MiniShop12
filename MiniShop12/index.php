<?php
/**
 * index.php - Catalogue des produits (lecture PDO, recherche, chaînes, cookies).
 */
require_once __DIR__ . '/includes/init.php';

$pdo = obtenirConnexion();

// Mot-clé de recherche (GET) : on mémorise la dernière recherche dans un cookie
// (le cookie doit être envoyé AVANT tout affichage HTML)
$motCle = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
if ($motCle !== '') {
    memoriserDerniereRecherche($motCle);
}

$derniereRecherche = obtenirDerniereRecherche();
$produits          = listerProduits($pdo, $motCle);

// Les 3 derniers produits consultés (identifiants lus dans le cookie)
$identifiantsConsultes = lireProduitsConsultes();
$produitsConsultes     = [];
if (count($identifiantsConsultes) > 0) {
    $trouves = trouverProduitsParIds($pdo, $identifiantsConsultes);
    foreach ($identifiantsConsultes as $idConsulte) {
        if (isset($trouves[$idConsulte])) {
            $produitsConsultes[] = $trouves[$idConsulte];
        }
    }
}

$titrePage = 'Catalogue';
require __DIR__ . '/includes/entete.php';
?>

<h1>Catalogue des produits</h1>

<!-- Formulaire de recherche -->
<form method="get" action="<?= echapper(url('index.php')) ?>" class="formulaire-recherche">
    <input type="search" name="q" value="<?= echapper($motCle) ?>" placeholder="Rechercher un produit...">
    <button type="submit" class="bouton">Rechercher</button>
</form>

<?php if ($derniereRecherche !== '' && $motCle === ''): ?>
    <p class="astuce">
        Votre dernière recherche :
        <a href="<?= echapper(url('index.php') . '?q=' . urlencode($derniereRecherche)) ?>">
            <?= echapper($derniereRecherche) ?>
        </a>
    </p>
<?php endif; ?>

<?php if ($motCle !== ''): ?>
    <p>
        <?= count($produits) ?> résultat(s) pour « <?= echapper($motCle) ?> ».
        <a href="<?= echapper(url('index.php')) ?>">Afficher tout le catalogue</a>
    </p>
<?php endif; ?>

<?php if (count($produits) === 0): ?>
    <p class="vide">Aucun produit trouvé.</p>
<?php else: ?>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <article class="carte">
                <h2>
                    <a href="<?= echapper(url('produit.php') . '?id=' . (int) $produit['id'] . '&slug=' . urlencode($produit['slug'])) ?>">
                        <?= echapper($produit['nom']) ?>
                    </a>
                </h2>
                <p class="description"><?= echapper(descriptionCourte($produit['description'], 100)) ?></p>
                <p class="prix"><?= echapper(formaterPrix((float) $produit['prix'])) ?></p>

                <?php if (estConnecte()): ?>
                    <form method="post" action="<?= echapper(url('panier.php')) ?>">
                        <?= champCsrf() ?>
                        <input type="hidden" name="action" value="ajouter">
                        <input type="hidden" name="id_produit" value="<?= (int) $produit['id'] ?>">
                        <input type="hidden" name="quantite" value="1">
                        <input type="hidden" name="retour" value="<?= echapper($_SERVER['REQUEST_URI'] ?? '/') ?>">
                        <button type="submit" class="bouton">Ajouter au panier</button>
                    </form>
                <?php else: ?>
                    <a class="bouton bouton-secondaire" href="<?= echapper(url('connexion.php')) ?>">Se connecter pour commander</a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (count($produitsConsultes) > 0): ?>
    <section class="consultes">
        <h2>Derniers produits consultés</h2>
        <ul>
            <?php foreach ($produitsConsultes as $produitConsulte): ?>
                <li>
                    <a href="<?= echapper(url('produit.php') . '?id=' . (int) $produitConsulte['id'] . '&slug=' . urlencode($produitConsulte['slug'])) ?>">
                        <?= echapper($produitConsulte['nom']) ?>
                    </a>
                    - <?= echapper(formaterPrix((float) $produitConsulte['prix'])) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/pied.php'; ?>
