<?php
/**
 * produit.php - Détail d'un produit.
 * Mémorise le produit dans le cookie des « 3 derniers produits consultés ».
 */
require_once __DIR__ . '/includes/init.php';

$pdo = obtenirConnexion();

// Lecture et validation de l'identifiant passé dans l'URL
$idProduit = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$produit   = ($idProduit !== false && $idProduit > 0) ? trouverProduitParId($pdo, $idProduit) : null;

if ($produit === null) {
    definirMessage('erreur', 'Produit introuvable.');
    rediriger('index.php');
}

// Cookie : ajout aux produits consultés (avant tout affichage)
ajouterProduitConsulte((int) $produit['id']);

$titrePage = $produit['nom'];
require __DIR__ . '/includes/entete.php';
?>

<p><a href="<?= echapper(url('index.php')) ?>">&larr; Retour au catalogue</a></p>

<article class="detail-produit">
    <h1><?= echapper($produit['nom']) ?></h1>
    <p class="astuce">Référence : <?= echapper($produit['slug']) ?></p>
    <p><?= nl2br(echapper($produit['description'])) ?></p>
    <p class="prix"><?= echapper(formaterPrix((float) $produit['prix'])) ?></p>

    <?php if (estConnecte()): ?>
        <form method="post" action="<?= echapper(url('panier.php')) ?>" class="formulaire-en-ligne">
            <?= champCsrf() ?>
            <input type="hidden" name="action" value="ajouter">
            <input type="hidden" name="id_produit" value="<?= (int) $produit['id'] ?>">
            <input type="hidden" name="retour" value="<?= echapper($_SERVER['REQUEST_URI'] ?? '/') ?>">
            <label for="quantite">Quantité</label>
            <input type="number" id="quantite" name="quantite" value="1" min="1" max="<?= QUANTITE_MAXIMALE ?>">
            <button type="submit" class="bouton">Ajouter au panier</button>
        </form>
    <?php else: ?>
        <a class="bouton bouton-secondaire" href="<?= echapper(url('connexion.php')) ?>">Se connecter pour commander</a>
    <?php endif; ?>
</article>

<?php require __DIR__ . '/includes/pied.php'; ?>
