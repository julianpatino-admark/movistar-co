const whatsapp = document.querySelector('[data-whatsapp-float]');

if (whatsapp) {
    let pointerType = '';

    whatsapp.addEventListener('pointerdown', event => {
        pointerType = event.pointerType;
    });

    document.addEventListener('pointerdown', event => {
        if (!whatsapp.contains(event.target)) whatsapp.removeAttribute('data-expanded');
    }, { passive: true });

    whatsapp.addEventListener('click', event => {
        const touch = event.detail > 0 && (
            pointerType === 'touch' || pointerType === 'pen' || window.matchMedia('(hover: none)').matches
        );

        // Touch screens reveal the same label that mouse users see on hover.
        // Keep native link activation for the next tap, mouse and keyboard.
        if (touch && !whatsapp.hasAttribute('data-expanded')) {
            event.preventDefault();
            whatsapp.setAttribute('data-expanded', '');
            return;
        }

        whatsapp.removeAttribute('data-expanded');
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'whatsapp_floating_click',
            contact_channel: 'whatsapp',
            contact_position: 'floating',
            landing_path: window.location.pathname,
            tsource: whatsapp.dataset.tsource,
        });
    });
}
