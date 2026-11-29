// Suivre la préférence système, sans cookie ni préférence enregistrée.
// Ce petit fichier est exécuté dans le head avant les styles.
(function () {
    'use strict';

    if (typeof window.matchMedia !== 'function') {
        return; // Le HTML conserve son thème clair par défaut.
    }

    const preference = window.matchMedia('(prefers-color-scheme: dark)');

    function appliquerTheme() {
        document.documentElement.setAttribute('data-bs-theme', preference.matches ? 'dark' : 'light');
    }

    appliquerTheme();

    // Prendre aussi en compte un changement de préférence sans recharger.
    if (typeof preference.addEventListener === 'function') {
        preference.addEventListener('change', appliquerTheme);
    } else if (typeof preference.addListener === 'function') {
        preference.addListener(appliquerTheme);
    }
})();
