<?php
/**
 * includes/fonctions_commandes.php
 * Accès aux données des tables « commandes » et « lignes_commande ».
 */

/**
 * Enregistre une commande complète avec une TRANSACTION PDO :
 * soit tout est enregistré, soit rien (rollBack en cas d'erreur).
 * Retourne l'identifiant de la nouvelle commande.
 */
function enregistrerCommande(PDO $pdo, int $idUtilisateur, array $lignes, float $total): int
{
    try {
        $pdo->beginTransaction();

        // 1) Insertion de la commande
        $requeteCommande = $pdo->prepare(
            'INSERT INTO commandes (id_utilisateur, total) VALUES (:id_utilisateur, :total)'
        );
        $requeteCommande->execute([
            'id_utilisateur' => $idUtilisateur,
            'total'          => $total,
        ]);
        $idCommande = (int) $pdo->lastInsertId();

        // 2) Insertion de chaque ligne (on garde le nom et le prix au moment de l'achat)
        $requeteLigne = $pdo->prepare(
            'INSERT INTO lignes_commande (id_commande, id_produit, nom_produit, prix_unitaire, quantite)
             VALUES (:id_commande, :id_produit, :nom_produit, :prix_unitaire, :quantite)'
        );
        foreach ($lignes as $ligne) {
            $requeteLigne->execute([
                'id_commande'   => $idCommande,
                'id_produit'    => $ligne['id_produit'],
                'nom_produit'   => $ligne['nom'],
                'prix_unitaire' => $ligne['prix_unitaire'],
                'quantite'      => $ligne['quantite'],
            ]);
        }

        // 3) Tout s'est bien passé : on valide
        $pdo->commit();
        return $idCommande;
    } catch (Throwable $erreur) {
        // Une erreur est survenue : on annule tout
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erreur;
    }
}

/**
 * Liste les commandes d'un utilisateur (la plus récente en premier).
 */
function listerCommandesUtilisateur(PDO $pdo, int $idUtilisateur): array
{
    $requete = $pdo->prepare(
        'SELECT * FROM commandes WHERE id_utilisateur = :id_utilisateur ORDER BY date_commande DESC, id DESC'
    );
    $requete->execute(['id_utilisateur' => $idUtilisateur]);

    return $requete->fetchAll();
}

/**
 * Liste les lignes d'une commande.
 */
function listerLignesCommande(PDO $pdo, int $idCommande): array
{
    $requete = $pdo->prepare('SELECT * FROM lignes_commande WHERE id_commande = :id_commande ORDER BY id ASC');
    $requete->execute(['id_commande' => $idCommande]);

    return $requete->fetchAll();
}
