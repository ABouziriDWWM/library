# 📚 Système de Gestion de Bibliothèque

Un système complet de gestion de bibliothèque développé en PHP avec MySQL, permettant la gestion des auteurs, livres et emprunts.

## 🎯 Fonctionnalités

### 👥 Gestion des Auteurs
- ✅ Affichage de la liste des auteurs avec pagination
- 🔍 Recherche par nom, prénom ou nationalité
- ➕ Ajout de nouveaux auteurs
- ✏️ Modification des informations d'auteurs existants
- 🗑️ Suppression d'auteurs

### 📖 Gestion des Livres
- 📋 Catalogue des livres avec pagination
- 🔍 Recherche par titre ou auteur
- 🏷️ Filtrage par catégorie et disponibilité
- ➕ Ajout de nouveaux livres au catalogue
- ✏️ Modification des informations des livres
- 🗑️ Suppression de livres du catalogue
- 📊 Gestion automatique de la disponibilité

### 📝 Gestion des Emprunts
- 📋 Liste des emprunts avec pagination
- 🔍 Recherche par emprunteur, titre ou auteur
- 🏷️ Filtrage par statut (en cours, retournés, en retard)
- ➕ Création de nouveaux emprunts
- ✏️ Modification des emprunts existants
- ✅ Marquage des livres comme retournés
- 🗑️ Suppression d'emprunts
- 🔄 Gestion automatique de la disponibilité des livres

## 🛠️ Technologies Utilisées

- **Backend** : PHP 7.4+
- **Base de données** : MySQL 5.7+
- **Frontend** : HTML5, CSS3
- **Serveur** : Apache (WAMP/XAMPP)

## 📋 Prérequis

- WAMP, XAMPP ou serveur Apache avec PHP et MySQL
- PHP 7.4 ou version supérieure
- MySQL 5.7 ou version supérieure
- Extension PDO PHP activée

## 🚀 Installation

### 1. Cloner le projet
```bash
git clone [url-du-repo]
cd library
```

### 2. Configuration de la base de données

1. **Créer la base de données** :
   - Ouvrir phpMyAdmin ou votre client MySQL
   - Importer le fichier `database.sql`
   - Ou exécuter les commandes SQL du fichier

2. **Configuration de la connexion** :
   - Ouvrir le fichier `config.php`
   - Modifier les paramètres de connexion si nécessaire :
   ```php
   $host = 'localhost';        // Serveur MySQL
   $dbname = 'library';        // Nom de la base de données
   $username = 'root';         // Nom d'utilisateur MySQL
   $password = '';             // Mot de passe MySQL
   ```

### 3. Déploiement
- Placer les fichiers dans le répertoire web de votre serveur
- Pour WAMP : `C:\wamp64\www\projets\library\`
- Pour XAMPP : `C:\xampp\htdocs\library\`

### 4. Accès à l'application
Ouvrir votre navigateur et aller à :
```
http://localhost/projets/library/
```

## 📁 Structure du Projet

```
library/
├── 📄 index.php              # Page d'accueil
├── 👥 auteurs.php            # Gestion des auteurs
├── 📖 livres.php             # Gestion des livres
├── 📝 emprunts.php           # Gestion des emprunts
├── ✏️ modifier_auteur.php    # Modification d'auteur
├── ✏️ modifier_livre.php     # Modification de livre
├── ✏️ modifier_emprunt.php   # Modification d'emprunt
├── ⚙️ config.php             # Configuration base de données
├── 🗄️ database.sql          # Structure et données de test
├── 🎨 style.css              # Styles CSS
├── 🔧 debug_emprunt.php      # Script de débogage
└── 📖 README.md              # Documentation
```

## 🗄️ Structure de la Base de Données

### Table `auteurs`
- `id_auteur` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `nom` (VARCHAR(100), NOT NULL)
- `prenom` (VARCHAR(100), NOT NULL)
- `date_naissance` (DATE)
- `nationalite` (VARCHAR(50))

### Table `livres`
- `id_livre` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `titre` (VARCHAR(200), NOT NULL)
- `id_auteur` (INT, FOREIGN KEY)
- `categorie` (VARCHAR(50))
- `isbn` (VARCHAR(13))
- `annee_publication` (INT)
- `disponible` (BOOLEAN, DEFAULT TRUE)

### Table `emprunts`
- `id_emprunt` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `id_livre` (INT, FOREIGN KEY)
- `nom_emprunteur` (VARCHAR(100), NOT NULL)
- `email_emprunteur` (VARCHAR(150), NOT NULL)
- `date_emprunt` (DATE, NOT NULL)
- `date_retour_prevue` (DATE, NOT NULL)
- `date_retour_effective` (DATE)

## 🎮 Utilisation

### Navigation
L'application dispose d'une navigation simple avec 4 sections principales :
- **Accueil** : Vue d'ensemble et accès rapide
- **Auteurs** : Gestion complète des auteurs
- **Livres** : Gestion du catalogue
- **Emprunts** : Gestion des prêts

### Fonctionnalités Principales

#### Ajouter un Auteur
1. Aller dans la section "Auteurs"
2. Remplir le formulaire d'ajout
3. Cliquer sur "Ajouter l'auteur"

#### Ajouter un Livre
1. Aller dans la section "Livres"
2. Sélectionner un auteur existant
3. Remplir les informations du livre
4. Cliquer sur "Ajouter le livre"

#### Créer un Emprunt
1. Aller dans la section "Emprunts"
2. Sélectionner un livre disponible
3. Renseigner les informations de l'emprunteur
4. Définir les dates d'emprunt et de retour
5. Cliquer sur "Créer l'emprunt"

#### Retourner un Livre
1. Dans la liste des emprunts, cliquer sur "Retourner"
2. Le livre devient automatiquement disponible

## 🔧 Débogage

Un script de débogage est disponible pour vérifier la structure de la base de données :
```
http://localhost/projets/library/debug_emprunt.php
```

Ce script affiche :
- La structure de la table `emprunts`
- Les données existantes
- Le test des requêtes SQL

## 🛡️ Sécurité

- Utilisation de requêtes préparées PDO pour éviter les injections SQL
- Échappement des données avec `htmlspecialchars()`
- Validation des données côté serveur
- Gestion d'erreurs avec try-catch

## 🐛 Résolution de Problèmes

### Erreur de connexion à la base de données
- Vérifier les paramètres dans `config.php`
- S'assurer que MySQL est démarré
- Vérifier que la base de données `library` existe

### Page blanche ou erreur 500
- Activer l'affichage des erreurs PHP
- Vérifier les logs d'erreur Apache
- Utiliser le script `debug_emprunt.php`

### Problème avec les emprunts
- Vérifier que la colonne `email_emprunteur` existe
- Utiliser le script de débogage pour diagnostiquer

## 📝 Données de Test

Le fichier `database.sql` inclut des données de test :
- 5 auteurs célèbres
- 10 livres variés
- 4 emprunts d'exemple

## 🤝 Contribution

1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 👨‍💻 Auteur

Développé avec ❤️ pour l'apprentissage de PHP et MySQL.

---

**Note** : Ce projet est à des fins éducatives et de démonstration. Pour un usage en production, des améliorations de sécurité supplémentaires seraient nécessaires.