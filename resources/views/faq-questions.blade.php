<x-apps-layout>
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <!-- Chat Header - Enhanced for mobile -->
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6 py-3 sm:py-4">
            <div class="flex items-center space-x-2 sm:space-x-4">
                
                <!-- Bot Info - Better mobile layout -->
                <div class="flex-1 min-w-0">
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white truncate">
                        <i class="fa-solid fa-robot mr-2"></i> Coffee Shop Assistant
                    </h1>
                    <p class="text-xs sm:text-sm text-green-600 dark:text-green-400 flex items-center mt-3 ml-3">
                        <span class="inline-flex items-center">
                            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-green-500 rounded-full mr-1.5 sm:mr-2 animate-pulse"></span>
                            <span class="truncate">Online - Siap membantu Anda!</span>
                        </span>
                    </p>
                </div>
            </div>
        </div>

    <!-- Chat Container - Enhanced responsive design -->
    <div class="max-w-6xl mx-auto px-2 sm:px-4 lg:px-6 py-2 sm:py-4 lg:py-6">
        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-xl sm:rounded-2xl lg:rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-600 overflow-hidden">
            
            <!-- Chat Messages Area - Better mobile height -->
            <div class="h-[70vh] sm:h-96 lg:h-[32rem] overflow-y-auto p-3 sm:p-4 lg:p-6 scroll-smooth" id="chatMessages">
                
                <!-- Welcome Message - Enhanced mobile design -->
                <div class="flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-orange-200 dark:ring-orange-800">
                        <x-application-logo class="w-6 h-6 text-white" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl sm:rounded-2xl rounded-tl-sm p-3 sm:p-4 shadow-lg border border-gray-200 dark:border-gray-600">
                            <p class="text-sm sm:text-base text-gray-800 dark:text-gray-200 leading-relaxed">
                                <span class="font-semibold">Halo!</span> Selamat datang di Coffee Shop kami! 
                                <br class="hidden sm:block">
                                Saya siap membantu menjawab pertanyaan Anda. 
                                <br class="sm:hidden">
                                Silakan pilih kategori yang ingin Anda ketahui informasinya.
                            </p>
                        </div>
                        <div class="mt-1.5 sm:mt-2 text-xs text-gray-500 dark:text-gray-400 ml-3 sm:ml-4">
                            {{ now()->format('H:i') }} • Coffee Shop Bot
                        </div>
                    </div>
                </div>

                <!-- Category Selection - Responsive grid -->
                <div class="flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6" id="categoryMessage">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-orange-200 dark:ring-orange-800">
                        <x-application-logo class="w-6 h-6 text-white" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl sm:rounded-2xl rounded-tl-sm p-3 sm:p-4 shadow-lg border border-gray-200 dark:border-gray-600">
                            <p class="text-sm sm:text-base text-gray-800 dark:text-gray-200 leading-relaxed mb-3 sm:mb-4 font-medium">
                                Silakan pilih kategori FAQ yang ingin Anda ketahui:
                            </p>
                            
                            <!-- Category Grid - Responsive layout -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                                @foreach($faqs->groupBy('category') as $category => $items)
                                    <button onclick="selectCategory('{{ $category }}', '{{ ucfirst($category ?? 'Umum') }}')" 
                                            class="category-tab flex items-center p-2.5 sm:p-3 lg:p-4 bg-white dark:bg-gray-600 border border-gray-200 dark:border-gray-500 rounded-lg sm:rounded-xl hover:bg-orange-100 hover:border-orange-300 dark:hover:bg-gray-550 dark:hover:border-gray-400 transition-all duration-300 text-left group shadow-sm hover:shadow-md transform hover:scale-105">
                                        <div class="flex-shrink-0 mr-2 sm:mr-3">
                                            @switch($category)
                                                @case('menu')
                                                    <div class="w-6 h-6 sm:w-8 sm:h-8 bg-gradient-to-br from-orange-100 to-orange-200 dark:from-orange-900 dark:to-orange-800 rounded-lg flex items-center justify-center shadow-sm">
                                                        <span class="text-blue-600 dark:text-orange-400 text-sm sm:text-lg"><i class="fa-regular fa-circle-question"></i></span>
                                                    </div>
                                                @break
                                                @case('pemesanan')
                                                    <div class="w-6 h-6 sm:w-8 sm:h-8 bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900 dark:to-blue-800 rounded-lg flex items-center justify-center shadow-sm">
                                                        <span class="text-blue-600 dark:text-blue-400 text-sm sm:text-lg"><i class="fa-regular fa-circle-question"></i></span>
                                                    </div>
                                                @break
                                                @case('pembayaran')
                                                    <div class="w-6 h-6 sm:w-8 sm:h-8 bg-gradient-to-br from-green-100 to-green-200 dark:from-green-900 dark:to-green-800 rounded-lg flex items-center justify-center shadow-sm">
                                                        <span class="text-blue-600 dark:text-green-400 text-sm sm:text-lg"><i class="fa-regular fa-circle-question"></i></span>
                                                    </div>
                                                @break
                                                @default
                                                    <div class="w-6 h-6 sm:w-8 sm:h-8 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-800 rounded-lg flex items-center justify-center shadow-sm">
                                                        <span class="text-blue-600 dark:text-gray-400 text-sm sm:text-lg"><i class="fa-regular fa-circle-question"></i></span>
                                                    </div>
                                            @endswitch
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors duration-300 truncate">
                                                {{ ucfirst($category ?? 'Umum') }}
                                            </h3>
                                            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate">
                                                {{ $items->count() }} pertanyaan tersedia
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0 ml-2">
                                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gray-400 group-hover:text-orange-500 group-hover:translate-x-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-1.5 sm:mt-2 text-xs text-gray-500 dark:text-gray-400 ml-3 sm:ml-4">
                            {{ now()->format('H:i') }} • Coffee Shop Bot
                        </div>
                    </div>
                </div>

                <!-- Typing Indicator -->
                <div id="typingIndicator" class="hidden flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-orange-200 dark:ring-orange-800">
                        <x-application-logo class="w-6 h-6 text-white" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl sm:rounded-2xl rounded-tl-sm p-3 sm:p-4 shadow-lg border border-gray-200 dark:border-gray-600">
                            <div class="flex items-center space-x-1">
                                <div class="typing-dots">
                                    <div class="dot bg-orange-500"></div>
                                    <div class="dot bg-orange-500"></div>
                                    <div class="dot bg-orange-500"></div>
                                </div>
                                <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 ml-2">Coffee Shop Bot sedang mengetik...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<script>
