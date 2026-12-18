<div
    x-data
    x-show="$store.booking && $store.booking.open"
    x-cloak
    @keydown.escape.window="if ($store.booking.open) $store.booking.close()"
    role="dialog"
    aria-modal="true"
    aria-labelledby="booking-sheet-title"
    class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center"
>
    <!-- Backdrop -->
    <div
        @click="$store.booking.close()"
        x-show="$store.booking.open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/75 backdrop-blur-sm"
    ></div>

    <!-- Bottom Sheet (Mobile) / Centered Dialog (Desktop) -->
    <div
        x-show="$store.booking.open"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 sm:scale-100 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 sm:scale-100 opacity-100"
        x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95 opacity-0"
        class="relative z-10 w-full sm:max-w-lg max-h-[90dvh] flex flex-col bg-card border-t sm:border border-white/10 rounded-t-3xl sm:rounded-3xl shadow-2xl overflow-hidden"
    >
        <!-- Mobile Drag Handle -->
        <div class="sm:hidden flex justify-center pt-3 pb-1">
            <span class="w-10 h-1 rounded-full bg-white/20"></span>
        </div>

        <!-- Header -->
        <div class="flex items-start justify-between gap-4 px-5 sm:px-6 pt-3 sm:pt-6 pb-4 border-b border-white/10">
            <div>
                <p class="text-xs uppercase tracking-wider text-accent font-semibold mb-1" x-text="$store.booking.serviceTitle"></p>
                <h3 id="booking-sheet-title" class="text-xl font-bold text-primary" x-text="$store.booking.packageTitle"></h3>
            </div>
            <button
                type="button"
                @click="$store.booking.close()"
                aria-label="{{ __('messages.close') }}"
                class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:text-primary hover:bg-white/10 transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Scrollable Body -->
        <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-5 space-y-5">
            <!-- Base Price + Active Currency -->
            <div class="flex items-center justify-between rounded-2xl bg-surface/80 border border-white/5 px-4 py-3">
                <span class="text-sm text-gray-400">{{ __('messages.wa_package_label') }}</span>
                <span
                    class="text-lg font-bold text-accent"
                    dir="ltr"
                    x-text="$store.currency ? $store.currency.formatFullFromOld($store.booking.baseOldSyp) : ''"
                ></span>
            </div>

            <!-- Optional Structured Add-ons -->
            <template x-if="$store.booking.addons.length > 0">
                <div class="space-y-3">
                    <p class="text-sm font-semibold text-primary">{{ __('messages.optional_addons') }}</p>
                    <div class="space-y-2.5">
                        <template x-for="addon in $store.booking.addons" :key="addon.id">
                            <div
                                class="rounded-2xl border p-3.5 transition-colors"
                                :class="$store.booking.isAddonSelected(addon.id) ? 'border-accent/60 bg-accent/10' : 'border-white/10 bg-surface/50'"
                            >
                                <div class="flex items-center justify-between gap-3">
                                    <label class="flex items-start gap-3 cursor-pointer flex-1 min-h-[44px] py-1">
                                        <input
                                            type="checkbox"
                                            :checked="$store.booking.isAddonSelected(addon.id)"
                                            @change="$store.booking.toggleAddon(addon)"
                                            class="mt-1 w-5 h-5 rounded border-white/20 bg-dark text-accent focus:ring-accent"
                                        >
                                        <span class="flex-1">
                                            <span class="block text-sm font-medium text-primary" x-text="addon.name"></span>
                                            <span
                                                x-show="addon.description"
                                                class="block text-xs text-gray-400 mt-0.5"
                                                x-text="addon.description"
                                            ></span>
                                        </span>
                                    </label>
                                    <span
                                        class="text-sm font-semibold text-accent whitespace-nowrap"
                                        dir="ltr"
                                        x-text="'+' + ($store.currency ? $store.currency.formatFullFromOld(addon.priceOldSyp) : '')"
                                    ></span>
                                </div>

                                <!-- Quantity Controls when supported & selected -->
                                <div
                                    x-show="addon.supportsQuantity && $store.booking.isAddonSelected(addon.id)"
                                    class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-end gap-3"
                                >
                                    <button
                                        type="button"
                                        @click="$store.booking.decrementAddon(addon)"
                                        class="w-9 h-9 rounded-full bg-white/10 text-primary hover:bg-accent hover:text-dark font-bold transition-colors"
                                        aria-label="-"
                                    >−</button>
                                    <span class="min-w-[2rem] text-center text-sm font-bold text-primary" x-text="$store.booking.addonQuantity(addon.id)"></span>
                                    <button
                                        type="button"
                                        @click="$store.booking.incrementAddon(addon)"
                                        class="w-9 h-9 rounded-full bg-white/10 text-primary hover:bg-accent hover:text-dark font-bold transition-colors"
                                        aria-label="+"
                                    >+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Preferred Date (Optional, prevents past dates) -->
            <div>
                <label for="booking-preferred-date" class="block text-sm font-medium text-primary mb-1.5">
                    {{ __('messages.preferred_date') }}
                    <span class="text-xs text-gray-500 font-normal">({{ __('messages.optional') }})</span>
                </label>
                <input
                    id="booking-preferred-date"
                    type="date"
                    min="{{ now()->toDateString() }}"
                    x-model="$store.booking.preferredDate"
                    class="w-full min-h-[48px] rounded-xl bg-surface border border-white/10 px-4 py-2.5 text-primary focus:border-accent focus:outline-none"
                >
            </div>

            <!-- Optional Notes -->
            <div>
                <label for="booking-notes" class="block text-sm font-medium text-primary mb-1.5">
                    {{ __('messages.additional_notes') }}
                    <span class="text-xs text-gray-500 font-normal">({{ __('messages.optional') }})</span>
                </label>
                <textarea
                    id="booking-notes"
                    rows="2"
                    maxlength="500"
                    x-model="$store.booking.notes"
                    placeholder="{{ __('messages.notes_placeholder') }}"
                    class="w-full rounded-xl bg-surface border border-white/10 px-4 py-2.5 text-primary placeholder:text-gray-500 focus:border-accent focus:outline-none"
                ></textarea>
            </div>

            <p class="text-xs text-gray-400 leading-relaxed">
                {{ __('messages.booking_availability_notice') }}
            </p>

            <p x-show="$store.booking.error" x-text="$store.booking.error" class="text-xs text-red-400"></p>
        </div>

        <!-- Sticky Footer with Live Total & WhatsApp CTA -->
        <div class="border-t border-white/10 bg-dark/90 px-5 sm:px-6 pt-4 pb-safe space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-400">{{ __('messages.estimated_total') }}</span>
                <span
                    class="text-2xl font-bold text-accent"
                    dir="ltr"
                    x-text="$store.currency ? $store.currency.formatFullFromOld($store.booking.totalOldSyp()) : ''"
                ></span>
            </div>

            <button
                type="button"
                :disabled="$store.booking.submitting"
                @click="$store.booking.submitToWhatsApp()"
                class="btn-whatsapp w-full disabled:opacity-60"
            >
                <svg class="w-5 h-5 fill-current flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/>
                </svg>
                <span>{{ __('messages.continue_whatsapp') }}</span>
            </button>

            <a
                :href="$store.booking.directWhatsappUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="block text-center text-xs text-gray-400 hover:text-accent transition-colors py-1"
            >
                {{ __('messages.direct_whatsapp') }}
            </a>
        </div>
    </div>
</div>
