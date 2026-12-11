<?php

class CategorieController
{
    public static function liste()
    {
        afficher('categories/liste', [
            'titre' => 'Categories',
            'categories' => CategorieService::lister(),
            'nom' => '',
            'erreur' => '',
        ]);
    }

    public static function ajouter()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $erreur = '';

        if ($nom === '') {
            $erreur = 'Le nom est obligatoire';
        } elseif (CategorieService::nomExiste($nom)) {
            $erreur = 'Cette categorie existe deja';
        }

        if ($erreur !== '') {
            afficher('categories/liste', [
                'titre' => 'Categories',
                'categories' => CategorieService::lister(),
                'nom' => $nom,
                'erreur' => $erreur,
            ]);
            return;
        }

        CategorieService::creer($nom);
        flash('succes', 'Categorie ajoutee');
        Flight::redirect('/categories');
    }
}
