import './bootstrap';

import Alpine from 'alpinejs';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import { Fancybox } from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

window.Alpine = Alpine;
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination, Autoplay };
window.Fancybox = Fancybox;

const defaultCurrencyConfig = {
  current: 'SYP_NEW',
  default: 'SYP_NEW',
  usdAvailable: false,
  usdRate: null,
  cookieName: 'selected_currency',
  cookieMaxAge: 365 * 86400,
  currencies: {
    SYP_NEW: { code: 'SYP_NEW', label: 'New Syrian Pound', short: 'New SYP', unit: 'New SYP', position: 'suffix', available: true },
    SYP_OLD: { code: 'SYP_OLD', label: 'Old Syrian Pound', short: 'Old SYP', unit: 'Old SYP', position: 'suffix', available: true },
    USD: { code: 'USD', label: 'US Dollar', short: 'USD', unit: '$', position: 'prefix', available: false },
  },
};

function formatNumericString(value, maxDecimals = 2) {
  const num = Number(value);
  if (!Number.isFinite(num)) {
    return '';
  }

  const factor = Math.pow(10, maxDecimals);
  const rounded = Math.round((num + Number.EPSILON) * factor) / factor;
  const fixed = rounded.toFixed(maxDecimals);
  const trimmed = fixed.replace(/\.?0+$/, '');
  const normalized = trimmed === '-0' || trimmed === '' ? '0' : trimmed;
  const negative = normalized.startsWith('-');
  const unsigned = negative ? normalized.slice(1) : normalized;
  const [intPart, decPart] = unsigned.split('.');
  const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

  return (negative ? '-' : '') + (decPart ? `${formattedInt}.${decPart}` : formattedInt);
}

Alpine.store('ui', {
  overlayCount: 0,
  get overlayOpen() {
    return this.overlayCount > 0;
  },
  pushOverlay() {
    this.overlayCount++;
    document.body.classList.add('overflow-hidden');
  },
  popOverlay() {
    this.overlayCount = Math.max(0, this.overlayCount - 1);
    if (this.overlayCount === 0) {
      document.body.classList.remove('overflow-hidden');
    }
  },
});

