<?php
/**
 * admin/produits.php - Liste des produits pour l'administrateur (CRUD : lecture).
 * Page réservée aux utilisateurs ayant le rôle « admin ».
 */
require_once __DIR__ . '/../includes/init.php';

exigerAdministrateur();
$pdo      = obtenirConnexion();
$produits = listerProduits($pdo);

$titrePage = 'Administration des produits';
require __DIR__ . '/../includes/entete.php';
?>

<h1>Administration des produits</h1>

<p>
    <a class="bouton" href="<?= echapper(url('admin/produit_formulaire.php')) ?>">+ Ajouter un produit</a>
</p>

<div class="tableau-defilant">
    <table class="tableau">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Slug</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?= (int) $produit['id'] ?></td>
                    <td><?= echapper($produit['nom']) ?></td>
                    <td><?= echapper($produit['slug']) ?></td>
                    <td><?= echapper(formaterPrix((float) $produit['prix'])) ?></td>
                    <td class="cellule-actions">
                        <a class="bouton bouton-secondaire" href="<?= echapper(url('admin/produit_formulaire.php') . '?id=' . (int) $produit['id']) ?>">Modifier</a>
                        <form method="post" action="<?= echapper(url('admin/produit_supprimer.php')) ?>"
                              onsubmit="return confirm('Supprimer ce produit ?');">
                            <?= champCsrf() ?>
                            <input type="hidden" name="id_produit" value="<?= (int) $produit['id'] ?>">
                            <button type="submit" class="bouton bouton-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/pied.php'; ?>
