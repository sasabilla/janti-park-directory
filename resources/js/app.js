import './bootstrap';
import { initJantiMap } from './interactive-map';

document.addEventListener('DOMContentLoaded', () => {
    const mapRoot = document.querySelector('[data-janti-map-root]');
    if (mapRoot && window.__JANTI_FACILITIES__) {
        initJantiMap(
            mapRoot,
            window.__JANTI_FACILITIES__,
            window.__JANTI_INITIAL_SLUG__ || null
        );
    }
});
