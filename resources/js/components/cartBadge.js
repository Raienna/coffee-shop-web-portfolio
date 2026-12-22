export default function cartBadge() {
    return {
        count: 0,

        async load() {
            try {
                if (!window.hasTableCode) {
                    this.count = 0;
                    return;
                }

                const res = await fetch('/cart/count');
                if (!res.ok) {
                    this.count = 0;
                    return;
                }

                const data = await res.json();
                this.count = data.count ?? 0;

            } catch (err) {
                console.error('❌ Load cart count gagal:', err);
                this.count = 0;
            }
        }
    };
}
