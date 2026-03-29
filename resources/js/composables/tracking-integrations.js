/**
 * TRACKING INTEGRATION — where to add calls in each Vue page
 * ============================================================
 * This file documents the exact additions needed in each page.
 * Apply these changes to the respective .vue files.
 */

// ─────────────────────────────────────────────────────────────
// 1. resources/js/app.js  — add after createApp
// ─────────────────────────────────────────────────────────────
/*
import { setupInertiaTracking } from '@/composables/useInertiaTracking'

createInertiaApp({
  // ... existing config ...
  setup({ el, App, props, plugin }) {
    const app = createApp({ render: () => h(App, props) })
      .use(plugin)
      .use(ZiggyVue)
      .use(pinia)
      .mount(el)

    setupInertiaTracking()   // ← ADD THIS
    return app
  },
})
*/

// ─────────────────────────────────────────────────────────────
// 2. Pages/Search/Index.vue — fire Search event when page loads
// ─────────────────────────────────────────────────────────────
/*
// In <script setup>:
import { useTracking } from '@/composables/useTracking'
const { trackSearch } = useTracking()

onMounted(() => {
  trackSearch({
    origin:      props.origin.name,
    destination: props.destination.name,
    date:        props.travelDate,
    passengers:  props.passengers,
  })
})
*/

// ─────────────────────────────────────────────────────────────
// 3. Pages/Ticket/Show.vue — ViewContent when schedule detail loads
// ─────────────────────────────────────────────────────────────
/*
import { useTracking } from '@/composables/useTracking'
const { trackViewItem } = useTracking()

onMounted(() => {
  trackViewItem({
    scheduleSlug: props.schedule.slug,
    busName:      props.schedule.bus_name,
    busClass:     props.schedule.bus_class_label,
    origin:       props.schedule.origin_city,
    destination:  props.schedule.destination_city,
    price:        props.priceInfo.base_price,
    travelDate:   props.travelDate,
  })
})
*/

// ─────────────────────────────────────────────────────────────
// 4. Pages/Seat/Index.vue — AddToCart when seats confirmed
// ─────────────────────────────────────────────────────────────
/*
import { useTracking } from '@/composables/useTracking'
const { trackSeatSelected } = useTracking()

// In proceedToCheckout(), before router.get():
trackSeatSelected({
  seatNumbers:  seatNumbers,
  scheduleSlug: props.schedule.slug,
  origin:       props.schedule.origin_city,
  destination:  props.schedule.destination_city,
  totalPrice:   totalSeatPrice.value,
})
*/

// ─────────────────────────────────────────────────────────────
// 5. Pages/Checkout/Index.vue — InitiateCheckout on mount
// ─────────────────────────────────────────────────────────────
/*
import { useTracking } from '@/composables/useTracking'
const { trackBeginCheckout, trackPromoApplied } = useTracking()

onMounted(() => {
  trackBeginCheckout({
    bookingCode:  null, // not created yet
    totalAmount:  props.pricing.total,
    seatNumbers:  props.seatNumbers,
    origin:       props.schedule.origin_city,
    destination:  props.schedule.destination_city,
  })
})

// In applyPromo():
const applyPromo = ({ code, discount }) => {
  // ... existing code ...
  trackPromoApplied({ code, discount })
}
*/

// ─────────────────────────────────────────────────────────────
// 6. Pages/Payment/Show.vue — AddPaymentInfo when method selected
// ─────────────────────────────────────────────────────────────
/*
import { useTracking } from '@/composables/useTracking'
const { trackAddPaymentInfo } = useTracking()

// In initMidtransPayment() / initiateRedirectPayment():
trackAddPaymentInfo({
  bookingCode:   props.booking.code,
  totalAmount:   props.booking.total_amount,
  paymentMethod: selectedMethod.value,
})
*/

// ─────────────────────────────────────────────────────────────
// 7. Pages/Payment/Success.vue — PURCHASE on mount (most important)
// ─────────────────────────────────────────────────────────────
/*
import { onMounted } from 'vue'
import { useTracking } from '@/composables/useTracking'
const { trackPurchase } = useTracking()

onMounted(() => {
  // Only fire once — use sessionStorage guard to prevent double-fire on refresh
  const key = `purchase_fired_${props.booking.code}`
  if (sessionStorage.getItem(key)) return
  sessionStorage.setItem(key, '1')

  trackPurchase({
    bookingCode:     props.booking.code,
    totalAmount:     props.booking.total_amount,   // from server
    subtotal:        props.booking.subtotal,
    serviceFee:      props.booking.service_fee,
    discount:        props.booking.discount ?? 0,
    seatNumbers:     props.booking.seat_numbers,
    origin:          props.booking.origin_city,
    destination:     props.booking.destination_city,
    passengerCount:  props.booking.passenger_count,
  })
})
*/
