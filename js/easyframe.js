// Activer les seuls CSS secondaires sans gestionnaire JavaScript inline.
// Un lien déjà chargé possède sa feuille ; sinon attendre son événement load.
document.querySelectorAll('link[data-css-differe]').forEach(function (lien) {
    function activer() { lien.media = 'all'; }
    if (lien.sheet) {
        activer();
    } else {
        lien.addEventListener('load', activer, { once: true });
    }
});
