import.meta.glob('../../img/campaigns/december-2026/*');

// Scale the artwork as a unit, preserving the intrinsic dimensions of Figma SVGs.
export function initCampaignBanners() {
    const banners = [...document.querySelectorAll('[data-campaign-banner]')];
    if (!banners.length) return;

    const desktop = window.matchMedia('(min-width: 1200px)');
    const resize = () => {
        const canvasWidth = desktop.matches ? 1529 : 663;
        banners.forEach(banner => {
            banner.style.setProperty('--campaign-scale', banner.getBoundingClientRect().width / canvasWidth);
            banner.dataset.campaignReady = 'true';
        });
    };

    resize();
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(resize);
        banners.forEach(banner => observer.observe(banner));
    }
    window.addEventListener('resize', resize, { passive: true });
}
