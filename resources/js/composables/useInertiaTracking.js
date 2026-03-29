/**
 * useInertiaTracking — fires page_view on every Inertia page transition.
 *
 * Import and call once in app.js after creating the Inertia app.
 *
 * Usage:
 *   import { setupInertiaTracking } from '@/composables/useInertiaTracking'
 *   setupInertiaTracking()
 */
import { router } from '@inertiajs/vue3'
import { useTracking } from './useTracking'

export function setupInertiaTracking() {
    const { trackPageView } = useTracking()

    // Fire on every Inertia finish (page transition complete)
    router.on('finish', () => {
        // Small delay so document.title is updated
        setTimeout(() => trackPageView(), 100)
    })
}
