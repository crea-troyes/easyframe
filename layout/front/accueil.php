<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
?>
<main id="contenu" class="container page-content" tabindex="-1">
    <header id="hero" class="page-intro text-center">
        <h1 class="display-5 fw-semibold">Installation réussie</h1>
        <p class="lead text-body-secondary mb-0">À vous de jouer</p>
    </header>

    <hr class="section-divider">

    <section aria-labelledby="bienvenue" class="text-center">
        <h2 id="bienvenue" class="display-6">Bienvenue sur <span class="text-primary"><?= e($headHTML['titre']) ?></span></h2>
        <p class="lead">Le framework PHP simplifié pour des projets rapides, efficaces et modulaires.</p>
        <a href="https://easyframe.crea-troyes.fr/installation.html" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Consultez la documentation</a>
    </section>

    <section id="features" class="page-section" aria-labelledby="titre-fonctionnalites">
        <h2 id="titre-fonctionnalites" class="text-center mb-4">Pourquoi choisir EasyFrame ?</h2>
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">Performances</h3>
                        <p class="card-text">Une structure légère et une exécution efficace pour vos sites de quelques pages.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">Modularité</h3>
                        <p class="card-text">Ajoutez vos pages et vos fonctions tout en gardant une organisation facile à comprendre.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">Documentation claire</h3>
                        <p class="card-text">Des explications et des exemples pour configurer votre site et créer vos premières pages.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="docs" class="page-section" aria-labelledby="titre-documentation">
        <h2 id="titre-documentation" class="mb-4">Documentation rapide</h2>
        <p>Pour démarrer, suivez ces étapes :</p>
        <ol class="steps-list">
            <li>Installez EasyFrame sur votre serveur PHP ou sur MAMP.</li>
            <li>Configurez <code>setting.php</code> avec les informations de votre site.</li>
            <li>Déclarez vos pages dans <code>root.php</code>.</li>
            <li>Ajoutez leurs vues dans <code>layout/front/</code> et, si nécessaire, leurs traitements dans <code>traitements/</code>.</li>
        </ol>
    </section>
</main>
