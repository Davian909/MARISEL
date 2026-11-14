/**
 * MARISEL — Instant Navigation Prefetcher
 * Lightweight, zero-dependency link prefetcher on hover/touchstart
 * Improves perceived navigation speed between user and admin pages.
 */
(function () {
    const prefetched = new Set();

    function canPrefetch() {
        if (navigator.connection && (navigator.connection.saveData || /(2g|slow-2g)/i.test(navigator.connection.effectiveType))) {
            return false;
        }
        return true;
    }

    function prefetchUrl(url) {
        if (!canPrefetch() || !url || prefetched.has(url)) return;
        try {
            const parsed = new URL(url, window.location.origin);
            if (parsed.origin !== window.location.origin) return;
            if (parsed.pathname === window.location.pathname && parsed.search === window.location.search) return;

            // Skip non-GET actions, logout, delete, downloads, and preview assets
            const path = parsed.pathname.toLowerCase();
            if (path.includes('logout') || path.includes('delete') || path.includes('export') || path.includes('download')) {
                return;
            }

            prefetched.add(url);
            const link = document.createElement('link');
            link.rel = 'prefetch';
            link.href = url;
            link.as = 'document';
            document.head.appendChild(link);
        } catch (_) {}
    }

    function handleLinkEvent(e) {
        const anchor = e.target.closest('a');
        if (anchor && anchor.href && !anchor.target && !anchor.hasAttribute('download')) {
            prefetchUrl(anchor.href);
        }
    }

    document.addEventListener('mouseover', handleLinkEvent, { passive: true });
    document.addEventListener('touchstart', handleLinkEvent, { passive: true });
})();
