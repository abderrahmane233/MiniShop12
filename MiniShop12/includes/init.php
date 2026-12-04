<?php
/**
 * includes/init.php
 * Fichier d'initialisation inclus tout en HAUT de chaque page :
 *   - charge la configuration et les fonctions ;
 *   - démarre la session (session_start) ;
 *   - calcule l'adresse de base du site (URL_BASE).
 */

// Affichage des erreurs en phase de développement
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Chargement de la configuration et des fonctions
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/cookies.php';
require_once __DIR__ . '/authentification.php';
require_once __DIR__ . '/fonctions_utilisateurs.php';
require_once __DIR__ . '/fonctions_produits.php';
require_once __DIR__ . '/fonctions_panier.php';
require_once __DIR__ . '/fonctions_commandes.php';

// Adresse de base du site (fonctionne aussi pour les pages du dossier admin/)
$cheminScript = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (substr($cheminScript, -6) === '/admin') {
    $cheminScript = substr($cheminScript, 0, -6);
}
define('URL_BASE', rtrim($cheminScript, '/'));

// Démarrage de la session avec un cookie de session sécurisé
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
