import 'alpinejs/dist/cdn.min.js';
import '@fortawesome/fontawesome-free/js/all.js';
import './effects.js';

// Lets Vite process the static images, so that Vite::asset() can resolve them.
import.meta.glob(['../images/**'], { eager: true, query: '?url', import: 'default' });
