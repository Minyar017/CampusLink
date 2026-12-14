# CampusLink — version sécurisée et organisée

## Modifications principales

- Chaque contenu principal peut être associé à son auteur (`User`) :
  - Annonce
  - Événement
  - Ressource
  - Question
  - Réponse
  - Commentaire
- Les nouveaux contenus prennent automatiquement l'utilisateur connecté comme auteur.
- Un utilisateur ne peut modifier ou supprimer que son propre contenu.
- Les autres utilisateurs peuvent consulter le contenu et, pour le forum, ajouter des réponses/commentaires.
- Les boutons Modifier/Supprimer sont affichés uniquement au propriétaire dans Twig.
- La sécurité est aussi contrôlée dans les Controllers : masquer un bouton ne suffit pas.
- Les réponses et commentaires affichent leur auteur et leur date.
- Ajout d'un profil utilisateur avec photo.
- Ajout d'une page de profil publique et d'une page de modification du profil.
- Ajout du stockage des photos dans `public/uploads/profiles`.
- Correction du mapping Doctrine de `Commentaire`.
- Correction du formulaire `RessourceType` qui ajoutait deux fois le champ `fichier`.
- Les dates de publication ne sont plus modifiables via les formulaires.
- Les favoris restent personnels à l'utilisateur connecté.
- Ajout des routes d'édition/suppression des réponses avec contrôle du propriétaire.

## Migration

Après installation, lancer :

```bash
php bin/console doctrine:migrations:migrate
```

La migration `Version20261205010600.php` ajoute les colonnes `user_id` aux contenus et `photo` à `user`.

Les anciennes données peuvent avoir `user_id = NULL`. Elles restent consultables mais ne peuvent pas être modifiées/supprimées par un utilisateur, car elles n'ont pas de propriétaire identifié.

## Tests utiles

```bash
php bin/console lint:twig templates
php bin/console lint:yaml config --parse-tags
php bin/console doctrine:mapping:info
php bin/console doctrine:schema:validate
php bin/console debug:router
```

`doctrine:schema:validate` nécessite un driver PDO MySQL/MariaDB installé et une base accessible.

## Uploads

Créer/laisser les dossiers :

```text
public/uploads/profiles
public/uploads/ressources
```

Les paramètres sont configurés dans `config/services.yaml`.

## Règle métier

```text
Utilisateur connecté
        |
        +--> crée son contenu
        |
        +--> propriétaire
        |       +--> modifier
        |       +--> supprimer
        |
        +--> autre utilisateur
                +--> consulter
                +--> répondre/commenter selon la fonctionnalité
```
