<?php
/**
 * includes/fonctions_panier.php
 * Gestion du panier : stocké dans $_SESSION['panier'] sous forme de tableau
 * associatif  id_produit => quantité.
 */

// Quantité maximale autorisée pour un même produit
const QUANTITE_MAXIMALE = 99;

/**
 * Retourne le panier (tableau vide s'il n'existe pas encore).
 */
function obtenirPanier(): array
{
    return isset($_SESSION['panier']) && is_array($_SESSION['panier']) ? $_SESSION['panier'] : [];
}

/**
 * Ajoute un produit au panier (cumule la quantité s'il y est déjà).
 */
function ajouterAuPanier(int $idProduit, int $quantite = 1): void
{
    $quantite = max(1, $quantite);
    $quantiteActuelle = $_SESSION['panier'][$idProduit] ?? 0;

    $_SESSION['panier'][$idProduit] = min(QUANTITE_MAXIMALE, $quantiteActuelle + $quantite);
}

/**
 * Modifie la quantité d'un produit (une quantité <= 0 retire le produit).
 */
function modifierQuantitePanier(int $idProduit, int $quantite): void
{
    if (!isset($_SESSION['panier'][$idProduit])) {
        return;
    }

    if ($quantite <= 0) {
        retirerDuPanier($idProduit);
        return;
    }
    $_SESSION['panier'][$idProduit] = min(QUANTITE_MAXIMALE, $quantite);
}

/**
 * Retire un produit du panier.
 */
function retirerDuPanier(int $idProduit): void
{
    unset($_SESSION['panier'][$idProduit]);
}

/**
 * Vide complètement le panier.
 */
function viderPanier(): void
{
    $_SESSION['panier'] = [];
}

/**
 * Nombre total d'articles dans le panier (somme des quantités).
 */
function compterArticlesPanier(): int
{
    return (int) array_sum(obtenirPanier());
}

/**
 * Construit le détail du panier : un tableau MULTIDIMENSIONNEL où chaque ligne
 * contient le produit, le prix unitaire, la quantité et le sous-total.
 * Les produits qui n'existent plus en base sont retirés du panier.
 */
function detaillerPanier(PDO $pdo): array
{
    $panier = obtenirPanier();
    if (count($panier) === 0) {
        return [];
    }

    $produits = trouverProduitsParIds($pdo, array_keys($panier));
    $lignes = [];

    foreach ($panier as $idProduit => $quantite) {
        if (!isset($produits[$idProduit])) {
            retirerDuPanier((int) $idProduit);
            continue;
        }

        $produit      = $produits[$idProduit];
        $prixUnitaire = (float) $produit['prix'];

        $lignes[] = [
            'id_produit'    => (int) $idProduit,
            'nom'           => $produit['nom'],
            'slug'          => $produit['slug'],
            'prix_unitaire' => $prixUnitaire,
            'quantite'      => (int) $quantite,
            'sous_total'    => round($prixUnitaire * (int) $quantite, 2),
        ];
    }

    return $lignes;
}

/**
 * Calcule le total général avec des fonctions de tableaux
 * (array_column pour extraire les sous-totaux, array_sum pour les additionner).
 */
function calculerTotalPanier(array $lignes): float
{
    return round((float) array_sum(array_column($lignes, 'sous_total')), 2);
}
