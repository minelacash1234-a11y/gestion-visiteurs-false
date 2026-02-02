/**
 * Gestion de la signature numérique pour l'accueil
 */
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('signature-pad');
    
    if (canvas) {
        // Initialisation du Pad
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 2,
            maxWidth: 4
        });

        // Bouton pour effacer
        const clearButton = document.getElementById('clear-signature');
        clearButton.addEventListener('click', function () {
            signaturePad.clear();
            document.getElementById('signature-data').value = '';
        });

        // Avant de soumettre le formulaire, on capture l'image
        const form = canvas.closest('form');
        form.addEventListener('submit', function (e) {
            if (signaturePad.isEmpty()) {
                // Optionnel : Alerte si la signature est obligatoire
                // alert('Veuillez signer pour valider votre entrée.');
                // e.preventDefault();
            } else {
                // On met la donnée base64 dans un input hidden
                const dataURL = signaturePad.toDataURL('image/png');
                document.getElementById('signature-data').value = dataURL;
            }
        });

        // Ajuster la taille du canvas au redimensionnement de la fenêtre
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear(); // Efface lors du redimensionnement pour éviter les distorsions
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();
    }
});