Alpine.store('currency', {
  ...(window.__CURRENCY_CONFIG__ || defaultCurrencyConfig),

  init() {
    const cfg = window.__CURRENCY_CONFIG__ || defaultCurrencyConfig;
    this.current = cfg.current;
    this.default = cfg.default;
    this.usdAvailable = Boolean(cfg.usdAvailable);
    this.usdRate = cfg.usdRate ? Number(cfg.usdRate) : null;
    this.cookieName = cfg.cookieName || 'selected_currency';
    this.cookieMaxAge = cfg.cookieMaxAge || 365 * 86400;
    this.currencies = cfg.currencies || defaultCurrencyConfig.currencies;

    if (!this.isAvailable(this.current)) {
      this.current = this.default;
    }
  },

  isAvailable(code) {
    return Boolean(this.currencies && this.currencies[code] && this.currencies[code].available);
  },

  activeMeta() {
    return (this.currencies && this.currencies[this.current]) || this.currencies[this.default];
  },

  setCurrency(code) {
    if (!this.isAvailable(code)) {
      return;
    }

    this.current = code;
    const secureFlag = window.location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${encodeURIComponent(this.cookieName)}=${encodeURIComponent(code)}; max-age=${this.cookieMaxAge}; path=/; SameSite=Lax${secureFlag}`;
  },

  isPrefix() {
    return this.activeMeta()?.position === 'prefix';
  },

  unit() {
    return this.activeMeta()?.unit || '';
  },

  formatNumberFromOld(oldAmount) {
    if (oldAmount === null || oldAmount === undefined || oldAmount === '') {
      return '';
    }

    const baseOld = Number(oldAmount);
    if (!Number.isFinite(baseOld)) {
      return '';
    }

    if (this.current === 'SYP_OLD') {
      return formatNumericString(baseOld, 2);
    }

    const newSyp = baseOld / 100;

    if (this.current === 'USD') {
      if (!this.usdAvailable || !this.usdRate || this.usdRate <= 0) {
        return formatNumericString(newSyp, 2);
      }

      return formatNumericString(newSyp / this.usdRate, 2);
    }

    return formatNumericString(newSyp, 2);
  },

  formatFullFromOld(oldAmount) {
    const num = this.formatNumberFromOld(oldAmount);
    if (!num) return '';
    return this.isPrefix() ? `${this.unit()}${num}` : `${num} ${this.unit()}`;
  },
});

Alpine.store('booking', {
  open: false,
  submitting: false,
  error: '',
  triggerEl: null,
  packageId: null,
  serviceTitle: '',
  packageTitle: '',
  baseOldSyp: 0,
  addons: [],
  selectedAddons: {},
  preferredDate: '',
  notes: '',
  directWhatsappUrl: '#',

  openSheet(payload, triggerEl = null) {
    this.triggerEl = triggerEl;
    this.packageId = payload.packageId;
    this.serviceTitle = payload.serviceTitle || '';
    this.packageTitle = payload.packageTitle || '';
    this.baseOldSyp = Number(payload.baseOldSyp || 0);
    this.addons = Array.isArray(payload.addons) ? payload.addons : [];
    this.selectedAddons = {};
    this.preferredDate = '';
    this.notes = '';
    this.error = '';
    this.submitting = false;
    this.directWhatsappUrl = payload.directWhatsappUrl || '#';

    if (!this.open) {
      this.open = true;
      Alpine.store('ui').pushOverlay();
    }
  },

  close() {
    if (this.open) {
      this.open = false;
      Alpine.store('ui').popOverlay();
      if (this.triggerEl && typeof this.triggerEl.focus === 'function') {
        requestAnimationFrame(() => this.triggerEl.focus());
      }
    }
  },

  toggleAddon(addon) {
    if (this.selectedAddons[addon.id]) {
      delete this.selectedAddons[addon.id];
    } else {
      this.selectedAddons[addon.id] = 1;
    }
    this.selectedAddons = { ...this.selectedAddons };
  },

  isAddonSelected(id) {
    return Boolean(this.selectedAddons[id]);
  },

  addonQuantity(id) {
    return this.selectedAddons[id] || 1;
  },

  incrementAddon(addon) {
    const current = this.selectedAddons[addon.id] || 1;
    const max = Number(addon.maxQuantity || 10);
    this.selectedAddons[addon.id] = Math.min(max, current + 1);
    this.selectedAddons = { ...this.selectedAddons };
  },

  decrementAddon(addon) {
    const current = this.selectedAddons[addon.id] || 1;
    if (current <= 1) {
      delete this.selectedAddons[addon.id];
    } else {
      this.selectedAddons[addon.id] = current - 1;
    }
    this.selectedAddons = { ...this.selectedAddons };
  },

  totalOldSyp() {
    let total = Number.isFinite(this.baseOldSyp) ? this.baseOldSyp : 0;
    for (const addon of this.addons) {
      const qty = this.selectedAddons[addon.id];
      if (qty && qty > 0) {
        total += Number(addon.priceOldSyp || 0) * qty;
      }
    }
    return total;
  },

  async submitToWhatsApp() {
    if (this.submitting || !this.packageId) return;
    this.submitting = true;
    this.error = '';

    const addonsPayload = Object.entries(this.selectedAddons).map(([id, quantity]) => ({
      id: Number(id),
      quantity: Number(quantity),
    }));

    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const response = await fetch('/booking/whatsapp-url', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify({
          package_id: this.packageId,
          preferred_date: this.preferredDate || null,
          addons: addonsPayload,
          notes: this.notes || null,
          currency: Alpine.store('currency').current,
          locale: document.documentElement.lang || 'ar',
        }),
      });

      if (!response.ok) {
        throw new Error('Request failed');
      }

      const data = await response.json();
      if (data.whatsapp_url && data.whatsapp_url !== '#') {
        window.open(data.whatsapp_url, '_blank', 'noopener,noreferrer');
        this.close();
      } else if (this.directWhatsappUrl && this.directWhatsappUrl !== '#') {
        window.open(this.directWhatsappUrl, '_blank', 'noopener,noreferrer');
        this.close();
      }
    } catch {
      this.error = document.documentElement.lang === 'ar'
        ? 'حدث خطأ أثناء تجهيز الرسالة. يمكنك التواصل مباشرة عبر واتساب.'
        : 'Could not prepare the inquiry. Please use Direct WhatsApp Chat below.';
    } finally {
      this.submitting = false;
    }
  },
});

if (document.querySelector('[data-fancybox]')) {
  Fancybox.bind("[data-fancybox]", {
    Toolbar: {
      display: {
        left: ["infobar"],
        middle: ["zoomIn", "zoomOut", "toggle1to1"],
        right: ["thumbs", "close"],
      },
    },
    on: {
      init: () => Alpine.store('ui').pushOverlay(),
      destroy: () => Alpine.store('ui').popOverlay(),
    },
  });
}

Alpine.start();
