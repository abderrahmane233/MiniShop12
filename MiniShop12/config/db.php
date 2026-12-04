<?php
/**
 * config/db.php
 * Connexion CENTRALISÉE à la base de données MySQL avec PDO.
 * Tous les autres fichiers appellent obtenirConnexion() : la connexion
 * n'est donc configurée qu'à un seul endroit.
 */

// Paramètres de connexion (à adapter selon votre installation XAMPP / WAMP)
const BD_HOTE         = 'localhost';
const BD_NOM          = 'minishop';
const BD_UTILISATEUR  = 'root';
const BD_MOT_DE_PASSE = '';          // Par défaut vide sous XAMPP
const BD_CHARSET      = 'utf8mb4';

/**
 * Retourne l'objet PDO (créé une seule fois grâce à "static").
 */
function obtenirConnexion(): PDO
{
    static $connexion = null;

    if ($connexion === null) {
        $dsn = 'mysql:host=' . BD_HOTE . ';dbname=' . BD_NOM . ';charset=' . BD_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Exceptions en cas d'erreur SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Résultats en tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Vraies requêtes préparées
        ];

        try {
            $connexion = new PDO($dsn, BD_UTILISATEUR, BD_MOT_DE_PASSE, $options);
        } catch (PDOException $exception) {
            // On n'affiche jamais le détail technique à l'utilisateur
            http_response_code(500);
            exit('Erreur de connexion à la base de données. Vérifiez le fichier config/db.php.');
        }
    }

    return $connexion;
}
