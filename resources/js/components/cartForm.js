export default function cartForm() {
    return {
        customer_name: '',
        note: '',
        items: [],
        total: 0,

        async loadCart() {
            try {
                const res = await axios.get('/cart');
                if (!res.data.success) throw new Error(res.data.message);
                this.customer_name = res.data.customer_name ?? '';
                this.note = res.data.note ?? '';
                this.items = res.data.items ?? [];
                this.total = this.items.reduce((acc, i) => acc + i.subtotal, 0);
            } catch (e) {
                console.error(e);
                showToast(e.message || 'Gagal load cart', 'error');
            }
        },

        async removeItem(menuId, optionName) {
            try {
                const res = await axios.delete('/cart/item', {
                    data: { menu_id: menuId, option_name: optionName },
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (!res.data.success) throw new Error(res.data.message);
                showToast(res.data.message, 'info');
                this.loadCart();
                Alpine.store('cart').load();
            } catch (e) { console.error(e); showToast(e.message || 'Gagal hapus item', 'error'); }
        },

        async updateQty(menuId, optionName, qty) {
            try {
                const res = await axios.post('/cart/update-qty', {
                    menu_id: menuId,
                    option_name: optionName,
                    quantity: qty
                }, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });

                if (!res.data.success) throw new Error(res.data.message);

                this.loadCart();
                Alpine.store('cart').load();
            } catch (e) {
                console.error(e);
                showToast(e.message || 'Gagal update qty', 'error');
            }
        },


        async updateCustomer() {
            try {
                const res = await axios.post('/cart/update-customer', {
                    customer_name: this.customer_name,
                    note: this.note
                }, { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
                if (!res.data.success) throw new Error(res.data.message);
                showToast(res.data.message, 'success');
            } catch (e) { console.error(e); showToast(e.message || 'Gagal update customer', 'error'); }
        },

        async checkout() {
            if (!this.customer_name || this.items.length === 0) {
                showToast('Lengkapi nama dan item sebelum checkout', 'warning');
                return;
            }
            try {
                await this.updateCustomer();
                const res = await axios.post('/cart/checkout', {}, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (!res.data.success) throw new Error(res.data.message);
                showToast(res.data.message, 'success');
                setTimeout(() => window.location.href = '/', 1000);
            } catch (e) { console.error(e); showToast(e.message || 'Gagal checkout', 'error'); }
        }
    }
}
