import axios from 'axios';
window.axios = axios;

// Configuration par défaut pour les requêtes AJAX
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * On ajoute souvent le jeton CSRF pour Laravel si vous n'utilisez pas l'import par défaut
 */
let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('Le jeton CSRF n\'a pas été trouvé.');
}