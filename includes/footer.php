<!-- Footer -->
<footer class="bg-brand-dark text-gray-400 py-6 relative mt-auto border-t border-brand-primary/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs sm:text-sm font-medium tracking-wide">
        <p>Copyright &copy; 2026 Green Lanka. All Rights Reserved. Powered By SLT-DIGITAL</p>
    </div>

    <!-- Scroll to Top Button (Floating on bottom right) -->
    <div x-data="{ show: false }" 
         @scroll.window="show = (window.pageYOffset > 500)"
         class="fixed bottom-6 right-6 z-40">
        <button id="back-to-top"
                x-show="show" 
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-4"
                class="w-10 h-10 rounded-full bg-brand-primary text-white flex items-center justify-center hover:bg-brand-accent shadow-lg shadow-black/20 hover:scale-105 transition-all duration-200 focus:outline-none"
                style="display: none;"
                aria-label="Back to Top">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"></path>
            </svg>
        </button>
    </div>
</footer>

</body>
</html>