// ========================================================================================
// CONSTANTS & GLOBAL VARIABLES
// ========================================================================================
const faqData = @json($faqs->groupBy('category'));
let currentCategory = null;
const isMobile = window.innerWidth < 640;

// ========================================================================================
// MAIN FUNCTIONS
// ========================================================================================

function selectCategory(category, categoryName) {
    currentCategory = category;
    showTypingIndicator();
    
    setTimeout(() => {
        hideTypingIndicator();
        showQuestions(category, categoryName);
    }, isMobile ? 1000 : 1500);
}

function showQuestions(category, categoryName) {
    const chatMessages = document.getElementById('chatMessages');
    const items = faqData[category] || [];
    
    const questionsMessage = document.createElement('div');
    questionsMessage.className = 'flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6';
    
    questionsMessage.innerHTML = `
        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-orange-200 dark:ring-orange-800">
            <x-application-logo class="w-6 h-6 text-white" />
        </div>
        <div class="flex-1 min-w-0">
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl sm:rounded-2xl rounded-tl-sm p-3 sm:p-4 shadow-lg border border-gray-200 dark:border-gray-600">
                <p class="text-sm sm:text-base text-gray-800 dark:text-gray-200 leading-relaxed mb-3 sm:mb-4 font-medium">
                    Berikut adalah pertanyaan untuk kategori <strong>${categoryName}</strong>:
                </p>
                <div class="space-y-1.5 sm:space-y-2">
                    ${items.map((faq, index) => `
                        <button onclick="showAnswer('${category}', ${index})" 
                                class="w-full text-left p-2.5 sm:p-3 bg-white dark:bg-gray-600 border border-gray-200 dark:border-gray-500 rounded-lg hover:bg-orange-100 hover:border-orange-300 dark:hover:bg-gray-550 dark:hover:border-gray-400 transition-all duration-300 text-xs sm:text-sm group shadow-sm hover:shadow-md transform hover:scale-[1.02]">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-800 dark:text-gray-200 pr-2 flex-1 font-medium">${faq.question}</span>
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gray-400 group-hover:text-orange-500 transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </button>
                    `).join('')}
                </div>
                <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                    <button onclick="backToCategories()" 
                            class="text-orange-600 dark:text-orange-400 hover:text-orange-700 text-xs sm:text-sm font-medium transition-colors duration-200">
                        ← Kembali ke kategori
                    </button>
                </div>
            </div>
            <div class="mt-1.5 sm:mt-2 text-xs text-gray-500 dark:text-gray-400 ml-3 sm:ml-4">
                ${new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} • Coffee Shop Bot
            </div>
        </div>
    `;
    
    chatMessages.appendChild(questionsMessage);
    scrollToBottom();
}

