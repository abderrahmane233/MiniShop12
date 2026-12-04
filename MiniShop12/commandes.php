<?php
/**
 * commandes.php - Historique des commandes de l'utilisateur connecté.
 * Page protégée : réservée aux utilisateurs connectés.
 */
require_once __DIR__ . '/includes/init.php';

exigerConnexion();
$pdo = obtenirConnexion();

$commandes = listerCommandesUtilisateur($pdo, (int) utilisateurCourant()['id']);

$titrePage = 'Mes commandes';
require __DIR__ . '/includes/entete.php';
?>

<h1>Mes commandes</h1>

<?php if (count($commandes) === 0): ?>
    <p class="vide">Vous n'avez pas encore passé de commande.</p>
<?php else: ?>
    <?php foreach ($commandes as $commande): ?>
        <?php $lignesCommande = listerLignesCommande($pdo, (int) $commande['id']); ?>
        <section class="bloc-commande">
            <h2>
                Commande n° <?= (int) $commande['id'] ?>
                <small>du <?= echapper(date('d/m/Y à H:i', strtotime($commande['date_commande']))) ?></small>
            </h2>
            <p>Statut : <strong><?= echapper($commande['statut']) ?></strong></p>

            <div class="tableau-defilant">
                <table class="tableau">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignesCommande as $ligneCommande): ?>
                            <tr>
                                <td><?= echapper($ligneCommande['nom_produit']) ?></td>
                                <td><?= echapper(formaterPrix((float) $ligneCommande['prix_unitaire'])) ?></td>
                                <td><?= (int) $ligneCommande['quantite'] ?></td>
                                <td><?= echapper(formaterPrix((float) $ligneCommande['prix_unitaire'] * (int) $ligneCommande['quantite'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total</th>
                            <th><?= echapper(formaterPrix((float) $commande['total'])) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/pied.php'; ?>
