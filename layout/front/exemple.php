<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
?>
<!--  PAGE d'exemple  -->   
<main id="contenu" class="container page-content" tabindex="-1">
    
    <header id="hero" class="page-intro text-center">
        <h1 class="display-5 fw-semibold">Page d'exemple</h1>
    </header>
    
    <hr class="section-divider">
    
    <section id="typography" class="demo-section">
        <div>
            <h2 class="mb-4">Typographie</h2>
            <p class="lead">Voici les styles typographiques disponibles dans Bootstrap 5.</p>
            <p class="h1">Apparence d’un titre principal avec <code>.h1</code></p>
            <h2>Texte en <code>&lt;h2&gt;</code></h2>
            <h3>Texte en <code>&lt;h3&gt;</code></h3>
            <h4>Texte en <code>&lt;h4&gt;</code></h4>
            <h5>Texte en <code>&lt;h5&gt;</code></h5>
            <h6>Texte en <code>&lt;h6&gt;</code></h6>
            <p><small>Texte en petit (<code>small</code>)</small></p>
            <blockquote class="blockquote">
                <p>"La simplicité est la sophistication suprême."</p>
                <footer class="blockquote-footer">Léonard de Vinci</footer>
            </blockquote>
        </div>
    </section>

    <hr class="section-divider">
    
    <!-- Section Couleurs -->
    <section id="colors" class="demo-section">
        <div>
            <h2 class="mb-4">Couleurs</h2>
            <p>Bootstrap 5 propose des classes natives pour gérer les couleurs.</p>
            <div class="row row-cols-2 row-cols-md-4 g-3 text-center">
                <div class="col"><div class="p-3 h-100 rounded-3 bg-primary text-light">Primary</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-secondary text-light">Secondary</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-success text-light">Success</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-danger text-light">Danger</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-warning text-dark">Warning</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-info text-dark">Info</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-light text-dark border">Light</div></div>
                <div class="col"><div class="p-3 h-100 rounded-3 bg-dark text-light">Dark</div></div>
            </div>
        </div>
    </section>
    
    <hr class="section-divider">

    <!-- Section Boutons -->
    <section id="buttons" class="demo-section">
        <div>
            <h2 class="mb-4">Boutons</h2>
            <div class="d-grid gap-2 d-sm-flex flex-sm-wrap">
                <button class="btn btn-primary">Primary</button>
                <button class="btn btn-secondary">Secondary</button>
                <button class="btn btn-success">Success</button>
                <button class="btn btn-danger">Danger</button>
                <button class="btn btn-warning">Warning</button>
                <button class="btn btn-info">Info</button>
                <button class="btn btn-light">Light</button>
                <button class="btn btn-dark">Dark</button>
                <button class="btn btn-link">Link</button>
            </div>
        </div>
    </section>
    
    <hr class="section-divider">

    <p class="text-center mb-0">En savoir plus sur <a href="https://getbootstrap.com/" target="_blank" rel="noopener">Bootstrap 5</a></p>
    
</main>