function showAnswer(category, questionIndex) {
    const items = faqData[category] || [];
    const faq = items[questionIndex];
    
    if (!faq) return;
    
    addUserMessage(faq.question);
    showTypingIndicator();
    
    setTimeout(() => {
        hideTypingIndicator();
        addBotMessage(faq.answer);
        
        setTimeout(() => {
            addQuickActions(category);
        }, isMobile ? 300 : 500);
    }, isMobile ? 1500 : 2000);
}

// ========================================================================================
// MESSAGE FUNCTIONS
// ========================================================================================

function addUserMessage(message) {
    const chatMessages = document.getElementById('chatMessages');
    const userMessage = document.createElement('div');
    userMessage.className = 'flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6 justify-end';
    
    userMessage.innerHTML = `
        <div class="flex-1 max-w-xs sm:max-w-sm lg:max-w-md">
            <div class="bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-xl sm:rounded-2xl rounded-tr-sm p-3 sm:p-4 shadow-lg">
                <p class="text-sm sm:text-base leading-relaxed font-medium">${message}</p>
            </div>
            <div class="mt-1.5 sm:mt-2 text-xs text-gray-500 dark:text-gray-400 mr-3 sm:mr-4 text-right">
                ${new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} • Anda
            </div>
        </div>
        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-gray-300 to-gray-400 dark:from-gray-600 dark:to-gray-700 rounded-full flex items-center justify-center shadow-lg flex-shrink-0">
            <span class="text-sm sm:text-lg">👤</span>
        </div>
    `;
    
    chatMessages.appendChild(userMessage);
    scrollToBottom();
}

function addBotMessage(message) {
    const chatMessages = document.getElementById('chatMessages');
    const botMessage = document.createElement('div');
    botMessage.className = 'flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6';
    
    botMessage.innerHTML = `
        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-orange-200 dark:ring-orange-800">
            <x-application-logo class="w-6 h-6 text-white" />
        </div>
        <div class="flex-1 min-w-0">
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl sm:rounded-2xl rounded-tl-sm p-3 sm:p-4 shadow-lg border border-gray-200 dark:border-gray-600">
                <p class="text-sm sm:text-base text-gray-800 dark:text-gray-200 leading-relaxed font-medium">${message}</p>
                <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                    <button onclick="copyToClipboard('${message.replace(/'/g, "\\\'")}')" 
                            class="inline-flex items-center text-orange-600 dark:text-orange-400 hover:text-orange-700 text-xs sm:text-sm font-medium transition-colors duration-200">
                        <span class="mr-1.5"><fa-icon icon="clipboard" /></span>
                        <span class="hidden sm:inline">Salin jawaban</span>
                        <span class="sm:hidden">Salin</span>
                    </button>
                </div>
            </div>
            <div class="mt-1.5 sm:mt-2 text-xs text-gray-500 dark:text-gray-400 ml-3 sm:ml-4">
                ${new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} • Coffee Shop Bot
            </div>
        </div>
    `;
    
    chatMessages.appendChild(botMessage);
    scrollToBottom();
}

