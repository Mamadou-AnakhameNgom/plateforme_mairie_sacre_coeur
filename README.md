# Plateforme de Gestion de l'État Civil - Commune de Sacré-Cœur

Ce projet permet de dématérialiser la déclaration de naissance et la demande d'extraits au sein de la mairie de Sacré-Cœur.

##  Guide d'utilisation (Parcours Utilisateur)

### 1. Inscription et Connexion
* Cliquez sur **Déclarer** : une page de connexion s'affiche.
* Si vous n'avez pas de compte, cliquez sur **S'inscrire** en bas de la page.
* Connectez-vous ensuite avec vos nouveaux identifiants.

### 2. Déclaration de Naissance (Obligatoire)
* **Attention :** Vous ne pouvez pas demander d'extrait sans avoir déclaré l'enfant au préalable.
* Remplissez le formulaire de déclaration.
* **Important :** Le numéro de registre est obligatoire et doit être mémorisé.
* Cliquez sur **Envoyer** pour enregistrer les données dans la base de la mairie.

### 3. Demande d'Extrait
* Revenez à l'accueil et remplissez le formulaire de demande.
* Précisez bien le **numéro de registre** correspondant à l'enfant déclaré.
* Validez pour générer l'envoi de la demande.

### 4. Espace Administrateur (Gestion Mairie)
* Cliquez sur le bouton **Administrateur** en haut de la page de demande.
* Une page **login** apparaitra et vous inserez login: "admin" et password: "admin123"
* Accédez au **Tableau de Bord** (Dashboard).
* Vous y verrez toutes les données (nom du demandeur, nom de l'enfant, date de naissance, etc.).

### 5. Génération et Envoi
* Cliquez sur **Générer un PDF** pour créer l'extrait officiel.
* Une fois le PDF affiché, vous pouvez l'envoyer directement au demandeur via **WhatsApp** ou **Email**.

## Installation Technique
1. Importer le fichier `mairie.sql` dans votre base de données MySQL.
2. Configurer les accès dans `config.php`.
3. Assurez-vous que le dossier `fpdf/` est présent à la racine.
