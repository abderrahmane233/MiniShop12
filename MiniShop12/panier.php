<?php
/**
 * panier.php - Gestion du panier (session + tableaux).
 * Actions : ajouter, modifier la quantité, retirer, vider.
 * Page protégée : réservée aux utilisateurs connectés.
 */
require_once __DIR__ . '/includes/init.php';

exigerConnexion();
$pdo = obtenirConnexion();

/* ---------------------- Traitement des actions (POST) ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        definirMessage('erreur', 'Requête invalide, veuillez réessayer.');
        rediriger('panier.php');
    }

    $action    = (string) ($_POST['action'] ?? '');
    $idProduit = filter_var($_POST['id_produit'] ?? null, FILTER_VALIDATE_INT);
    $quantite  = filter_var($_POST['quantite'] ?? 1, FILTER_VALIDATE_INT);
    $retour    = cheminRetourSur((string) ($_POST['retour'] ?? ''), 'panier.php');

    switch ($action) {
        case 'ajouter':
            // Le produit doit exister en base de données
            if ($idProduit !== false && $idProduit > 0 && trouverProduitParId($pdo, $idProduit) !== null) {
                ajouterAuPanier($idProduit, $quantite === false ? 1 : $quantite);
                definirMessage('succes', 'Produit ajouté au panier.');
            } else {
                definirMessage('erreur', 'Produit introuvable.');
            }
            break;

        case 'modifier':
            if ($idProduit !== false && $quantite !== false) {
                modifierQuantitePanier($idProduit, $quantite);
                definirMessage('succes', 'Quantité mise à jour.');
            }
            break;

        case 'retirer':
            if ($idProduit !== false) {
                retirerDuPanier($idProduit);
                definirMessage('succes', 'Produit retiré du panier.');
            }
            break;

        case 'vider':
            viderPanier();
            definirMessage('succes', 'Le panier a été vidé.');
            break;

        default:
            definirMessage('erreur', 'Action inconnue.');
    }

    // Redirection après traitement (évite le renvoi du formulaire à l'actualisation)
    redirigerVers($retour);
}

/* ------------------------------- Affichage ------------------------------- */
$lignes = detaillerPanier($pdo);
$total  = calculerTotalPanier($lignes);

$titrePage = 'Mon panier';
require __DIR__ . '/includes/entete.php';
?>

<h1>Mon panier</h1>

<?php if (count($lignes) === 0): ?>
    <p class="vide">Votre panier est vide.</p>
    <p><a class="bouton" href="<?= echapper(url('index.php')) ?>">Voir le catalogue</a></p>
<?php else: ?>
    <div class="tableau-defilant">
        <table class="tableau">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td>
                            <a href="<?= echapper(url('produit.php') . '?id=' . $ligne['id_produit'] . '&slug=' . urlencode($ligne['slug'])) ?>">
                                <?= echapper($ligne['nom']) ?>
                            </a>
                        </td>
                        <td><?= echapper(formaterPrix($ligne['prix_unitaire'])) ?></td>
                        <td>
                            <!-- Modification de la quantité -->
                            <form method="post" class="formulaire-en-ligne">
                                <?= champCsrf() ?>
                                <input type="hidden" name="action" value="modifier">
                                <input type="hidden" name="id_produit" value="<?= $ligne['id_produit'] ?>">
                                <input type="number" name="quantite" value="<?= $ligne['quantite'] ?>" min="0" max="<?= QUANTITE_MAXIMALE ?>" class="champ-quantite">
                                <button type="submit" class="bouton bouton-secondaire">Mettre à jour</button>
                            </form>
                        </td>
                        <td><?= echapper(formaterPrix($ligne['sous_total'])) ?></td>
                        <td>
                            <form method="post">
                                <?= champCsrf() ?>
                                <input type="hidden" name="action" value="retirer">
                                <input type="hidden" name="id_produit" value="<?= $ligne['id_produit'] ?>">
                                <button type="submit" class="bouton bouton-danger">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total général</th>
                    <th colspan="2"><?= echapper(formaterPrix($total)) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="actions">
        <form method="post">
            <?= champCsrf() ?>
            <input type="hidden" name="action" value="vider">
            <button type="submit" class="bouton bouton-secondaire">Vider le panier</button>
        </form>

        <form method="post" action="<?= echapper(url('commander.php')) ?>">
            <?= champCsrf() ?>
            <button type="submit" class="bouton">Valider la commande</button>
        </form>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/pied.php'; ?>