function addQuickActions(category) {
    const chatMessages = document.getElementById('chatMessages');
    const quickActions = document.createElement('div');
    quickActions.className = 'flex items-start space-x-2 sm:space-x-3 lg:space-x-4 mb-4 sm:mb-6';
    
    quickActions.innerHTML = `
        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-orange-200 dark:ring-orange-800">
            <x-application-logo class="w-6 h-6 text-white" />
        </div>
        <div class="flex-1 min-w-0">
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl sm:rounded-2xl rounded-tl-sm p-3 sm:p-4 shadow-lg border border-gray-200 dark:border-gray-600">
                <p class="text-sm sm:text-base text-gray-800 dark:text-gray-200 leading-relaxed mb-3 font-medium">
                    Apakah jawaban ini membantu? Anda bisa:
                </p>
                <div class="flex flex-col sm:flex-row flex-wrap gap-2">
                    <button onclick="selectCategory('${category}', '${category.charAt(0).toUpperCase() + category.slice(1)}')" 
                            class="px-3 py-2 bg-white dark:bg-gray-600 border border-gray-200 dark:border-gray-500 rounded-lg text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-orange-100 hover:border-orange-300 dark:hover:bg-gray-550 dark:hover:border-gray-400 transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                        <span class="hidden sm:inline">Lihat pertanyaan lain di kategori ini</span><span class="sm:hidden">Pertanyaan lain</span>
                    </button>
                    <button onclick="backToCategories()" 
                            class="px-3 py-2 bg-white dark:bg-gray-600 border border-gray-200 dark:border-gray-500 rounded-lg text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-orange-100 hover:border-orange-300 dark:hover:bg-gray-550 dark:hover:border-gray-400 transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                        <span class="hidden sm:inline">Pilih kategori lain</span><span class="sm:hidden">Kategori lain</span>
                    </button>
                    <button onclick="resetChat()" 
                            class="px-3 py-2 bg-white dark:bg-gray-600 border border-gray-200 dark:border-gray-500 rounded-lg text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-orange-100 hover:border-orange-300 dark:hover:bg-gray-550 dark:hover:border-gray-400 transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                        <span class="hidden sm:inline">Mulai dari awal</span><span class="sm:hidden">Reset</span>
                    </button>
                </div>
            </div>
            <div class="mt-1.5 sm:mt-2 text-xs text-gray-500 dark:text-gray-400 ml-3 sm:ml-4">
                ${new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} • Coffee Shop Bot
            </div>
        </div>
    `;
    
    chatMessages.appendChild(quickActions);
    scrollToBottom();
}

// ========================================================================================
// UTILITY FUNCTIONS
// ========================================================================================

function backToCategories() {
    const chatMessages = document.getElementById('chatMessages');
    const messages = chatMessages.children;
    for (let i = messages.length - 1; i >= 2; i--) {
        messages[i].remove();
    }
    scrollToBottom();
}

function showTypingIndicator() {
    document.getElementById('typingIndicator').classList.remove('hidden');
    scrollToBottom();
}

function hideTypingIndicator() {
    document.getElementById('typingIndicator').classList.add('hidden');
}

function resetChat() {
    location.reload();
}

function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            // Text copied successfully
        }).catch(() => {
            fallbackCopyTextToClipboard(text);
        });
    } else {
        fallbackCopyTextToClipboard(text);
    }
}

function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    textArea.style.top = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        // Text copied successfully
    } catch (err) {
        console.error('Failed to copy text: ', err);
    }
    
    document.body.removeChild(textArea);
}

function scrollToBottom() {
    const chatMessages = document.getElementById('chatMessages');
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// ========================================================================================
// INITIALIZATION
// ========================================================================================

document.addEventListener('DOMContentLoaded', function() {
    // Smooth entrance animation for category buttons
    const categoryTabs = document.querySelectorAll('.category-tab');
    categoryTabs.forEach((tab, index) => {
        tab.style.opacity = '0';
        tab.style.transform = 'translateY(20px)';
        setTimeout(() => {
            tab.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            tab.style.opacity = '1';
            tab.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Add touch feedback for mobile
    if (isMobile) {
        document.addEventListener('touchstart', function() {}, {passive: true});
    }
    
    // Optimize for mobile viewport
    if (window.innerWidth < 640) {
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';
    }
});

// Handle window resize for mobile optimization
window.addEventListener('resize', function() {
    const isMobileNow = window.innerWidth < 640;
    if (isMobileNow !== isMobile) {
        location.reload();
    }
});
</script>

</x-apps-layout>
