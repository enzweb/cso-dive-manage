# CSO Dive Manage - Gestion de matériel de plongée

Application de gestion de matériel basée sur Snipe-IT, francisée et adaptée pour le club de plongée CSO.

## 🇫🇷 Francisation

L'application a été francisée en dur dans les fichiers Blade pour alléger le code et faciliter les modifications futures. Les fichiers de traduction se trouvent dans `resources/lang/fr/` mais le texte principal est directement intégré dans les vues.

## 🚀 Déploiement

### Option 1: Docker (Recommandé pour nouveaux déploiements)

L'application est configurée pour fonctionner avec Docker Compose.

1. **Cloner le repository**
```bash
git clone https://github.com/VOTRE_PSEUDO/cso-dive-manage.git
cd cso-dive-manage
```

2. **Configurer l'environnement**
```bash
cp .env.example .env
# Éditer .env avec vos configurations (base de données, email, etc.)
```

3. **Lancer avec Docker Compose**
```bash
docker-compose up -d
```

L'application sera accessible sur `http://localhost:8000` (ou le port configuré dans `APP_PORT`).

### Option 2: Déploiement manuel sur serveur (Architecture actuelle : Caddy + PHP-FPM + MySQL)

#### Prérequis serveur (Architecture Caddy + PHP-FPM + MySQL)

- **PHP 8.2+** avec extensions :
  - php-curl, php-fileinfo, php-iconv, php-json
  - php-mbstring, php-pdo, php-xml, php-zip
  - php-gd, php-mysql, php-fpm

- **Base de données** : MySQL 5.7+ ou MariaDB 10.3+
- **Serveur web** : Caddy (avec HTTPS automatique)
- **Composer** et **Node.js 18+** avec npm

#### Installation

1. **Transférer les fichiers** sur le serveur (via WinSCP, FTP, etc.)

2. **Installer les dépendances**
```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
nano .env  # Éditer avec vos configurations
```

4. **Générer la clé application**
```bash
php artisan key:generate
```

5. **Exécuter les migrations**
```bash
php artisan migrate --seed
```

6. **Configurer les permissions**
```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

7. **Configurer le serveur web**

**Caddy** : Utiliser le fichier `Caddyfile.example` fourni :

```bash
# Copier et adapter la configuration
sudo cp Caddyfile.example /etc/caddy/Caddyfile
# Éditer pour remplacer votre-domaine.com et votre-email@exemple.com
sudo nano /etc/caddy/Caddyfile

# Redémarrer Caddy
sudo systemctl restart caddy
```

Ou créer manuellement `/etc/caddy/Caddyfile` :

```caddy
votre-domaine.com {
  bind 0.0.0.0
  encode gzip

  root * /var/www/cso-dive-manage/public
  php_fastcgi unix//run/php/php8.2-fpm.sock
  file_server

  tls {
    issuer acme {
      email votre-email@exemple.com
      disable_tlsalpn_challenge
    }
  }
}
```

**Apache** : Le fichier `.htaccess` est déjà présent à la racine de `public/`.

**Nginx** : Configurer le vhost pour pointer vers le dossier `public/` avec la configuration Laravel standard.

## 📁 Structure du projet

- `resources/views/` - Vues Blade francisées
- `resources/lang/fr/` - Fichiers de traduction complémentaires
- `docker-compose.yml` - Configuration Docker pour déploiement
- `Caddyfile.example` - Configuration Caddy exemple pour déploiement
- `public/` - Racine web de l'application
- `storage/` - Stockage des logs, uploads, cache (à protéger)

## 🏗️ Architecture actuelle (Production)

L'application est actuellement déployée avec l'architecture suivante :

- **Serveur web** : Caddy avec HTTPS automatique (Let's Encrypt)
- **Domaine** : cso-dive-manage.duckdns.org
- **PHP** : PHP-FPM 8.2 via socket Unix
- **Base de données** : MySQL
- **Emplacement application** : `/var/www/cso-dive-manage/public`
- **PWA NFC** : `/home/enzweb/nfc` (application statique)

**Configuration Caddy actuelle** :
- Bridge NFC Laravel via `/nfc-bridge*`
- PWA statique sous `/nfc*`
- Fallback Laravel pour tout le reste (racine `/`)

## 🔧 Configuration

### Base de données

Modifier les variables dans `.env` :
```
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=snipeit
DB_USERNAME=snipeit_user
DB_PASSWORD=votre_mot_de_passe
```

### Email

Configurer les paramètres SMTP dans `.env` pour les notifications :
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.votre-fournisseur.com
MAIL_PORT=587
MAIL_USERNAME=votre_email
MAIL_PASSWORD=votre_mot_de_passe
```

## 🔄 Mises à jour

Pour mettre à jour l'application après un pull Git :

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate
npm install
npm run build
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📦 Sauvegardes

Les sauvegardes de base de données sont gérées par le package Spatie Backup. Configurez-les dans `config/backup.php`.

Pour effectuer une sauvegarde manuelle :
```bash
php artisan backup:run
```

## 🐛 Dépannage

### Erreur 500
- Vérifier les permissions sur `storage/` et `bootstrap/cache/`
- Vérifier que `.env` existe et est configuré
- Consulter `storage/logs/laravel.log`

### Base de données inaccessible
- Vérifier les credentials dans `.env`
- S'assurer que le service MySQL/MariaDB est démarré

### Assets manquants
- Relancer `npm run build`
- Vider le cache : `php artisan cache:clear`

## 📝 Notes de développement

Cette version de CSO Dive Manage est basée sur Snipe-IT v6.x avec Laravel 11. Les modifications principales sont :
- Francisation complète de l'interface
- Adaptation du vocabulaire pour le contexte plongée
- Simplification du système de langues (texte en dur dans les vues)

## 📄 Licence

Basé sur Snipe-IT (AGPL-3.0-or-later). Voir le fichier LICENSE pour les détails.
