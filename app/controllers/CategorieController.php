<?php

class CategorieController
{
    public static function liste()
    {
        afficher('categories/liste', [
            'titre' => 'Categories',
            'categories' => Categorie::lister(Flight::db()),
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
        } elseif (Categorie::nomExiste(Flight::db(), $nom)) {
            $erreur = 'Cette categorie existe deja';
        }

        if ($erreur !== '') {
            afficher('categories/liste', [
                'titre' => 'Categories',
                'categories' => Categorie::lister(Flight::db()),
                'nom' => $nom,
                'erreur' => $erreur,
            ]);
            return;
        }

        Categorie::creer(Flight::db(), $nom);
        flash('succes', 'Categorie ajoutee');
        Flight::redirect('/categories');
    }
}
