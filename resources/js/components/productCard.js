export default function productCard(menuId) {
    return {
        qty: 1,
        selectedOption: null,

        increase() { this.qty++; },
        decrease() { if (this.qty > 1) this.qty--; },
        setOption(name) { this.selectedOption = name; },

        async addToCart() {
            try {
                const res = await axios.post('/cart/add', {
                    menu_id: menuId,
                    quantity: this.qty,
                    options: this.selectedOption ? { name: this.selectedOption } : null
                }, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (!res.data.success) throw new Error(res.data.message);
                showToast(res.data.message, 'success');
                Alpine.store('cart').load();
                this.qty = 1;
            } catch (e) { console.error(e); showToast(e.message || 'Gagal add ke cart', 'error'); }
        }
    }
}
