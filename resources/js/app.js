import './bootstrap';


import Alpine from 'alpinejs';
import cartForm from './components/cartForm';
import toast from './components/toast';
import productCard from './components/productCard';
import cartBadge from './components/cartBadge';
import menuFilter from './components/menuFilter';
import orderPolling from './components/ordersPolling';
window.Alpine = Alpine;

Alpine.data('cartForm', cartForm);

// Registering the cartForm component

Alpine.data('cartForm', cartForm);
Alpine.data('toast', toast);
Alpine.data('productCard', productCard);
Alpine.data('cartBadge', cartBadge);
Alpine.data('menuFilter', menuFilter);
Alpine.data('orderPolling', orderPolling);

document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        count: 0,
        async load() {
            try {
                const res = await fetch('/cart/count', { cache: 'no-store' });
                if (!res.ok) {
                    this.count = 0;
                    return;
                }
                const data = await res.json();
                this.count = data.count ?? 0;
            } catch (err) {
                this.count = 0;
            }
        }
    });
});

// begitu Alpine siap, langsung sync sekali
document.addEventListener('DOMContentLoaded', () => {
    Alpine.store('cart').load();
});






Alpine.store('theme', {
    isDark: false,
    init() {
        this.isDark = localStorage.getItem('theme') === 'dark'
            || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
    },
    toggle() {
        this.isDark = !this.isDark;
        localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
    }
});

Alpine.start();
