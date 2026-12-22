<div 
    x-data="toast()" 
    x-init="init()" 
    x-show="visible" 
    x-transition 
    x-bind:class="toastTypeClass"
    class="fixed bottom-4 right-4 max-w-xs sm:max-w-sm px-4 py-3 rounded-lg text-white shadow-lg z-50 text-sm font-medium flex items-center space-x-2"
    style="display: none;"
>
    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
    </svg>
    <span x-text="message"></span>
</div>
