export default function toast() {
    return {
        visible: false,
        message: '',
        type: 'success',

        init() {
            window.showToast = (msg, type = 'success') => {
                this.message = msg;
                this.type = type;
                this.visible = true;

                clearTimeout(this._timeout);
                this._timeout = setTimeout(() => this.visible = false, 3000);
            };
        },

        get toastTypeClass() {
            return {
                'bg-blue-800': this.type === 'success',
                'bg-red-600': this.type === 'error',
                'bg-yellow-600': this.type === 'warning',
                'bg-blue-600': this.type === 'info'
            };
        }
    };
}
