import { test, expect } from './fixtures';

test.beforeEach(async ({ context, baseURL }) => {
    const origin = new URL(baseURL!).origin;
    // The popup is simulated: never contact WhatsApp or send a real lead.
    await context.route('**/*', route => {
        const url = new URL(route.request().url());
        if (url.hostname === 'wa.me') return route.fulfill({ contentType: 'text/html', body: '<p>Conversación simulada</p>' });
        if (url.origin !== origin || url.pathname === '/api/form/send') return route.abort();
        return route.continue();
    });
});

for (const [width, variant, expandedWidth] of [
    [390, 'tablet', 145],
    [820, 'tablet', 145],
    [1440, 'desktop', 199],
] as const) {
    test(`WhatsApp acompaña el scroll y abre el chat con teclado a ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        await page.goto('/internet-movil?tsource=63');
        const button = page.getByRole('link', { name: 'Chatea con un asesor de Movistar por WhatsApp' });
        await expect(button).toBeVisible();
        await expect(button.locator(`.whatsapp-float__visual--${variant}`)).toBeVisible();
        const initial = (await button.boundingBox())!;
        expect(initial.width).toBeCloseTo(64, 1);
        expect(initial.height).toBeGreaterThanOrEqual(48);
        expect(initial.x + initial.width).toBeLessThanOrEqual(width);

        const label = button.locator(`.whatsapp-float__visual--${variant} .whatsapp-float__label`);
        await expect(label).toHaveCSS('opacity', '0');
        await button.hover();
        await expect(button).toHaveCSS('width', `${expandedWidth}px`);
        await expect(label).toHaveCSS('opacity', '1');
        await page.mouse.move(0, 0);
        await expect(button).toHaveCSS('width', '64px');
        await expect(label).toHaveCSS('opacity', '0');

        await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
        const scrolled = (await button.boundingBox())!;
        expect(scrolled.y).toBeCloseTo(initial.y, 1);

        await Promise.all([
            page.evaluate(() => new Promise<void>(resolve => {
                (window as any).jQuery('#modal-c2c').one('shown.bs.modal', () => resolve());
            })),
            page.getByRole('button', { name: '¡Ayúdenme a elegir!', exact: true }).click(),
        ]);
        await expect(page.locator('#modal-c2c')).toBeVisible();
        await expect(button).toBeHidden();
        await page.locator('#modal-c2c .close').click();
        await expect(page.locator('#modal-c2c')).toBeHidden();
        await expect(button).toBeVisible();
        await page.keyboard.press('Tab');
        await button.focus();
        await expect(button).toBeFocused();
        await expect(button).toHaveCSS('width', `${expandedWidth}px`);
        await expect(label).toHaveCSS('opacity', '1');
        const [popup] = await Promise.all([page.waitForEvent('popup'), page.keyboard.press('Enter')]);
        await popup.waitForLoadState();
        const destination = new URL(popup.url());
        expect(destination.origin + destination.pathname).toBe('https://wa.me/573234837159');
        expect(destination.searchParams.get('text')).toBe('Hola quiero información sobre sus productos');
        const events = await page.evaluate(() => (window as any).dataLayer.filter((item: any) => item.event === 'whatsapp_floating_click'));
        expect(events).toHaveLength(1);
        expect(events[0]).toMatchObject({ contact_channel: 'whatsapp', tsource: '63', landing_path: '/internet-movil' });
        await popup.close();
    });
}

test('cada landing tiene un único acceso a WhatsApp', async ({ page }) => {
    for (const path of ['/', '/internet-movil', '/internet-hogar', '/movil']) {
        await page.goto(path);
        await expect(page.locator('[data-whatsapp-float]')).toHaveCount(1);
    }
});

for (const width of [390, 820, 1440]) {
  test.describe(`WhatsApp táctil a ${width}px`, () => {
    test.use({ hasTouch: true, isMobile: true, viewport: { width, height: 900 } });

    test('expande con un toque, colapsa al tocar fuera y abre el chat con el siguiente', async ({ page }) => {
        await page.goto('/movil');
        const button = page.locator('[data-whatsapp-float]');
        const expandedWidth = width >= 1200 ? 199 : 145;
        const label = button.locator(`.whatsapp-float__visual--${width >= 1200 ? 'desktop' : 'tablet'} .whatsapp-float__label`);
        await expect(button).toHaveCSS('width', '64px');
        await button.tap();
        await expect(button).toHaveCSS('width', `${expandedWidth}px`);
        await expect(label).toHaveCSS('opacity', '1');
        expect(page.context().pages()).toHaveLength(1);
        expect(await page.evaluate(() => (window as any).dataLayer.filter((item: any) => item.event === 'whatsapp_floating_click'))).toHaveLength(0);

        await page.locator('#header').tap({ position: { x: 10, y: 10 } });
        await expect(button).toHaveCSS('width', '64px');
        await expect(label).toHaveCSS('opacity', '0');

        await button.tap();
        await expect(button).toHaveCSS('width', `${expandedWidth}px`);
        const [popup] = await Promise.all([page.waitForEvent('popup'), button.tap()]);
        await popup.waitForLoadState();
        expect(new URL(popup.url()).pathname).toBe('/573234837159');
        await popup.close();
        await expect(button).toHaveCSS('width', '64px');
        expect(await page.evaluate(() => (window as any).dataLayer.filter((item: any) => item.event === 'whatsapp_floating_click'))).toHaveLength(1);

        await page.emulateMedia({ reducedMotion: 'reduce' });
        await page.keyboard.press('Tab');
        await button.focus();
        await expect(button).toHaveCSS('width', `${expandedWidth}px`);
        await expect(button).toHaveCSS('transition-duration', '0s');
        await expect(label).toHaveCSS('transition-duration', '0s');
    });
  });
}
