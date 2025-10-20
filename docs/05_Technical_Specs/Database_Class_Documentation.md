# 📖 Documentation Technique - Classe Database

**Projet :** HelloCard  
**Auteur :** Oriane Barreau  
**Formation :** Développeur Web et Web Mobile (DWWM)

---

## 📋 Table des matières

1. [Contexte et problématique](#1-contexte-et-problématique)
2. [Gestion des variables d'environnement (.env)](#2-gestion-des-variables-denvironnement-env)
3. [Gestion des dépendances avec Composer](#3-gestion-des-dépendances-avec-composer)
4. [Architecture de la classe Database](#4-architecture-de-la-classe-database)
5. [Options PDO expliquées](#5-options-pdo-expliquées)
6. [Gestion des erreurs et sécurité](#6-gestion-des-erreurs-et-sécurité)
7. [Authentification JWT](#7-authentification-jwt)
8. [Questions potentielles du jury](#8-questions-potentielles-du-jury)

---

## 1. Contexte et problématique

### 1.1 Situation initiale

**Problème :**  
Les identifiants de connexion MySQL étaient hardcodés dans le code source :

```php
private $password = "monJoJodam<31!109";
```

**Conséquences :**

- ❌ **Sécurité :** Si le code est publié sur GitHub, les mots de passe sont exposés
- ❌ **Non-conformité OWASP A05:2021** (Security Misconfiguration)
- ❌ **Maintenabilité :** Changement de mot de passe = modification du code
- ❌ **Environnements multiples :** Impossible d'avoir des configs différentes (dev/prod)

### 1.2 Solution retenue

**Migration vers un fichier `.env` avec la bibliothèque `vlucas/phpdotenv`**

**Avantages :**

- ✅ Credentials hors du code versionné (via `.gitignore`)
- ✅ Conforme à la méthodologie **12 Factor App**
- ✅ Standard industrie (Laravel, Symfony, Node.js)
- ✅ Validation automatique des variables requises

### 1.3 Alternatives étudiées et écartées

| Solution             | Avantages                           | Inconvénients                                     | Décision      |
| -------------------- | ----------------------------------- | ------------------------------------------------- | ------------- |
| **Constantes PHP**   | Simple                              | Reste dans le code versionné                      | ❌ Écarté     |
| **parse_ini_file()** | Natif PHP                           | Pas de validation, moins sécurisé                 | ❌ Écarté     |
| **getenv() natif**   | Pas de dépendance                   | Nécessite config serveur (difficile en mutualisé) | ❌ Écarté     |
| **vlucas/phpdotenv** | Standard, validation, documentation | Dépendance externe                                | ✅ **Retenu** |

---

## 2. Gestion des variables d'environnement (.env)

### 2.1 Qu'est-ce qu'un fichier .env ?

**Définition :**  
Un fichier texte contenant des **variables d'environnement** sous forme de paires clé=valeur pour configurer l'application sans modifier le code.

**Format :**

```bash
DB_HOST=localhost
DB_PASSWORD=monMotDePasse
```

**Utilisation dans le code :**

```php
$password = $_ENV['DB_PASSWORD'];  // Retourne "monMotDePasse"
```

### 2.2 Structure du fichier .env

```bash
# ====================================================
# HelloCard - Environment Configuration
# WARNING: Never commit this file to Git!
# ====================================================

# Database credentials (MySQL on o2switch)
DB_HOST=localhost
DB_NAME=baor1819_hellocard
DB_USER=baor1819_hc_m4ster
DB_PASSWORD=monJoJodam<31!109
DB_CHARSET=utf8mb4

# JWT configuration (JSON Web Token for authentication)
JWT_SECRET=8aF3kL9mP2qR5sT8vX1wY4zA6cE9hJ2lN5oQ8rU1tV4xZ7
JWT_ALGORITHM=HS256
JWT_EXPIRATION=604800
JWT_ISSUER=HelloCard

# Application URLs
FRONTEND_URL=https://hellocard.ecographiste.fr
ADMIN_URL=https://wave.ecographiste.fr
API_URL=https://hellocard.ecographiste.fr/api

# Application settings
APP_ENV=production
APP_DEBUG=false
APP_NAME=HelloCard
APP_TIMEZONE=Europe/Paris

# Email configuration (SMTP settings)
MAIL_HOST=hellocard.ecographiste.fr
MAIL_PORT=465
MAIL_USERNAME=no-reply@hellocard.ecographiste.fr
MAIL_PASSWORD=4EW58mpKA2#By22
MAIL_FROM_ADDRESS=no-reply@hellocard.ecographiste.fr
MAIL_FROM_NAME=HelloCard
MAIL_ENCRYPTION=ssl
```

### 2.3 Explication des variables clés

#### DB_CHARSET=utf8mb4

**Pourquoi utf8mb4 et pas utf8 ?**

| Charset   | Caractères supportés | Emojis ?        | Bytes max |
| --------- | -------------------- | --------------- | --------- |
| `utf8`    | 3 bytes max          | ❌ Non          | 3         |
| `utf8mb4` | 4 bytes max          | ✅ Oui (😀👍💯) | 4         |

**Explication technique :**  
MySQL appelle `utf8` ce qui est en réalité `utf8mb3` (limité à 3 bytes). Les emojis et certains caractères chinois nécessitent 4 bytes. `utf8mb4` est la vraie implémentation UTF-8 complète.

**Justification :**  
"J'ai choisi utf8mb4 pour supporter les emojis et caractères internationaux, conformément aux bonnes pratiques modernes."

#### JWT_SECRET (clé aléatoire)

**Pourquoi une clé longue et aléatoire ?**

- Si un attaquant devine la clé → il peut créer des faux tokens JWT
- 64 caractères aléatoires = 2^384 possibilités = impossible à brute-force
- Génération : https://randomkeygen.com/ (section "CodeIgniter Encryption Keys")

#### APP_DEBUG (mode debug)

**En DÉVELOPPEMENT (local) :**

```bash
APP_ENV=development
APP_DEBUG=true
```

→ Affiche les erreurs détaillées pour débugger

**En PRODUCTION (serveur) :**

```bash
APP_ENV=production
APP_DEBUG=false
```

→ Cache les erreurs (sinon un pirate voit la structure de la BDD)

**Utilisation dans le code :**

```php
if ($_ENV['APP_DEBUG'] === 'true') {
    echo "Erreur SQL : " . $e->getMessage();  // Détails complets
} else {
    echo "Une erreur est survenue";  // Message générique
}
```

### 2.4 Sécurisation du .env

#### Fichier .gitignore

```bash
# Sensitive files (never commit)
.env
.env.local
.env.*.local
*.log

# Composer dependencies
vendor/

# Uploads
uploads/

# Cache
cache/

# System files
.DS_Store
Thumbs.db
```

**Pourquoi ne pas commiter .env ?**

- Contient des mots de passe en clair
- Si publié sur GitHub → credentials exposés publiquement
- Impossible de supprimer complètement de l'historique Git

#### Fichier .env.example

**Créer un fichier `.env.example` (sans vraies valeurs) :**

```bash
DB_HOST=localhost
DB_NAME=votre_base_de_donnees
DB_USER=votre_utilisateur_mysql
DB_PASSWORD=votre_mot_de_passe_mysql
JWT_SECRET=generer_une_cle_aleatoire_64_caracteres
```

**Utilité :**  
Les autres développeurs savent quelles variables sont nécessaires sans voir les vraies valeurs.

#### Permissions serveur

**Sur le serveur o2switch :**

```bash
chmod 600 .env  # Lecture/écriture propriétaire uniquement
```

---

## 3. Gestion des dépendances avec Composer

### 3.1 Qu'est-ce que Composer ?

**Définition :**  
Gestionnaire de dépendances pour PHP (équivalent de npm pour Node.js, pip pour Python).

**Problème sans Composer :**

- Téléchargement manuel de chaque bibliothèque
- Gestion manuelle des mises à jour
- Vérification manuelle des conflits de versions
- Pas d'autoloading (include/require partout)

**Solution avec Composer :**

```bash
composer require vlucas/phpdotenv
```

- Télécharge automatiquement phpdotenv
- Installe toutes ses dépendances
- Génère un fichier `autoload.php` (chargement automatique)
- Gère les versions compatibles

### 3.2 Dépendances du projet

**Installation :**

```bash
composer require vlucas/phpdotenv  # Variables d'environnement
composer require firebase/php-jwt   # Authentification JWT
```

**Dépendances installées :**

- `vlucas/phpdotenv` v5.6.2
- `firebase/php-jwt` v6.11.1
- `phpmailer/phpmailer` v6.10.0
- `dompdf/dompdf` v3.1.2

### 3.3 Fichier composer.json

```json
{
  "name": "hellocard/backend",
  "description": "HelloCard Backend API - Business card generator",
  "type": "project",
  "license": "proprietary",
  "authors": [
    {
      "name": "Oriane Barreau",
      "email": "contact@ecographiste.fr"
    }
  ],
  "require": {
    "php": ">=8.0",
    "vlucas/phpdotenv": "^5.5",
    "firebase/php-jwt": "^6.11"
  },
  "autoload": {
    "psr-4": {
      "App\\": "app/"
    }
  },
  "config": {
    "optimize-autoloader": true,
    "sort-packages": true
  }
}
```

**Explication des sections :**

#### Section "require"

```json
"require": {
    "php": ">=8.0",
    "vlucas/phpdotenv": "^5.5"
}
```

- `"php": ">=8.0"` → Nécessite PHP 8.0 minimum
- `"vlucas/phpdotenv": "^5.5"` → Nécessite version 5.5.x (compatible 5.6, 5.7... mais pas 6.0)

**Versionning sémantique (SemVer) :**

```
^5.5 = >=5.5.0 <6.0.0  (permet mises à jour mineures)
~5.5 = >=5.5.0 <5.6.0  (permet mises à jour patch)
5.5.0 = exactement 5.5.0
```

#### Section "autoload"

```json
"autoload": {
    "psr-4": {
        "App\\": "app/"
    }
}
```

**Dit à Composer :**  
Classes avec namespace `App\` → chercher dans dossier `app/`

**Exemple :**

```php
// Classe : App\Controllers\UserController
// Fichier : app/Controllers/UserController.php
```

**Après modification, régénérer :**

```bash
composer dump-autoload
```

### 3.4 Fichier composer.lock

**Contenu :**  
Versions EXACTES installées de toutes les dépendances.

```json
{
  "packages": [
    {
      "name": "vlucas/phpdotenv",
      "version": "v5.5.0",
      "source": {
        "type": "git",
        "url": "https://github.com/vlucas/phpdotenv.git",
        "reference": "1a7ea2afc49c3ee6d87061f5a233e3a035d0eae7"
      }
    }
  ]
}
```

**Pourquoi ce fichier est crucial ?**

**Sans composer.lock :**

```
Dev 1 : Installe phpdotenv v5.5.0 (stable)
Dev 2 : Installe phpdotenv v5.6.0 (nouvelle version)
→ Bugs différents selon l'environnement !
```

**Avec composer.lock :**

```
Tous les devs : phpdotenv v5.5.0 (même version)
→ Environnement identique partout
```

**À versionner sur Git :**

- ✅ `composer.json` (liste des dépendances)
- ✅ `composer.lock` (versions exactes)
- ❌ `vendor/` (code des bibliothèques)

### 3.5 Comment fonctionne l'autoload ?

**Sans autoload (ancien PHP) :**

```php
require_once 'vendor/vlucas/phpdotenv/src/Dotenv.php';
require_once 'vendor/vlucas/phpdotenv/src/Loader.php';
require_once 'vendor/vlucas/phpdotenv/src/Parser.php';
// ... 50 fichiers à inclure manuellement
```

**Avec autoload (Composer) :**

```php
require_once __DIR__ . '/vendor/autoload.php';

// Toutes les classes sont disponibles automatiquement !
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
```

**Fonctionnement en 3 étapes :**

1. **Composer génère une "map"** de toutes les classes :

   ```
   Dotenv\Dotenv → vendor/vlucas/phpdotenv/src/Dotenv.php
   Dotenv\Loader → vendor/vlucas/phpdotenv/src/Loader.php
   ```

2. **PHP demande une classe :**

   ```php
   $dotenv = Dotenv\Dotenv::createImmutable();
   ```

3. **L'autoloader charge automatiquement le bon fichier**

**Avantages :**

- Pas de `require` partout dans le code
- Lazy loading (chargement à la demande)
- Meilleure performance (ne charge que ce qui est utilisé)

---

## 4. Architecture de la classe Database

### 4.1 Le pattern Singleton

**Problème sans Singleton :**

```php
$db1 = new Database();  // Connexion 1
$db2 = new Database();  // Connexion 2
$db3 = new Database();  // Connexion 3
```

→ 3 connexions MySQL ouvertes = gaspillage de ressources

**Solution avec Singleton :**

```php
$db1 = Database::getConnection();  // Crée connexion
$db2 = Database::getConnection();  // Réutilise la même
$db3 = Database::getConnection();  // Réutilise la même
```

→ 1 seule connexion réutilisée = performances optimales

**Avantages du Singleton :**

1. Économie de ressources serveur
2. Évite les erreurs "Too many connections"
3. Pattern recommandé pour les connexions BDD
4. Cohérence des données (même transaction)

### 4.2 Structure complète de la classe

```php
<?php

/**
 * @file Database.php
 * @brief Database connection using environment variables
 * @details Singleton pattern with PDO and dotenv for security
 * @author Oriane Barreau
 * @version 2.0
 * @date 2024-10-16
 */

// Load Composer autoload
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

// Load environment variables
$dotenvPath = __DIR__ . '/../..';
if (file_exists($dotenvPath . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable($dotenvPath);
    $dotenv->load();
}

class Database
{
    private static $instance = null;

    private function __construct() {}

    public static function getConnection()
    {
        if (self::$instance === null) {
            try {
                $host = $_ENV['DB_HOST'] ?? 'localhost';
                $dbname = $_ENV['DB_NAME'] ?? 'baor1819_hellocard';
                $username = $_ENV['DB_USER'] ?? 'baor1819_hc_m4ster';
                $password = $_ENV['DB_PASSWORD'] ?? 'monJoJodam<31!109';
                $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

                $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => false
                ];

                self::$instance = new PDO($dsn, $username, $password, $options);

            } catch (PDOException $e) {
                error_log("Database connection error: " . $e->getMessage());

                if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
                    throw new Exception("DB Error: " . $e->getMessage());
                } else {
                    throw new Exception("Database connection failed");
                }
            }
        }

        return self::$instance;
    }

    public static function testConnection()
    {
        try {
            $pdo = self::getConnection();
            return $pdo !== null;
        } catch (Exception $e) {
            return false;
        }
    }

    private function __clone() {}

    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}
```

### 4.3 Explication ligne par ligne

#### Bloc 1 : Chargement de Composer (lignes 12-15)

```php
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}
```

**Explication :**

- `__DIR__` = Chemin absolu du dossier contenant `Database.php`
  - Exemple : `/home/baor1819/hellocard/back/app/Services/`
- `/../..` = Remonte de 2 niveaux vers `/home/baor1819/hellocard/back/`
- `file_exists()` = Vérifie que le fichier existe AVANT de le charger
- `require_once` = Charge 1 seule fois (évite doublons)

**Pourquoi cette vérification ?**  
Si Composer pas installé → évite erreur fatale

#### Bloc 2 : Chargement du .env (lignes 17-22)

```php
$dotenvPath = __DIR__ . '/../..';
if (file_exists($dotenvPath . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable($dotenvPath);
    $dotenv->load();
}
```

**Ligne par ligne :**

**Ligne 18 :** `$dotenvPath = __DIR__ . '/../..';`  
Stocke le chemin vers `/back/` dans une variable réutilisable

**Ligne 19 :** `if (file_exists($dotenvPath . '/.env'))`  
Vérifie que `.env` existe avant de le charger

**Ligne 20 :** `$dotenv = Dotenv\Dotenv::createImmutable($dotenvPath);`

**Pourquoi "Immutable" ?**

- Les variables ne peuvent pas être écrasées
- Si `DB_PASSWORD` déjà défini → refuse de le changer
- **Sécurité** : évite qu'un code malveillant modifie les credentials

**Alternative non recommandée :**

```php
$dotenv = Dotenv\Dotenv::createMutable($dotenvPath);  // ❌ Variables modifiables
```

**Ligne 21 :** `$dotenv->load();`

- Parse chaque ligne `CLÉ=VALEUR` du fichier .env
- Stocke dans `$_ENV['CLÉ']` et `$_SERVER['CLÉ']`

#### Bloc 3 : Variable statique (ligne 26)

```php
private static $instance = null;
```

**Décortiquons :**

1. **`private`** = Visible uniquement DANS la classe

   - Impossible d'y accéder : `Database::$instance` → ❌ Erreur

2. **`static`** = Appartient à la CLASSE, pas aux objets

   ```php
   // Sans static (normal) :
   $db1 = new Database();  // $db1->instance
   $db2 = new Database();  // $db2->instance (différent)

   // Avec static :
   Database::$instance  // Une seule variable partagée
   ```

3. **`$instance`** = Nom de la variable (stocke la connexion PDO)

4. **`= null`** = Valeur initiale (pas encore de connexion)

**Justification :**  
"`private static` garantit qu'il n'y a qu'une seule instance et empêche toute modification externe."

#### Bloc 4 : Constructeur privé (lignes 28-29)

```php
private function __construct() {}
```

**C'est quoi `__construct()` ?**  
Méthode spéciale appelée automatiquement lors de `new Database()`

**Pourquoi `private` ?**

```php
// Si constructeur public (normal) :
$db = new Database();  // ✅ Fonctionne

// Avec constructeur private :
$db = new Database();  // ❌ Erreur : Call to private constructor
```

**Objectif :**  
Forcer l'utilisation de `Database::getConnection()` au lieu de `new Database()`

**Le corps est vide `{}`**  
Pas besoin d'initialisation ici (tout se passe dans getConnection)

#### Bloc 5 : Méthode getConnection() (lignes 31-63)

**Ligne 31 :** `public static function getConnection()`

1. **`public`** = Accessible de partout
2. **`static`** = Méthode de CLASSE (pas besoin d'objet)
3. **`function getConnection()`** = Nom (convention : commence par verbe)

**Ligne 33 :** `if (self::$instance === null)`

- `self::` = Fait référence à la classe actuelle
- `$instance === null` = Vérifie si connexion déjà créée
- **1er appel** → true → créer la connexion
- **Appels suivants** → false → réutiliser l'existante

**Pourquoi `===` (strict) ?**

```php
null == false   // true (égalité souple)
null === false  // false (types différents)
```

**Lignes 35-39 :** Récupération des credentials

```php
$host = $_ENV['DB_HOST'] ?? 'localhost';
```

**C'est quoi `??` (Null Coalescing Operator) ?**

```php
// Syntaxe longue (équivalent) :
$host = isset($_ENV['DB_HOST']) ? $_ENV['DB_HOST'] : 'localhost';

// Syntaxe courte :
$host = $_ENV['DB_HOST'] ?? 'localhost';
```

**Signification :**

- Si `$_ENV['DB_HOST']` existe → utilise sa valeur
- Sinon → utilise `'localhost'` (valeur par défaut)

**Pourquoi des valeurs par défaut ?**

- **Compatibilité** : Si .env pas encore créé, utilise les anciennes valeurs
- **Migration progressive** : Le code fonctionne pendant la transition

**Ligne 41 :** Création du DSN

```php
$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
```

**DSN = Data Source Name** (Nom de la source de données)

**Format général :**

```
driver:paramètre1=valeur1;paramètre2=valeur2
```

**Dans notre cas :**

```php
$dsn = "mysql:host=localhost;dbname=baor1819_hellocard;charset=utf8mb4";
```

**Décomposition :**

1. `mysql:` → Driver PDO (MySQL)
2. `host=localhost` → Adresse du serveur
3. `dbname=baor1819_hellocard` → Nom de la base
4. `charset=utf8mb4` → Encodage (emojis supportés)

**Pourquoi accolades `{$host}` ?**

```php
"mysql:host=$host";          // ✅ Fonctionne
"mysql:host=$host->name";    // ❌ Erreur
"mysql:host={$host->name}";  // ✅ Fonctionne
```

Par cohérence, toujours utiliser les accolades.

---

## 5. Options PDO expliquées

### 5.1 Configuration des options (lignes 43-50)

```php
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_PERSISTENT => false
];
```

### 5.2 Option 1 : Mode d'erreur

```php
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
```

**Les 3 modes disponibles :**

| Mode                | Comportement                    | Utilisation         |
| ------------------- | ------------------------------- | ------------------- |
| `ERRMODE_SILENT`    | Aucune erreur affichée (défaut) | ❌ Jamais           |
| `ERRMODE_WARNING`   | Affiche un warning PHP          | ⚠️ Debug uniquement |
| `ERRMODE_EXCEPTION` | Lance une exception             | ✅ **Recommandé**   |

**Exemple sans exception :**

```php
// Mode SILENT (défaut)
$stmt = $pdo->query("SELECT * FROM table_inexistante");
// Aucune erreur visible → bug silencieux !
```

**Exemple avec exception :**

```php
// Mode EXCEPTION
try {
    $stmt = $pdo->query("SELECT * FROM table_inexistante");
} catch (PDOException $e) {
    error_log($e->getMessage());  // Log pour admin
    echo "Une erreur est survenue";  // Message utilisateur
}
```

**Justification :**  
"J'ai activé ERRMODE_EXCEPTION pour utiliser des blocs try/catch. Cela permet une gestion d'erreurs propre et évite les bugs silencieux."

### 5.3 Option 2 : Mode de récupération

```php
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
```

**Formats disponibles :**

**FETCH_BOTH (défaut - problématique) :**

```php
$row = $stmt->fetch();
// Retourne :
[
    'id' => 123,           // Clé = nom de colonne
    0 => 123,              // Clé = index numérique
    'email' => 'user@...',
    1 => 'user@...'
]
// Doublon ! Gaspillage de mémoire
```

**FETCH_ASSOC (recommandé) :**

```php
$row = $stmt->fetch();
// Retourne :
[
    'id' => 123,
    'email' => 'user@...'
]
// Propre ! Uniquement les noms de colonnes
```

**Autres modes :**

| Mode          | Résultat        | Cas d'usage          |
| ------------- | --------------- | -------------------- |
| `FETCH_ASSOC` | `['id' => 123]` | ✅ **Par défaut**    |
| `FETCH_NUM`   | `[0 => 123]`    | Optimisation extrême |
| `FETCH_OBJ`   | `$row->id`      | POO (objets)         |
| `FETCH_CLASS` | Instance classe | Hydratation objets   |

**Justification :**  
"FETCH_ASSOC améliore la lisibilité (`$row['email']` vs `$row[1]`) et économise la mémoire en évitant les doublons."

### 5.4 Option 3 : Prepared statements

```php
PDO::ATTR_EMULATE_PREPARES => false
```

**Problème : Injections SQL**

```php
// ❌ DANGEREUX
$email = $_POST['email'];  // Valeur : ' OR '1'='1
$sql = "SELECT * FROM users WHERE email = '$email'";
// Requête finale : SELECT * FROM users WHERE email = '' OR '1'='1'
// → Retourne TOUS les utilisateurs !
```

**Solution : Prepared Statements**

```php
// ✅ SÉCURISÉ
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
```

**2 types de prepared statements :**

**1. Emulated (par défaut) - émulés par PHP :**

```php
// PHP fait :
$email = $pdo->quote($_POST['email']);
$sql = "SELECT * FROM users WHERE email = '$email'";
$pdo->query($sql);  // 1 requête
```

**2. Real (`false`) - gérés par MySQL :**

```php
// PHP envoie :
1. PREPARE stmt FROM "SELECT * FROM users WHERE email = ?"
2. EXECUTE stmt USING 'user@example.com'
// 2 requêtes
```

**Comparaison :**

| Critère     | Emulated           | Real (`false`)         |
| ----------- | ------------------ | ---------------------- |
| Sécurité    | ⚠️ Bon             | ✅ **Meilleur**        |
| Performance | Rapide (1 requête) | Plus lent (2 requêtes) |
| Protection  | PHP échappe        | MySQL sépare           |

**Justification :**  
"J'ai désactivé l'émulation pour utiliser les vrais prepared statements de MySQL. C'est plus lent mais plus sécurisé car la structure SQL et les données sont complètement séparées."

### 5.5 Option 4 : Connexions persistantes

```php
PDO::ATTR_PERSISTENT => false
```

**Connexion normale (`false`) :**

```
Requête 1 :
1. Ouvrir connexion MySQL
2. Exécuter requête
3. FERMER connexion

Requête 2 :
1. Réouvrir connexion (lent !)
2. Exécuter requête
3. Fermer
```

**Connexion persistante (`true`) :**

```
Requête 1 :
1. Ouvrir connexion
2. Exécuter requête
3. Garder ouverte

Requête 2 :
1. Réutiliser connexion (rapide !)
2. Exécuter requête
3. Garder ouverte
```

**Comparaison :**

| Critère     | Normale              | Persistante            |
| ----------- | -------------------- | ---------------------- |
| Performance | ⚠️ Lent              | ✅ Rapide              |
| Fiabilité   | ✅ Stable            | ⚠️ Problèmes           |
| Scalabilité | ✅ Libère ressources | ❌ Connexions bloquées |

**Problèmes connexions persistantes :**

1. Connexions "zombies" qui restent ouvertes
2. Limite "Too many connections" atteinte
3. Variables de session MySQL persistent
4. Difficile à débugger

**Justification :**  
"J'ai choisi `false` pour la stabilité. Notre pattern Singleton compense en réutilisant la connexion pendant toute la durée de la requête HTTP."

---

## 6. Gestion des erreurs et sécurité

### 6.1 Bloc try/catch (lignes 52-61)

```php
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());

    if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
        throw new Exception("DB Error: " . $e->getMessage());
    } else {
        throw new Exception("Database connection failed");
    }
}
```

### 6.2 Logging sécurisé

```php
error_log("Database connection error: " . $e->getMessage());
```

**C'est quoi `error_log()` ?**  
Fonction PHP qui écrit dans les logs du serveur.

**Sur o2switch, logs ici :**

```
/home/baor1819/logs/error_log
```

**Exemple de log :**

```
[16-Oct-2024 14:32:15] Database connection error: SQLSTATE[HY000] [1045] Access denied
```

**Pourquoi logger ?**

1. **Debug** : Voir les erreurs sans les afficher
2. **Monitoring** : Surveiller les problèmes
3. **Sécurité** : Logs accessibles que par admin

### 6.3 Messages d'erreur conditionnels

**En DÉVELOPPEMENT (APP_DEBUG=true) :**

```php
throw new Exception("DB Error: SQLSTATE[HY000] [1045] Access denied...");
```

→ Message détaillé pour débugger ✅

**En PRODUCTION (APP_DEBUG=false) :**

```php
throw new Exception("Database connection failed");
```

→ Message générique (sécurité) ✅

**Problème si on affiche tout en prod :**

```
Error: Access denied for user 'baor1819_hc_m4ster'@'localhost'
```

→ Un pirate voit :

- Nom d'utilisateur MySQL
- Host de la BDD
- Type d'erreur
- → Peut tenter une attaque ciblée

**Justification :**  
"J'adapte le niveau de détail selon l'environnement. En dev, je veux le message complet. En prod, je cache les détails, conformément à l'OWASP A05."

### 6.4 Stratégie complète

```
1. Erreur BDD → PDOException lancée
2. error_log() → Écrit dans logs serveur (admin only)
3. Si DEBUG=true → Message détaillé (dev)
4. Si DEBUG=false → Message générique (prod)
5. throw Exception → Remonte au code appelant
```

### 6.5 Méthodes de protection du Singleton

```php
private function __clone() {}

public function __wakeup()
{
    throw new Exception("Cannot unserialize singleton");
}
```

**Pourquoi ces méthodes ?**

**Empêcher le clonage :**

```php
$db1 = Database::getConnection();
$db2 = clone $db1;  // ❌ Interdit (méthode __clone privée)
```

**Empêcher la désérialisation :**

```php
$serialized = serialize(Database::getConnection());
$db = unserialize($serialized);  // ❌ Exception lancée
```

**Justification :**  
"Ces méthodes garantissent l'intégrité du Singleton en empêchant la création de copies."

---

## 7. Authentification JWT

### 7.1 Pourquoi firebase/php-jwt ?

**J'ai choisi firebase/php-jwt car :**

1. **Bibliothèque officielle** maintenue par Google/Firebase
2. **La plus utilisée en PHP** (18M+ téléchargements)
3. **Sécurisée et auditée** régulièrement
4. **Simple d'utilisation**
5. **Support des algorithmes standards** (HS256, RS256...)

**Alternatives écartées :**

- `lcobucci/jwt` : Plus complexe, overkill
- Implémentation manuelle : Risqué (crypto complexe)

### 7.2 JWT vs Sessions PHP

**Sessions PHP classiques :**

```
1. User login → Serveur crée session (fichier)
2. User requête → Cookie PHPSESSID
3. Serveur lit fichier session
```

**❌ Problèmes :**

- Pas scalable (stockage serveur)
- Difficile avec load balancing
- Pas adapté aux API REST (stateless)

**JWT moderne :**

```
1. User login → Serveur génère TOKEN signé
2. User stocke token (localStorage)
3. Chaque requête → Header: Bearer TOKEN
4. Serveur vérifie signature (aucune BDD)
```

**✅ Avantages :**

- **Stateless** : Serveur ne stocke rien
- **Scalable** : Fonctionne avec 100 serveurs
- **Cross-domain** : Entre domaines différents
- **Mobile-friendly** : Parfait pour React/Next.js

### 7.3 Structure d'un JWT

```
eyJhbGc...IkpXVCJ9.eyJ1c2VySWQi...pMeJf36POk6yJV_adQssw5c
```

**3 parties séparées par `.` :**

**1. HEADER (base64) :**

```json
{
  "alg": "HS256",
  "typ": "JWT"
}
```

**2. PAYLOAD (base64) :**

```json
{
  "userId": 123,
  "email": "user@example.com",
  "exp": 1734543210
}
```

**3. SIGNATURE (crypto) :**

```
HMAC-SHA256(
  base64(header) + "." + base64(payload),
  JWT_SECRET
)
```

**Sécurité :**  
Si quelqu'un modifie le payload → signature invalide

---

## 8. Questions potentielles du jury

### Q1 : Pourquoi utiliser .env plutôt que des constantes PHP ?

**Réponse :**

> J'ai choisi .env pour 3 raisons principales :
>
> 1. **Sécurité** : Les credentials restent hors du code versionné grâce au .gitignore
> 2. **Flexibilité** : Configuration différente par environnement (dev/prod) sans modifier le code
> 3. **Standard** : Conforme à la méthodologie 12 Factor App, utilisée par Laravel, Symfony, Node.js
>
> Les alternatives (constantes PHP, parse_ini_file) ne permettaient pas cette séparation code/config.

### Q2 : Expliquez le pattern Singleton et pourquoi vous l'utilisez

**Réponse :**

> Le Singleton garantit qu'il n'y a qu'une seule instance de la classe Database dans toute l'application.
>
> **Sans Singleton :**
> Chaque `new Database()` ouvre une nouvelle connexion MySQL → gaspillage de ressources, risque "Too many connections"
>
> **Avec Singleton :** > `Database::getConnection()` crée la connexion au premier appel, puis la réutilise. Cela :
>
> - Économise les ressources serveur
> - Améliore les performances
> - Garantit la cohérence (même transaction)
>
> J'ai implémenté avec :
>
> - Constructeur privé (empêche `new`)
> - Variable statique (stocke l'instance unique)
> - Méthode statique `getConnection()`
> - Méthodes de protection (**clone, **wakeup)

### Q3 : Pourquoi ATTR_EMULATE_PREPARES = false ?

**Réponse :**

> Par défaut, PDO émule les prepared statements : PHP échappe les données et envoie la requête complète à MySQL.
>
> En désactivant (`false`), j'utilise les **vrais** prepared statements : MySQL reçoit la structure SQL et les données séparément.
>
> **Avantages :**
>
> - Sécurité renforcée (séparation serveur)
> - Protection contre injections SQL avancées
>
> **Inconvénient :**
>
> - Légèrement plus lent (2 requêtes au lieu d'1)
>
> J'ai privilégié la sécurité, car HelloCard gère des données utilisateurs sensibles.

### Q4 : Comment gérez-vous les erreurs en dev vs prod ?

**Réponse :**

> J'utilise la variable `APP_DEBUG` pour adapter les messages :
>
> **En développement (DEBUG=true) :**
>
> - Messages détaillés avec stack traces
> - Facilite le debugging
>
> **En production (DEBUG=false) :**
>
> - Messages génériques ("Une erreur est survenue")
> - Évite de révéler la structure BDD à un attaquant
>
> Dans tous les cas, l'erreur complète est loggée via `error_log()` dans les fichiers logs serveur, accessibles uniquement par les administrateurs.
>
> Cela respecte l'OWASP A05 (Security Misconfiguration).

### Q5 : Pourquoi composer.lock doit être versionné ?

**Réponse :**

> `composer.lock` contient les versions EXACTES de toutes les dépendances installées.
>
> **Sans composer.lock versionné :**
>
> - Dev 1 installe phpdotenv v5.5.0
> - Dev 2 installe phpdotenv v5.6.0 (nouvelle version)
> - → Comportements différents, bugs impossibles à reproduire
>
> **Avec composer.lock versionné :**
>
> - Tous les développeurs et environnements utilisent les mêmes versions
> - Garantit la cohérence dev/staging/production
>
> **À versionner :**
>
> - ✅ composer.json (liste des dépendances)
> - ✅ composer.lock (versions exactes)
> - ❌ vendor/ (trop lourd, régénérable avec `composer install`)

### Q6 : Qu'est-ce que l'autoloading PSR-4 ?

**Réponse :**

> PSR-4 est un standard de chargement automatique des classes PHP.
>
> **Configuration dans composer.json :**
>
> ```json
> "autoload": {
>     "psr-4": {
>         "App\\": "app/"
>     }
> }
> ```
>
> **Règle :**
> Une classe avec namespace `App\Controllers\UserController` doit être dans `app/Controllers/UserController.php`
>
> **Avantages :**
>
> 1. Plus de `require`/`include` partout
> 2. Lazy loading (charge à la demande)
> 3. Convention claire et cohérente
> 4. Performance optimisée
>
> Après configuration, je régénère avec `composer dump-autoload`.

### Q7 : Pourquoi utf8mb4 et pas utf8 ?

**Réponse :**

> MySQL appelle "utf8" ce qui est en réalité "utf8mb3" (limité à 3 bytes par caractère).
>
> **Problème avec utf8 :**
>
> - Emojis (😀), certains caractères chinois nécessitent 4 bytes
> - Avec utf8 → Erreur ou caractères tronqués
>
> **utf8mb4 :**
>
> - Support complet UTF-8 (4 bytes)
> - Compatible avec tous les caractères modernes
>
> C'est devenu le standard recommandé par MySQL depuis la version 5.5.3. HelloCard permet aux utilisateurs d'ajouter des emojis dans leurs cartes de visite, donc utf8mb4 est indispensable.

---

## 9. Checklist de certification

### Code et documentation

- [ ] Classe Database avec pattern Singleton
- [ ] Commentaires Doxygen en anglais
- [ ] Fichier .env créé et configuré
- [ ] .env ajouté au .gitignore
- [ ] .env.example fourni (template)
- [ ] Composer.json complet et valide
- [ ] Composer.lock versionné sur Git
- [ ] Autoload PSR-4 configuré
- [ ] Gestion erreurs (try/catch) implémentée
- [ ] Logs sécurisés (error_log)
- [ ] Mode debug conditionnel (APP_DEBUG)

### Sécurité

- [ ] Mots de passe hors du code (dans .env)
- [ ] Prepared statements activés (EMULATE=false)
- [ ] Mode erreur exception (ERRMODE_EXCEPTION)
- [ ] Charset utf8mb4 (emojis)
- [ ] JWT_SECRET aléatoire et long (64+ chars)
- [ ] Messages d'erreur différenciés (dev/prod)

### Documentation certification

- [ ] MCD/MLD avec table users
- [ ] Diagramme de classe (UML)
- [ ] Justification des choix techniques
- [ ] Alternatives étudiées documentées
- [ ] Conformité OWASP expliquée
- [ ] Tests de connexion réalisés
- [ ] Captures d'écran du code
- [ ] Réponses aux questions jury préparées

---

**Fin du document**

_Ce document fait partie du dossier de certification DWWM d'Oriane Barreau pour le projet HelloCard (2024)_
