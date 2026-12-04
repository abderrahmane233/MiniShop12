<?php
/**
 * includes/fonctions_produits.php
 * Accès aux données de la table « produits » : lecture, recherche et CRUD.
 * Toutes les requêtes sont PRÉPARÉES (protection contre les injections SQL).
 */

/**
 * Liste les produits. Si un mot-clé est fourni, la recherche porte sur le nom
 * et la description, sans tenir compte de la casse (majuscules/minuscules).
 */
function listerProduits(PDO $pdo, string $motCle = ''): array
{
    $motCle = trim($motCle);

    if ($motCle === '') {
        $requete = $pdo->query('SELECT * FROM produits ORDER BY id ASC');
        return $requete->fetchAll();
    }

    // On protège les caractères spéciaux de LIKE (% et _) puis on met en minuscules
    $motifRecherche = '%' . mb_strtolower(addcslashes($motCle, '%_\\'), 'UTF-8') . '%';

    $requete = $pdo->prepare(
        'SELECT * FROM produits
         WHERE LOWER(nom) LIKE :motif_nom OR LOWER(description) LIKE :motif_description
         ORDER BY id ASC'
    );
    $requete->execute([
        'motif_nom'         => $motifRecherche,
        'motif_description' => $motifRecherche,
    ]);

    return $requete->fetchAll();
}

/**
 * Retourne un produit à partir de son identifiant (ou null).
 */
function trouverProduitParId(PDO $pdo, int $idProduit): ?array
{
    $requete = $pdo->prepare('SELECT * FROM produits WHERE id = :id LIMIT 1');
    $requete->execute(['id' => $idProduit]);
    $produit = $requete->fetch();

    return $produit === false ? null : $produit;
}

/**
 * Retourne plusieurs produits à partir d'une liste d'identifiants.
 * Le résultat est un tableau associatif : id_produit => produit.
 */
function trouverProduitsParIds(PDO $pdo, array $identifiants): array
{
    $identifiants = array_values(array_unique(array_map('intval', $identifiants)));
    if (count($identifiants) === 0) {
        return [];
    }

    // Un « ? » par identifiant : (?, ?, ?)
    $marqueurs = implode(',', array_fill(0, count($identifiants), '?'));

    $requete = $pdo->prepare('SELECT * FROM produits WHERE id IN (' . $marqueurs . ')');
    $requete->execute($identifiants);

    return array_column($requete->fetchAll(), null, 'id');
}

/**
 * CRUD - Création d'un produit (le slug est généré automatiquement).
 */
function ajouterProduit(PDO $pdo, string $nom, string $description, float $prix): int
{
    $requete = $pdo->prepare(
        'INSERT INTO produits (nom, slug, description, prix)
         VALUES (:nom, :slug, :description, :prix)'
    );
    $requete->execute([
        'nom'         => $nom,
        'slug'        => creerSlug($nom),
        'description' => $description,
        'prix'        => $prix,
    ]);

    return (int) $pdo->lastInsertId();
}

/**
 * CRUD - Modification d'un produit.
 */
function modifierProduit(PDO $pdo, int $idProduit, string $nom, string $description, float $prix): void
{
    $requete = $pdo->prepare(
        'UPDATE produits
         SET nom = :nom, slug = :slug, description = :description, prix = :prix
         WHERE id = :id'
    );
    $requete->execute([
        'nom'         => $nom,
        'slug'        => creerSlug($nom),
        'description' => $description,
        'prix'        => $prix,
        'id'          => $idProduit,
    ]);
}

/**
 * CRUD - Suppression d'un produit.
 */
function supprimerProduit(PDO $pdo, int $idProduit): void
{
    $requete = $pdo->prepare('DELETE FROM produits WHERE id = :id');
    $requete->execute(['id' => $idProduit]);
}
