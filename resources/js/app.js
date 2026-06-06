import './bootstrap';
import '@tabler/icons-webfont/dist/tabler-icons.min.css';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
if (! window.__alpineStarted) {
    Alpine.start();
    window.__alpineStarted = true;
}
