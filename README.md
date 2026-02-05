# 📝 WebCMS - Système de Gestion de Contenu

![PHP](https://img.shields.io/badge/PHP-8.2-blue)
![MySQL](https://img.shields.io/badge/MySQL-10.4-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4.x-purple)
![License](https://img.shields.io/badge/License-MIT-green)

Application web de gestion de contenu (CMS) complète développée avec architecture MVC en PHP. Système de blog professionnel avec backoffice SB Admin 2, éditeur WYSIWYG TinyMCE, validation email PHPMailer et gestion multi-rôles.

## ✨ Fonctionnalités

### 🔐 Système d'Authentification Complet
- ✅ Inscription avec validation email obligatoire (PHPMailer)
- ✅ Connexion sécurisée avec hashage bcrypt
- ✅ Récupération de mot de passe par email
- ✅ Gestion de profils utilisateur avec photo
- ✅ Système de tokens sécurisés

### 👥 Gestion Multi-Rôles
- **Admin** : Accès total (articles, catégories, commentaires, utilisateurs)
- **Auteur** : Création/édition de ses propres articles
- **Membre** : Consultation et commentaires uniquement

Détection automatique des changements de rôle avec modal Bootstrap.

### 📰 Gestion des Articles
- ✅ Création avec éditeur WYSIWYG (TinyMCE)
- ✅ Upload d'images sécurisé
- ✅ Système de brouillons/publications
- ✅ Catégorisation des articles
- ✅ Tags et mots-clés
- ✅ Recherche multi-critères

### 💬 Système de Commentaires
- ✅ Ajout de commentaires authentifiés
- ✅ Modération par les admins
- ✅ Suppression de commentaires inappropriés

### 📊 Dashboard Administrateur
- ✅ Statistiques en temps réel (SB Admin 2)
- ✅ Graphiques et métriques
- ✅ Gestion complète des utilisateurs
- ✅ Vue d'ensemble de l'activité

## 🛠️ Stack Technique

**Backend**
- PHP 8.2
- MySQL/MariaDB 10.4
- PDO avec requêtes préparées
- Architecture MVC

**Frontend**
- HTML5 / CSS3
- Bootstrap 4
- SB Admin 2 (template backoffice)
- JavaScript / jQuery

**Bibliothèques**
- **TinyMCE** : Éditeur WYSIWYG
- **PHPMailer 6.x** : Envoi d'emails (SMTP)
- **Bootstrap Icons** : Icônes

**Serveur**
- Apache 2.4
- XAMPP 8.2 (développement)

## 📁 Structure du Projet

```
webcms/
├── admin/                      # Backoffice (SB Admin 2)
│   ├── index.php              # Dashboard avec statistiques
│   ├── articles.php           # Gestion articles
│   ├── ajouter_article.php    # Création article
│   ├── modifier_article.php   # Édition article
│   ├── categories.php         # Gestion catégories
│   ├── commentaires.php       # Modération commentaires
│   ├── utilisateurs.php       # Gestion utilisateurs
│   ├── login.php              # Connexion admin
│   ├── profil.php             # Profil utilisateur
│   └── fonctions.php          # Logique métier
├── includes/
│   ├── bdd.php                # Connexion PDO
│   ├── token.php              # Gestion tokens
│   ├── check_role_simple.php  # Vérification rôles
│   ├── PHPMailer/             # Bibliothèque email
│   ├── tinymce/               # Éditeur WYSIWYG
│   └── webcms.sql             # Script BDD
├── img/
│   ├── images_articles/       # Images articles
│   └── photo_profil/          # Photos utilisateurs
├── index.php                  # Page d'accueil publique
├── article.php                # Détail article
├── search.php                 # Recherche articles
├── login.php                  # Connexion
├── register.php               # Inscription
├── profil.php                 # Profil utilisateur
├── modifier_profil.php        # Édition profil
├── mes_articles.php           # Articles de l'utilisateur
├── proposer_article.php       # Proposition article (auteur)
├── password.php               # Récupération mot de passe
├── new_password.php           # Nouveau mot de passe
├── verification.php           # Validation email
└── fonctions.php              # Fonctions globales
```

## 📊 Base de Données

### Table UTILISATEURS
```sql
- id_utilisateur (PK, AUTO_INCREMENT)
- nom_utilisateur, prenom_utilisateur
- email_utilisateur (UNIQUE)
- password_utilisateur (bcrypt)
- username (UNIQUE)
- role_utilisateur (VARCHAR 50) - Admin/Auteur/Membre
- photo_utilisateur (TEXT, NULL)
- token_utilisateur (VARCHAR 100)
- validation_email_utilisateur (INT 1) - 0=non validé, 1=validé
```

### Table ARTICLES
```sql
- id_article (PK, AUTO_INCREMENT)
- titre_article
- date_article
- contenu_article (TEXT - HTML TinyMCE)
- tags_article (VARCHAR 256)
- statut_article (VARCHAR 100) - "Publié" ou "Brouillon"
- image_article (VARCHAR 255)
- id_categorie (FK → categories)
- id_auteur (FK → utilisateurs)
```

### Table COMMENTAIRES
```sql
- id_commentaire (PK, AUTO_INCREMENT)
- contenu_commentaire (TEXT)
- date_commentaire
- id_article (FK)
- id_utilisateur (FK)
```

### Table CATEGORIES
```sql
- id_categorie (PK, AUTO_INCREMENT)
- nom_categorie (VARCHAR 250)
```

## 🚀 Installation

### Prérequis
- PHP 8.2 ou supérieur
- MySQL 5.7+ / MariaDB 10.4+
- Apache avec mod_rewrite
- XAMPP recommandé

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone https://github.com/kerim/webcms.git
cd webcms
```

2. **Placer dans le répertoire web**
```bash
# Pour XAMPP
cp -r . C:/xampp/htdocs/webcms/
```

3. **Créer la base de données**
- Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`
- Créer une nouvelle base : `webcms`
- Importer le fichier : `includes/webcms.sql`

4. **Configurer la connexion BDD**
Éditer `includes/bdd.php` :
```php
$host = 'localhost';
$dbname = 'webcms';
$username = 'root';
$password = '';
```

5. **Configurer PHPMailer (optionnel)**
Éditer `includes/PHPMailer/sendmail.php` :
```php
$mail->Host = 'smtp.gmail.com';
$mail->Username = 'votre-email@gmail.com';
$mail->Password = 'votre-app-password';
$mail->Port = 587;
```

**Note** : Générer un [App Password Gmail](https://support.google.com/accounts/answer/185833)

6. **Créer les dossiers d'upload**
```bash
mkdir -p img/images_articles
mkdir -p img/photo_profil
chmod 755 img/images_articles
chmod 755 img/photo_profil
```

7. **Accéder à l'application**
- Front : `http://localhost/webcms/index.php`
- Admin : `http://localhost/webcms/admin/index.php`

### Comptes de test

**Admin**
- Email : `admin@webcms.com`
- Mot de passe : (voir dans la BDD après import)

**Membre**
- Email : `membre@webcms.com`
- Mot de passe : (voir dans la BDD après import)

## 💻 Utilisation

### Créer un article (Admin/Auteur)

1. Connexion → Admin/Backoffice
2. **Articles** → **Ajouter un article**
3. Remplir le formulaire :
   - Titre
   - Catégorie
   - Tags (séparés par virgules)
   - Contenu (éditeur TinyMCE)
   - Image (upload)
4. Choisir statut : **Publié** ou **Brouillon**
5. Enregistrer

### Gérer les utilisateurs (Admin)

1. **Utilisateurs** → Liste complète
2. Modifier le rôle d'un utilisateur
3. Le système détecte automatiquement le changement
4. L'utilisateur voit une notification au prochain chargement

### Modérer les commentaires (Admin)

1. **Commentaires** → Liste de tous les commentaires
2. Voir : auteur, article, date
3. Supprimer les commentaires inappropriés

### Publier un article (Auteur)

1. **Mes Articles** → **Proposer un article**
2. Créer l'article
3. Statut : **Brouillon** (en attente validation admin)
4. Admin peut publier l'article

## 🔒 Sécurité

### ✅ Mesures Implémentées
- Requêtes préparées PDO (injection SQL)
- Hashage bcrypt (password_hash/verify)
- Output escaping (htmlspecialchars)
- Validation serveur des formulaires
- Vérification MIME type des images
- Renommage sécurisé des fichiers uploadés
- Tokens de validation email uniques
- Sessions sécurisées
- Contrôle d'accès par rôle (RBAC)

### ⚠️ Améliorations Recommandées
- Protection CSRF (tokens sur formulaires)
- Rate limiting (prévention brute force)
- 2FA (authentification à deux facteurs)
- Logs d'activité
- HTTPS en production
- Limites de taille d'upload renforcées
- Content Security Policy (CSP)

## 🎨 Personnalisation

### Changer les couleurs SB Admin 2

Éditer les variables dans `admin/css/sb-admin-2.css` :
```css
:root {
  --primary: #4e73df;    /* Bleu principal */
  --success: #1cc88a;    /* Vert */
  --info: #36b9cc;       /* Cyan */
  --warning: #f6c23e;    /* Jaune */
  --danger: #e74a3b;     /* Rouge */
}
```

### Configurer TinyMCE

Éditer `includes/tinymce/tinymce.init.js` :
```javascript
tinymce.init({
  selector: 'textarea',
  plugins: 'link image code',
  toolbar: 'undo redo | bold italic | alignleft aligncenter'
});
```

## 📝 Développement

### Ajouter une catégorie

1. Admin → **Catégories**
2. **Ajouter une catégorie**
3. Nom de la catégorie
4. Enregistrer

### Ajouter un nouveau rôle

1. Modifier `includes/webcms.sql` :
```sql
ALTER TABLE utilisateurs 
MODIFY role_utilisateur VARCHAR(50) DEFAULT 'Membre';
```

2. Ajouter la logique dans `includes/check_role_simple.php`

### Activer le mode debug

Dans `includes/bdd.php` :
```php
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 🐛 Problèmes Courants

### Les emails ne s'envoient pas
- Vérifier les credentials SMTP dans `PHPMailer/sendmail.php`
- Utiliser un App Password Gmail
- Vérifier que `allow_url_fopen` est activé dans `php.ini`

### Les images ne s'affichent pas
- Vérifier les permissions des dossiers `img/`
- Chemin relatif correct : `img/images_articles/`
- Vérifier que `GD` est activé dans PHP

### Erreur "Access Denied"
- Vérifier les credentials dans `includes/bdd.php`
- Créer l'utilisateur MySQL si nécessaire
- Importer `webcms.sql`

### TinyMCE ne charge pas
- Vérifier que `/includes/tinymce/` existe
- Chemin correct dans `ajouter_article.php`
- Connexion internet (CDN)

## 🎯 Roadmap

### Fonctionnalités Futures
- [ ] API REST pour application mobile
- [ ] Système de thèmes/templates
- [ ] Traduction multilingue (i18n)
- [ ] Planification de publications
- [ ] Statistiques avancées (Google Analytics)
- [ ] Export PDF des articles
- [ ] Notifications push
- [ ] Intégration réseaux sociaux
- [ ] Version Progressive Web App (PWA)
- [ ] Système de révisions d'articles

### Améliorations Techniques
- [ ] Migration vers PHP 8.3
- [ ] Tests unitaires (PHPUnit)
- [ ] CI/CD (GitHub Actions)
- [ ] Docker containerization
- [ ] Cache Redis
- [ ] Lazy loading images
- [ ] Compression assets (Webpack)

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir [LICENSE](LICENSE) pour plus de détails.

## 👨‍💻 Auteur

**kerim** - Étudiant BTS SIO SLAM 2ème année  
🏢 Alternance : Abby Ambers  
📧 Contact : [kocakerim98@gmail.com]  
🌐 Portfolio : [webkmagency.fr](https://webkmagency.fr)

## 🙏 Remerciements

- [Start Bootstrap](https://startbootstrap.com/) - Template SB Admin 2
- [TinyMCE](https://www.tiny.cloud/) - Éditeur WYSIWYG
- [PHPMailer](https://github.com/PHPMailer/PHPMailer) - Envoi d'emails
- [Bootstrap](https://getbootstrap.com/) - Framework CSS
- Formation BTS SIO SLAM
- Abby Ambers pour l'accompagnement

---

⭐ **Si ce projet vous a aidé, n'hésitez pas à lui donner une étoile !**

💬 **Des questions ?** Ouvrez une [issue](https://github.com/kerim/webcms/issues)
