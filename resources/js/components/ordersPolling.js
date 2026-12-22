export default function orderPolling(url) {
    return {
        orders: [],
        timer: null,

        async fetchOrders() {
            try {
                const response = await axios.get(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                this.orders = this.parseFromScript(response.data);
            } catch (error) {
                console.error('Gagal fetch order:', error);
            }
        },

        parseFromScript(html) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const script = doc.querySelector('script[type="application/json"]');
            if (!script) return [];
            return JSON.parse(script.textContent);
        },

        init() {
            this.fetchOrders();
            this.timer = setInterval(() => this.fetchOrders(), 5000);
        }
    };
}
