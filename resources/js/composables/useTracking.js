/**
 * useTracking — composable for firing analytics events
 * throughout the SRD Bus booking funnel.
 *
 * Fires events to:
 *  - GA4 (window.gtag)
 *  - Meta Pixel (window.fbq)
 *  - TikTok Pixel (window.ttq)
 *
 * All calls are wrapped in try/catch — pixel failures
 * must NEVER break the booking flow.
 */
export function useTracking() {

    // ── Helpers ──────────────────────────────────────────────

    const safeGtag = (...args) => {
        try { if (window.gtag) window.gtag(...args) } catch {}
    }

    const safeFbq = (...args) => {
        try { if (window.fbq) window.fbq(...args) } catch {}
    }

    const safeTtq = (event, data = {}) => {
        try { if (window.ttq) window.ttq.track(event, data) } catch {}
    }

    const formatIDR = (amount) => parseFloat(amount) / 100 // Some platforms prefer decimal

    // ── Page View ─────────────────────────────────────────────

    const trackPageView = (pageName = '') => {
        safeGtag('event', 'page_view', {
            page_title:    document.title,
            page_location: window.location.href,
            page_path:     window.location.pathname,
        })
        safeFbq('track', 'PageView')
        safeTtq('PageView')
    }

    // ── Search ────────────────────────────────────────────────

    const trackSearch = ({ origin, destination, date, passengers }) => {
        const searchTerm = `${origin} ke ${destination}`

        safeGtag('event', 'search', {
            search_term: searchTerm,
            origin,
            destination,
            travel_date: date,
            passengers,
        })

        safeFbq('track', 'Search', {
            search_string:  searchTerm,
            content_type:   'bus_ticket',
            num_adults:     passengers,
        })

        safeTtq('Search', {
            query: searchTerm,
        })
    }

    // ── View Item (Schedule Detail) ───────────────────────────

    const trackViewItem = ({ scheduleSlug, busName, busClass, origin, destination, price, travelDate }) => {
        const item = {
            item_id:       scheduleSlug,
            item_name:     `Bus ${busName} ${origin}–${destination}`,
            item_category: busClass,
            item_variant:  travelDate,
            price:         price,
            currency:      'IDR',
            quantity:      1,
        }

        safeGtag('event', 'view_item', {
            currency: 'IDR',
            value:    price,
            items:    [item],
        })

        safeFbq('track', 'ViewContent', {
            content_ids:  [scheduleSlug],
            content_type: 'bus_ticket',
            content_name: item.item_name,
            value:        price,
            currency:     'IDR',
        })

        safeTtq('ViewContent', {
            content_id:   scheduleSlug,
            content_type: 'bus_ticket',
            content_name: item.item_name,
            value:        price,
            currency:     'IDR',
        })
    }

    // ── Add to Cart / Seat Selected ───────────────────────────

    const trackSeatSelected = ({ seatNumbers, scheduleSlug, origin, destination, totalPrice }) => {
        const items = seatNumbers.map(seat => ({
            item_id:   `${scheduleSlug}-${seat}`,
            item_name: `Kursi ${seat} ${origin}–${destination}`,
            price:     totalPrice / seatNumbers.length,
            quantity:  1,
        }))

        safeGtag('event', 'add_to_cart', {
            currency: 'IDR',
            value:    totalPrice,
            items,
        })

        safeFbq('track', 'AddToCart', {
            content_ids:  seatNumbers,
            content_type: 'bus_seat',
            value:        totalPrice,
            currency:     'IDR',
            num_items:    seatNumbers.length,
        })

        safeTtq('AddToCart', {
            value:    totalPrice,
            currency: 'IDR',
        })
    }

    // ── Begin Checkout ────────────────────────────────────────

    const trackBeginCheckout = ({ bookingCode, totalAmount, seatNumbers, origin, destination, promoCode = '' }) => {
        safeGtag('event', 'begin_checkout', {
            currency: 'IDR',
            value:    totalAmount,
            coupon:   promoCode,
            items:    seatNumbers.map(seat => ({
                item_id:   seat,
                item_name: `Kursi ${seat} ${origin}–${destination}`,
                price:     totalAmount / seatNumbers.length,
                quantity:  1,
            })),
        })

        safeFbq('track', 'InitiateCheckout', {
            content_ids:  seatNumbers,
            content_type: 'bus_ticket',
            value:        totalAmount,
            currency:     'IDR',
            num_items:    seatNumbers.length,
        })

        safeTtq('InitiateCheckout', {
            value:    totalAmount,
            currency: 'IDR',
        })
    }

    // ── Add Payment Info ──────────────────────────────────────

    const trackAddPaymentInfo = ({ bookingCode, totalAmount, paymentMethod }) => {
        safeGtag('event', 'add_payment_info', {
            currency:       'IDR',
            value:          totalAmount,
            payment_type:   paymentMethod,
        })

        safeFbq('track', 'AddPaymentInfo', {
            value:    totalAmount,
            currency: 'IDR',
        })

        safeTtq('AddPaymentInfo', {
            value:    totalAmount,
            currency: 'IDR',
        })
    }

    // ── Purchase (SUCCESS) ────────────────────────────────────

    const trackPurchase = ({
        bookingCode,
        totalAmount,
        subtotal,
        serviceFee,
        discount,
        seatNumbers,
        origin,
        destination,
        promoCode = '',
        passengerCount,
    }) => {
        const items = seatNumbers.map(seat => ({
            item_id:       seat,
            item_name:     `Kursi ${seat} ${origin}–${destination}`,
            item_category: 'bus_ticket',
            price:         subtotal / seatNumbers.length,
            quantity:      1,
        }))

        // GA4 purchase — most detailed
        safeGtag('event', 'purchase', {
            transaction_id: bookingCode,
            currency:       'IDR',
            value:          totalAmount,
            tax:            0,
            shipping:       0,
            coupon:         promoCode,
            items,
        })

        // Meta Pixel Purchase
        safeFbq('track', 'Purchase', {
            content_ids:  seatNumbers,
            content_type: 'bus_ticket',
            value:        totalAmount,
            currency:     'IDR',
            num_items:    passengerCount,
            order_id:     bookingCode,
        })

        // TikTok CompletePayment
        safeTtq('CompletePayment', {
            content_id:   bookingCode,
            content_type: 'bus_ticket',
            quantity:     passengerCount,
            value:        totalAmount,
            currency:     'IDR',
        })

        // Push to dataLayer for GTM (if used)
        try {
            window.dataLayer = window.dataLayer || []
            window.dataLayer.push({
                event:          'purchase',
                ecommerce: {
                    transaction_id: bookingCode,
                    value:          totalAmount,
                    currency:       'IDR',
                    items,
                },
            })
        } catch {}
    }

    // ── Promo Applied ─────────────────────────────────────────

    const trackPromoApplied = ({ code, discount }) => {
        safeGtag('event', 'select_promotion', {
            promotion_id:   code,
            promotion_name: code,
            creative_slot:  'checkout_promo_field',
        })
    }

    return {
        trackPageView,
        trackSearch,
        trackViewItem,
        trackSeatSelected,
        trackBeginCheckout,
        trackAddPaymentInfo,
        trackPurchase,
        trackPromoApplied,
    }
}
