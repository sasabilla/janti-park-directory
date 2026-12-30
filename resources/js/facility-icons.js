const ICONS = {
    'toilet': `
        <circle cx="8.5" cy="5.5" r="1.5" fill="currentColor" stroke="none"/>
        <path d="M6.5 9.5a1 1 0 011-1h2a1 1 0 011 1v4.5h-1v4h-2v-4h-1V9.5z"/>
        <circle cx="15.5" cy="5.5" r="1.5" fill="currentColor" stroke="none"/>
        <path d="M13.5 9.5a1 1 0 011-1h2a1 1 0 011 1l.8 4.5h-1.8v4h-2v-4h-1.8l.8-4.5z"/>
    `,
    'mosque': `
        <path d="M12 2.5l.6 1.2 1.3.2-.9.9.2 1.3-1.2-.6-1.2.6.2-1.3-.9-.9 1.3-.2L12 2.5z" fill="currentColor" stroke="none"/>
        <path d="M7 12c0-2.8 2.2-5 5-5s5 2.2 5 5H7z"/>
        <path d="M5 12h14v8H5z"/>
        <path d="M10.5 20v-3.5a1.5 1.5 0 013 0V20"/>
        <path d="M3 20h18M4 12V8.5M20 12V8.5"/>
    `,
    'foam-pool': `
        <circle cx="8" cy="10" r="2.5"/>
        <circle cx="12.5" cy="8.5" r="3"/>
        <circle cx="16.5" cy="10.5" r="2.2"/>
        <path d="M3 16c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0"/>
        <path d="M3 19.5c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0"/>
    `,
    'kids-pool': `
        <circle cx="9" cy="7" r="2"/>
        <path d="M6 12c1.2-1 2.4-1.5 3.5-1.5 1.2 0 2 .6 3.5 1.5"/>
        <path d="M16.5 6.5v3M15 8h3"/>
        <path d="M3 16c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0"/>
        <path d="M3 19.5c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0"/>
    `,
    'swimmer': `
        <circle cx="16.5" cy="7.5" r="2"/>
        <path d="M5 13l4.5-2.5 3.5 2 3.5-1.5"/>
        <path d="M3 16.5c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0"/>
        <path d="M3 20c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0"/>
    `,
    'therapy': `
        <path d="M12 4c-2.5 2.8-4 5-4 7a4 4 0 008 0c0-2-1.5-4.2-4-7z"/>
        <path d="M4 17.5c1.6 1 3.2 1 4.8 0s3.2-1 4.8 0 3.2 1 4.8 0"/>
        <path d="M5 20.5c1.4.8 2.8.8 4.2 0s2.8-.8 4.2 0 2.8.8 4.2 0"/>
    `,
    'fish': `
        <path d="M19 12c-2.5-3.5-6-5-10-4.5C6.5 7.8 4.5 9.5 3 12c1.5 2.5 3.5 4.2 6 4.5 4 .5 7.5-1 10-4.5z"/>
        <path d="M19 12l3-3v6l-3-3z"/>
        <circle cx="7.5" cy="11.2" r="1" fill="currentColor" stroke="none"/>
    `,
    'lifebuoy': `
        <circle cx="12" cy="12" r="8.5"/>
        <circle cx="12" cy="12" r="3.5"/>
        <path d="M6.2 6.2l3.3 3.3M14.5 14.5l3.3 3.3M17.8 6.2l-3.3 3.3M9.5 14.5l-3.3 3.3"/>
    `,
    'droplets': `
        <path d="M8 4.5C6 7 4.8 9 4.8 10.8a3.2 3.2 0 006.4 0C11.2 9 10 7 8 4.5z"/>
        <path d="M16 9c-1.8 2.2-2.8 3.9-2.8 5.4a2.8 2.8 0 005.6 0c0-1.5-1-3.2-2.8-5.4z"/>
        <path d="M4 19.5h16"/>
    `,
    'outbound': `
        <path d="M3 19l5.5-9.5L13 16l3.5-5.5L21 19H3z"/>
        <path d="M12 4v3M12 4l3 1.2L12 6.5"/>
    `,
    'flag': `
        <path d="M5 20V4"/>
        <path d="M5 5h11l-2 3.5 2 3.5H5"/>
    `,
    'field': `
        <rect x="3" y="6" width="18" height="12" rx="2"/>
        <path d="M12 6v12"/>
        <circle cx="12" cy="12" r="2.5"/>
    `,
    'tree': `
        <path d="M12 3l-5.5 7h3L5.5 16h13l-4-6h3L12 3z"/>
        <path d="M12 16v5M9 21h6"/>
    `,
    'leaf': `
        <path d="M19 5C11 5 6 10 6 17c7 0 13-5 13-12z"/>
        <path d="M5 19c2.5-2.5 5.5-5.5 9-8"/>
    `,
    'tent': `
        <path d="M3 19L12 5l9 14H3z"/>
        <path d="M12 5v14M9.5 19l2.5-5 2.5 5"/>
    `,
    'utensils': `
        <path d="M6 3v7a2 2 0 002 2v9"/>
        <path d="M4 3v5a2 2 0 002 2h0a2 2 0 002-2V3"/>
        <path d="M16 3v18M16 3c2 0 3 2.2 3 5s-1 4-3 4"/>
    `,
    'bowl': `
        <path d="M4 11h16a8 8 0 01-16 0z"/>
        <path d="M8 19h8M9 6.5c0-1 1-1.5 1-2.5M12 6.5c0-1 1-1.5 1-2.5M15 6.5c0-1 1-1.5 1-2.5"/>
    `,
    'gazebo': `
        <path d="M3 10l9-6 9 6H3z"/>
        <path d="M6 10v9M18 10v9M4 19h16M8 14h8"/>
    `,
    'joglo': `
        <path d="M2.5 11.5L7 8l5-4 5 4 4.5 3.5H2.5z"/>
        <path d="M5 11.5V19M19 11.5V19M10 11.5V19M14 11.5V19M3.5 19h17"/>
    `,
    'cup': `
        <path d="M5 8h11v6a5 5 0 01-5 5h-1a5 5 0 01-5-5V8z"/>
        <path d="M16 9h2a2 2 0 010 4h-2"/>
        <path d="M8.5 4.5v1.5M12 4.5v1.5"/>
    `,
    'smoking': `
        <rect x="3" y="13" width="14" height="3.5" rx="1"/>
        <path d="M14 13v3.5M19.5 13v3.5"/>
        <path d="M16 10c0-1.5 1.5-2 1.5-3.5 0-1-.8-1.5-1.5-2"/>
        <path d="M19.5 10c0-1.2 1-1.8 1-3"/>
    `,
    'parking': `
        <rect x="4" y="4" width="16" height="16" rx="3"/>
        <path d="M9.5 16V8h3.2a2.3 2.3 0 010 4.6H9.5"/>
    `,
    'car': `
        <path d="M5 11l1.5-4.5h11L19 11"/>
        <rect x="3" y="11" width="18" height="5.5" rx="1.5"/>
        <circle cx="7" cy="16.5" r="1.5"/>
        <circle cx="17" cy="16.5" r="1.5"/>
    `,
    'ticket': `
        <path d="M4 8a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 000 4v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2a2 2 0 000-4V8z"/>
        <path d="M13 6v12" stroke-dasharray="2 2"/>
    `,
    'building': `
        <rect x="5" y="4" width="14" height="16" rx="1.5"/>
        <path d="M9 8h2M13 8h2M9 12h2M13 12h2M10.5 20v-4h3v4"/>
    `,
    'hall': `
        <path d="M3 9l9-5 9 5"/>
        <path d="M5 9v10M9 9v10M15 9v10M19 9v10M3 19h18"/>
    `,
    'first-aid': `
        <rect x="4" y="5" width="16" height="14" rx="2.5"/>
        <path d="M12 8.5v7M8.5 12h7"/>
    `,
    'shield': `
        <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/>
        <path d="M9.5 12l1.8 1.8 3.5-3.8"/>
    `,
    'warehouse': `
        <path d="M3 9l9-5 9 5v11H3V9z"/>
        <path d="M7.5 20v-7h9v7M7.5 16.5h9"/>
    `,
    'map-pin': `
        <path d="M12 21s-6-5.5-6-10a6 6 0 1112 0c0 4.5-6 10-6 10z"/>
        <circle cx="12" cy="11" r="2.2"/>
    `,
};

export function getFacilityIconSvg(iconKey = 'map-pin', className = 'h-4 w-4') {
    const body = ICONS[iconKey] || ICONS['map-pin'];
    return `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${body}</svg>`;
}

export function hydrateFacilityIcons(root = document) {
    root.querySelectorAll('[data-facility-icon]').forEach((el) => {
        const key = el.dataset.facilityIcon || 'map-pin';
        const cls = el.dataset.iconClass || 'h-4 w-4';
        el.innerHTML = getFacilityIconSvg(key, cls);
    });
}
