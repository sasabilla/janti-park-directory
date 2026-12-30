import './bootstrap';
import { initJantiMap } from './interactive-map';
import { hydrateFacilityIcons, getFacilityIconSvg } from './facility-icons';

window.getFacilityIconSvg = getFacilityIconSvg;
window.hydrateFacilityIcons = hydrateFacilityIcons;

document.addEventListener('DOMContentLoaded', () => {
    hydrateFacilityIcons(document);

    const mapRoot = document.querySelector('[data-janti-map-root]');
    if (mapRoot && window.__JANTI_FACILITIES__) {
        initJantiMap(mapRoot, window.__JANTI_FACILITIES__, {
            initialSlug: window.__JANTI_INITIAL_SLUG__ || null,
            isKiosk: Boolean(window.__JANTI_IS_KIOSK__),
            idleTimeoutSeconds: 60,
        });
    }
});
