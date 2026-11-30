# EasyFrame

**An ultra-lightweight PHP framework for beginners and small websites.**  
**Un framework PHP ultra-léger pour les débutants et les petits sites web.**

PHP 8.2–8.5 · Bootstrap 5.3.9 · Procedural PHP · No database · MIT license

[English](#english) · [Français](#français)

---

## English

### What is EasyFrame?

EasyFrame is an ultra-lightweight PHP framework designed especially for beginners building small projects: brochure websites, portfolios, association websites and learning projects. It is designed to be installed directly in your website’s public root directory. It keeps the structure easy to understand: a configuration file, an array of page definitions and a PHP view for each page.

You write HTML, organize your pages with procedural PHP and use Bootstrap for the interface. No PHP classes, Composer, database, package installation or build tools are required. EasyFrame provides a starting point to customize; it does not include an administration panel.

### Why use it?

- **Easy to learn:** straightforward PHP files and configuration arrays, with no object-oriented framework to learn first.
- **Easy to deploy:** upload the files to a compatible PHP hosting account.
- **Responsive foundation:** local Bootstrap assets, mobile navigation and layouts that adapt to different screen sizes.
- **Automatic light and dark themes:** follows the visitor’s system preference without a cookie.
- **Local assets:** no CDN, jQuery or external font service is required by the distributed framework.
- **SEO tools:** page titles, descriptions, canonical URLs, social sharing metadata, and generated `robots.txt` and `sitemap.xml`.
- **Contact form protections:** server-side validation, CSRF tokens, a honeypot and submission rate limiting.
- **Customizable:** edit the views, styles, scripts and HTTP policies to suit your project.

### What changed in v2?

The modernization preserves EasyFrame’s original approach: procedural PHP, simple views and configuration arrays.

| Area | Updates |
| --- | --- |
| PHP | Compatibility with PHP 8.2–8.5 and error handling suited to production. |
| Interface | Local Bootstrap 5.3.9, removal of the jQuery dependency, improved mobile navigation and accessibility. |
| Appearance | Automatic light/dark theme and WebP logo/favicon. |
| Routing | Controlled page selection, real HTTP 404 responses and page-specific processing before rendering. |
| Forms | Stronger validation, CSRF protection, session handling and submission rate limiting. |
| Security | Protected internal folders and configurable HTTP security headers. |
| SEO | Per-page metadata, canonical URLs, social sharing tags and dynamically generated SEO documents. |
| Performance | Static asset caching, file modification based asset versions and conditional gzip compression. |
| Deployment | Optional HTTPS redirection, expanded documentation and a lean installation archive. |

The development copy includes PHP checks for functionality, security, SEO, generated documents and headers, plus a JavaScript theme test. Tests are excluded from the installation archive.

### Requirements

- **PHP 8.2 to 8.5.**
- **Apache 2.4** with `.htaccess` support to use the supplied protections and rewrite rules directly.
- **`mod_rewrite`** for optional `.html` URLs and the `/robots.txt` and `/sitemap.xml` routes.
- A hosting environment that supports PHP **`mail()`** if you want to use the included contact form’s email delivery.

No MySQL database is needed. Nginx can run the PHP code, but its server configuration must provide equivalent protections and rewriting because it does not read `.htaccess` files. GitHub can host the source code; **GitHub Pages cannot run this PHP application**.

### Installation

#### On a web hosting account

1. Download and extract the installation archive. If using the full project source, use the framework files in `EasyFrame/`, rather than the separate documentation website.
2. Upload the **contents** to your public web directory, such as `www`, `public_html` or `httpdocs`. Include the hidden `.htaccess` files in every folder.
3. Make sure `index.php` is directly inside the chosen public directory, then open your website.
4. Customize `setting.php`, replace the example content and add your own pages.
5. Before publishing, set `url_site` to your public website address and keep `debug` set to `false`.

**Install directly at your website’s public root:** after uploading, `index.php` and `.htaccess` must sit alongside `setting.php`, not inside an extra `EasyFrame/` directory. Your website opens at `https://www.example.com/`. Leave `base` set to `null`; no folder path needs to be configured. Local tests in a subfolder remain possible.

#### Locally with MAMP

1. Select a compatible PHP version and start Apache in MAMP.
2. Copy the framework files to a folder inside your configured web root, for example `mysite`.
3. Open `http://localhost:8888/mysite/`, adjusting the port and path to your MAMP settings.
4. Leave `url_site` empty, `base` set to `null` and HTTPS redirection disabled during local development.

#### Locally with PHP’s built-in server

From the directory containing the framework’s `index.php`, run:

```sh
php -S localhost:8000
```

Open `http://localhost:8000/index.php` and keep `urls_html` set to `false`. This server ignores `.htaccess` files and is intended for local development. SEO documents remain available at `index.php?document=robots` and `index.php?document=sitemap`.

### Configure your website

Update the existing entries in the `$headHTML` array in `setting.php`:

```php
'titre' => 'My website',
'auteur' => 'Your name',
'description' => 'A description of your business or project.',
'base' => null,
'url_site' => 'https://www.example.com', // Leave empty locally.
'debug' => false,
'urls_html' => false,
```

- `urls_html => false` uses addresses such as `index.php?page=contact`. Enable it only with the supplied Apache rewriting configured.
- An empty `url_site` or `debug => true` makes pages use `noindex`. Configure your public domain before launch.
- Set `contact_destinataire` and `contact_expediteur` for contact emails. Use an address on your own domain as the sender.
- Keep `stockage/` writable by PHP for submission counters, and preserve its access protection.

HTTPS redirection is disabled by default. After installing and checking your TLS certificate, uncomment the two lines in the optional HTTPS block in `.htaccess`:

```apache
RewriteCond %{HTTPS} !=on
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=308,END,NE]
```

If HTTPS is terminated by a proxy, configure HTTPS detection on the server before enabling this rule. HSTS is a separate, optional setting.

### Create a page

1. Add a page to `$controleur` in `root.php`:

```php
'services' => [
    'title' => 'Our services',
    'description' => 'Discover what we can do for you.',
],
```

2. Create `layout/front/services.php`:

```php
<?php
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
?>
<main id="contenu" class="container page-content" tabindex="-1">
    <h1>Our services</h1>
    <p>Introduce your services here.</p>
    <a href="<?= e(url('contact')) ?>">Contact us</a>
</main>
```

3. Add `'Services' => 'services',` to `$menuHeader` in `setting.php`.

Open `index.php?page=services`, or `services.html` if URL rewriting is enabled. Use `url()` for internal page links and `e()` to escape variable text in HTML and attributes.

### Update an existing EasyFrame website

1. Back up your files and settings.
2. Try the new version on a local or staging copy.
3. Compare files and merge the changes into your project, preserving your own settings, views, styles and processing code.
4. Adapt older forms to the current contact example and declare page processing in `root.php`.
5. Compare the `.htaccess` files and check navigation, 404 responses, forms, themes and SEO before deployment.

There is no automatic updater. Older projects may contain custom code that needs individual adaptation.

### Structure and documentation

```text
index.php          Application entry point
setting.php        Website settings, assets and menu
root.php           Page definitions and defaults
controleur.php     Page processing and rendering
layout/front/      Page views
library/           Shared functions, SEO, forms and rendering
formulaires/       Form definitions
traitements/       Processing before rendering
css/ js/ img/      Public assets
stockage/          Form submission counters
.htaccess          Rewriting, protections, caching and compression
```

See the [detailed guide](Lisez-moi.txt) and [security notes](SECURITE.txt), both in French. The included protections do not replace validation and escaping in your own code. Search engine indexing, email delivery and performance scores also depend on your content and hosting environment.

---

## Français

### Qu’est-ce qu’EasyFrame ?

EasyFrame est un framework PHP ultra-léger conçu spécialement pour les débutants et les petits projets : sites vitrines, portfolios, sites associatifs et projets d’apprentissage. Il est prévu pour être installé directement à la racine publique de votre site. Son organisation reste facile à comprendre : un fichier de réglages, un tableau de déclaration des pages et une vue PHP par page.

Vous écrivez du HTML, organisez vos pages en PHP procédural et utilisez Bootstrap pour la présentation. Aucune classe PHP, aucun Composer, aucune base de données, aucune installation de dépendances et aucun outil de compilation ne sont nécessaires. EasyFrame fournit une base à personnaliser, sans interface d’administration.

### Pourquoi l’utiliser ?

- **Facile à apprendre :** des fichiers PHP et des tableaux de configuration simples, sans framework orienté objet à maîtriser au préalable.
- **Facile à installer :** transférez les fichiers sur un hébergement PHP compatible.
- **Une base responsive :** Bootstrap fourni localement, navigation mobile et mise en page adaptée aux différentes tailles d’écran.
- **Thèmes clair et sombre automatiques :** le site suit la préférence système du visiteur, sans cookie.
- **Des ressources locales :** aucun CDN, jQuery ou service de police externe n’est requis par le framework distribué.
- **Des outils SEO :** titres, descriptions, URL canoniques, métadonnées de partage et génération de `robots.txt` et `sitemap.xml`.
- **Un formulaire protégé :** validation serveur, jetons CSRF, champ piège et limitation des tentatives d’envoi.
- **Personnalisable :** adaptez les vues, styles, scripts et politiques HTTP aux besoins de votre projet.

### Les nouveautés de la v2

La modernisation conserve le fonctionnement initial d’EasyFrame : PHP procédural, vues simples et tableaux de configuration.

| Domaine | Évolutions |
| --- | --- |
| PHP | Compatibilité PHP 8.2 à 8.5 et gestion des erreurs adaptée à la production. |
| Interface | Bootstrap 5.3.9 local, suppression de la dépendance à jQuery, amélioration du menu mobile et de l’accessibilité. |
| Apparence | Thème clair/sombre automatique, logo et favicon WebP. |
| Routage | Sélection contrôlée des pages, véritables réponses HTTP 404 et traitements par page avant affichage. |
| Formulaires | Renforcement de la validation, du CSRF, des sessions et de la limitation des envois. |
| Sécurité | Protection des dossiers internes et en-têtes HTTP personnalisables. |
| SEO | Métadonnées par page, URL canoniques, partage social et documents SEO générés à la demande. |
| Performances | Cache des ressources statiques, version des fichiers selon leur date de modification et compression gzip conditionnelle. |
| Déploiement | Redirection HTTPS facultative, documentation enrichie et archive d’installation allégée. |

La copie de développement comprend des contrôles PHP fonctionnels, de sécurité, de SEO, de documents générés et d’en-têtes, ainsi qu’un test JavaScript du thème. Les tests sont exclus de l’archive d’installation.

### Prérequis

- **PHP 8.2 à 8.5.**
- **Apache 2.4**, avec prise en charge des `.htaccess`, pour utiliser directement les protections et réécritures fournies.
- **`mod_rewrite`** pour les URL `.html` facultatives et les adresses `/robots.txt` et `/sitemap.xml`.
- Un hébergement autorisant **`mail()`** si vous souhaitez envoyer les e-mails du formulaire de contact fourni.

Aucune base MySQL n’est nécessaire. Nginx peut exécuter le code PHP, mais ses protections et réécritures doivent être configurées côté serveur, car il ne lit pas les `.htaccess`. GitHub peut héberger le code source ; **GitHub Pages ne peut pas exécuter cette application PHP**.

### Installation

#### Sur un hébergement web

1. Téléchargez et décompressez l’archive d’installation. Si vous utilisez les sources complètes du projet, prenez les fichiers du framework dans `EasyFrame/`, et non ceux du site de documentation distinct.
2. Transférez **le contenu** dans le dossier public de votre hébergement : `www`, `public_html`, `httpdocs` ou le dossier indiqué par votre hébergeur. Incluez les fichiers cachés `.htaccess` de chaque dossier.
3. Vérifiez que `index.php` se trouve directement dans le dossier public choisi, puis ouvrez votre site.
4. Personnalisez `setting.php`, remplacez les contenus d’exemple et ajoutez vos pages.
5. Avant publication, renseignez votre adresse publique dans `url_site` et conservez `debug` à `false`.

**Installez directement à la racine publique du site :** après transfert, `index.php` et `.htaccess` doivent se trouver à côté de `setting.php`, sans dossier `EasyFrame/` supplémentaire. Votre site s’ouvre à l’adresse `https://www.exemple.fr/`. Laissez `base` à `null` : aucun chemin de dossier à configurer. Les essais locaux dans un sous-dossier restent possibles.

#### En local avec MAMP

1. Sélectionnez une version compatible de PHP et démarrez Apache dans MAMP.
2. Copiez les fichiers du framework dans un dossier de votre racine web configurée, par exemple `monsite`.
3. Ouvrez `http://localhost:8888/monsite/`, en adaptant le port et le chemin à vos réglages MAMP.
4. Laissez `url_site` vide, `base` à `null` et la redirection HTTPS désactivée pendant les essais locaux.

#### En local avec le serveur intégré de PHP

Depuis le dossier contenant le fichier `index.php` du framework, lancez :

```sh
php -S localhost:8000
```

Ouvrez `http://localhost:8000/index.php` et gardez `urls_html` à `false`. Ce serveur ignore les `.htaccess` et convient aux essais locaux. Les documents SEO restent accessibles via `index.php?document=robots` et `index.php?document=sitemap`.

### Configurer votre site

Modifiez les entrées existantes du tableau `$headHTML` dans `setting.php` :

```php
'titre' => 'Mon site',
'auteur' => 'Votre nom',
'description' => 'Une présentation de votre activité ou de votre projet.',
'base' => null,
'url_site' => 'https://www.exemple.fr', // Vide pendant les essais locaux.
'debug' => false,
'urls_html' => false,
```

- `urls_html => false` utilise des adresses comme `index.php?page=contact`. Activez cette option uniquement avec la réécriture Apache configurée.
- Si `url_site` est vide ou si `debug => true`, les pages portent `noindex`. Renseignez votre domaine public avant la mise en ligne.
- Configurez `contact_destinataire` et `contact_expediteur` pour les e-mails du formulaire. Utilisez une adresse de votre domaine comme expéditeur.
- Gardez `stockage/` accessible en écriture à PHP pour les compteurs d’envoi, tout en conservant sa protection d’accès.

La redirection HTTPS est désactivée par défaut. Après installation et vérification du certificat TLS, décommentez les deux lignes du bloc HTTPS facultatif dans `.htaccess` :

```apache
RewriteCond %{HTTPS} !=on
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=308,END,NE]
```

Si un proxy termine la connexion HTTPS, faites configurer sa détection côté serveur avant d’activer cette règle. HSTS est un réglage distinct et facultatif.

### Créer une page

1. Déclarez une page dans `$controleur`, dans `root.php` :

```php
'services' => [
    'title' => 'Nos services',
    'description' => 'Découvrez les services de notre entreprise.',
],
```

2. Créez le fichier `layout/front/services.php` :

```php
<?php
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
?>
<main id="contenu" class="container page-content" tabindex="-1">
    <h1>Nos services</h1>
    <p>Présentez ici votre activité.</p>
    <a href="<?= e(url('contact')) ?>">Nous contacter</a>
</main>
```

3. Ajoutez `'Services' => 'services',` à `$menuHeader` dans `setting.php`.

Ouvrez `index.php?page=services`, ou `services.html` si la réécriture est activée. Utilisez `url()` pour les liens internes et `e()` pour échapper les valeurs variables dans le texte HTML et les attributs.

### Mettre à jour un site EasyFrame existant

1. Sauvegardez vos fichiers et vos réglages.
2. Essayez la nouvelle version sur une copie locale ou de préproduction.
3. Comparez les fichiers et reportez les évolutions dans votre projet en conservant vos réglages, vues, styles et traitements personnalisés.
4. Adaptez les anciens formulaires à l’exemple de contact actuel et déclarez les traitements par page dans `root.php`.
5. Comparez les `.htaccess`, puis vérifiez navigation, réponses 404, formulaires, thèmes et SEO avant déploiement.

Il n’existe pas de mise à jour automatique. Les anciens projets peuvent contenir des personnalisations qui nécessitent une adaptation au cas par cas.

### Organisation et documentation

```text
index.php          Point d’entrée du site
setting.php        Réglages, ressources et menu
root.php           Déclaration des pages et valeurs par défaut
controleur.php     Traitements et assemblage des pages
layout/front/      Vues des pages
library/           Fonctions communes, SEO, formulaires et rendu
formulaires/       Définition des formulaires
traitements/       Actions exécutées avant l’affichage
css/ js/ img/      Ressources publiques
stockage/          Compteurs des envois de formulaires
.htaccess          Réécriture, protections, cache et compression
```

Consultez le [guide détaillé](Lisez-moi.txt) et les [notes de sécurité](SECURITE.txt). Les protections fournies ne remplacent pas la validation et l’échappement dans vos propres développements. L’indexation, la livraison des e-mails et les scores de performance dépendent aussi de vos contenus et de votre hébergement.

---

## License / Licence

Distributed under the [MIT license](licence.txt). Keep the license notice when redistributing the code.  
Distribué sous [licence MIT](licence.txt). Conservez la notice de licence lors de la redistribution du code.

Original project / Projet d’origine : **Créa-Troyes / @crea_troyes**.
