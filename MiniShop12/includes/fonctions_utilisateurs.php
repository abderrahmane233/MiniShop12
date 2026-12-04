<?php
/**
 * includes/fonctions_utilisateurs.php
 * Accès aux données de la table « utilisateurs » (PDO, requêtes préparées).
 */

/**
 * Cherche un utilisateur par e-mail. Retourne null s'il n'existe pas.
 */
function trouverUtilisateurParEmail(PDO $pdo, string $email): ?array
{
    $requete = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email LIMIT 1');
    $requete->execute(['email' => $email]);
    $utilisateur = $requete->fetch();

    return $utilisateur === false ? null : $utilisateur;
}

/**
 * Crée un utilisateur (rôle « client ») avec un mot de passe HACHÉ.
 */
function creerUtilisateur(PDO $pdo, string $nom, string $email, string $motDePasse): int
{
    $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

    $requete = $pdo->prepare(
        'INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
         VALUES (:nom, :email, :mot_de_passe, :role)'
    );
    $requete->execute([
        'nom'          => $nom,
        'email'        => $email,
        'mot_de_passe' => $motDePasseHache,
        'role'         => 'client',
    ]);

    return (int) $pdo->lastInsertId();
}

/**
 * Vérifie l'e-mail et le mot de passe.
 * Retourne l'utilisateur si les identifiants sont corrects, sinon null.
 */
function authentifierUtilisateur(PDO $pdo, string $email, string $motDePasse): ?array
{
    $utilisateur = trouverUtilisateurParEmail($pdo, $email);

    if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        return $utilisateur;
    }
    return null;
}
