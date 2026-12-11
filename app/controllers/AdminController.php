<?php

class AdminController
{
    public static function liste(): void
    {
        $recherche = trim((string) ($_GET['recherche'] ?? ''));
        $utilisateurs = UtilisateurService::lister($recherche);

        Flight::render('admin/utilisateurs', [
            'utilisateurs' => $utilisateurs,
            'recherche' => $recherche,
        ]);
    }

    public static function changerRole(string $id): void
    {
        csrfVerifier($_POST['csrf'] ?? null);

        $role = trim((string) ($_POST['role'] ?? ''));
        $rolesAutorises = ['membre', 'gestionnaire', 'admin'];
        if (!in_array($role, $rolesAutorises, true)) {
            flash('erreur', 'Rôle inconnu');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        if ((int) $id === (int) idConnecte()) {
            flash('erreur', 'Vous ne pouvez pas changer votre propre rôle');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        $utilisateur = UtilisateurService::trouver((int) $id);
        if ($utilisateur === null) {
            Flight::notFound();
            return;
        }

        if ($utilisateur->role === 'admin' && $role !== 'admin' && UtilisateurService::compterAdmins() <= 1) {
            flash('erreur', 'Impossible de retirer le rôle du dernier administrateur.');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        UtilisateurService::changerRole((int) $id, $role);
        flash('succes', 'Rôle modifié. Le changement sera effectif à la prochaine connexion de la personne.');
        Flight::redirect('/admin/utilisateurs');
    }
}
