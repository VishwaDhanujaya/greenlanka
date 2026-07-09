<?php 
$pageTitle = "Contact Us | Get Garden & Landscaping Solutions";
$metaDesc = "Contact Green Lanka today. Visit our offices in Pasyala or Kelaniya, send us an email, or chat with us on WhatsApp for root-balled trees and garden solutions.";
$subheroTitle = "Contact Us";
$subheroBreadcrumb = "Contact Us";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
include 'includes/subhero.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden bg-[#f5f2e9]/20">

    <!-- Section 1: Contact Info Cards -->
    <section class="py-24 bg-white relative overflow-hidden">
        <!-- Subtle background watermark -->
        <div class="absolute left-0 top-1/3 opacity-[0.02] pointer-events-none transform -translate-x-12 select-none">
            <svg class="w-[500px] h-[500px] text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- 4-Column Info Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Card 1: Business Address -->
                <div class="group bg-white border border-gray-100 rounded-2xl p-8 flex flex-col items-center text-center shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-500 ease-out relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary mb-6 transition-all duration-300 group-hover:bg-brand-gold group-hover:text-brand-dark shadow-inner">
                        <!-- Map Pin Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-brand-dark mb-3 tracking-widest uppercase">Business Address</h3>
                    <p class="text-sm text-gray-500 font-light leading-relaxed mb-6 flex-grow">
                        No. 236/01/A, Lakmal Place,<br>
                        Kalalpitiya, Pasyala,<br>
                        Sri Lanka
                    </p>
                    <a href="https://maps.google.com/?q=Pasyala+Sri+Lanka" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary transition-colors uppercase">
                        <span>View on Map</span>
                        <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

                <!-- Card 2: Email & Web -->
                <div class="group bg-white border border-gray-100 rounded-2xl p-8 flex flex-col items-center text-center shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-500 ease-out relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary mb-6 transition-all duration-300 group-hover:bg-brand-gold group-hover:text-brand-dark shadow-inner">
                        <!-- Envelope / Globe Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-brand-dark mb-3 tracking-widest uppercase">Email & Web</h3>
                    <div class="text-sm text-gray-500 font-light leading-relaxed mb-6 flex-grow space-y-1">
                        <a href="mailto:info@greenlankagroup.com" class="block hover:text-brand-accent transition-colors">info@greenlankagroup.com</a>
                        <a href="https://www.greenlankagroup.com" target="_blank" class="block hover:text-brand-accent transition-colors">www.greenlankagroup.com</a>
                    </div>
                    <a href="mailto:info@greenlankagroup.com" class="inline-flex items-center gap-1 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary transition-colors uppercase">
                        <span>Send Email</span>
                        <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

                <!-- Card 3: Hot Line & WhatsApp -->
                <div class="group bg-white border border-gray-100 rounded-2xl p-8 flex flex-col items-center text-center shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-500 ease-out relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary mb-6 transition-all duration-300 group-hover:bg-brand-gold group-hover:text-brand-dark shadow-inner">
                        <!-- Phone / WhatsApp Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-brand-dark mb-3 tracking-widest uppercase">Hot Line & WhatsApp</h3>
                    <div class="text-sm text-gray-500 font-light leading-relaxed mb-6 flex-grow space-y-1">
                        <a href="tel:+94768271622" class="block hover:text-brand-accent transition-colors">0768 27 16 22</a>
                        <a href="tel:+94788271822" class="block hover:text-brand-accent transition-colors">078 827 18 22</a>
                        <a href="tel:+94113458585" class="block hover:text-brand-accent transition-colors">011 345 85 85</a>
                    </div>
                    <a href="https://wa.me/94768271622" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary transition-colors uppercase">
                        <span>WhatsApp Us</span>
                        <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

                <!-- Card 4: Co-Operate Office -->
                <div class="group bg-white border border-gray-100 rounded-2xl p-8 flex flex-col items-center text-center shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-500 ease-out relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary mb-6 transition-all duration-300 group-hover:bg-brand-gold group-hover:text-brand-dark shadow-inner">
                        <!-- Building Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.33l-7.5-5-7.5 5V21m3.75-9.75h1.5m4.5 0h1.5m-9 3h1.5m4.5 0h1.5m-9 3h1.5m4.5 0h1.5m-9 3h1.5m4.5 0h1.5"></path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-brand-dark mb-3 tracking-widest uppercase">Co-Operate Office</h3>
                    <p class="text-sm text-gray-500 font-light leading-relaxed mb-6 flex-grow">
                        No. 310, Waragoda Road,<br>
                        Kelaniya,<br>
                        Sri Lanka
                    </p>
                    <a href="https://maps.google.com/?q=Kelaniya+Sri+Lanka" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary transition-colors uppercase">
                        <span>View on Map</span>
                        <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 2: Split Layout (Form & Company Details) -->
    <section class="py-20 bg-[#f9fbf9] border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
                
                <!-- Left: Premium Interactive Form -->
                <div class="lg:col-span-7" x-data="{ 
                    name: '', 
                    email: '', 
                    phone: '', 
                    subject: '<?php echo isset($_GET['subject']) ? htmlspecialchars($_GET['subject'], ENT_QUOTES, 'UTF-8') : ''; ?>', 
                    message: '', 
                    isSubmitting: false, 
                    isSuccess: false,
                    submitForm() {
                        if (this.name && this.email && this.message) {
                            this.isSubmitting = true;
                            fetch('submit-contact.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    name: this.name,
                                    email: this.email,
                                    phone: this.phone,
                                    subject: this.subject,
                                    message: this.message
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                this.isSubmitting = false;
                                if (data.success) {
                                    this.isSuccess = true;
                                } else {
                                    alert(data.message || 'Something went wrong. Please try again.');
                                }
                            })
                            .catch(error => {
                                this.isSubmitting = false;
                                alert('Network error. Please try again later.');
                            });
                        }
                    },
                    resetForm() {
                        this.name = '';
                        this.email = '';
                        this.phone = '';
                        this.subject = '';
                        this.message = '';
                        this.isSuccess = false;
                    }
                }">
                    
                    <!-- Background: Luxury Green Card -->
                    <div class="bg-gradient-to-br from-brand-primary to-brand-dark text-white p-8 md:p-12 rounded-3xl shadow-2xl relative overflow-hidden transition-all duration-300">
                        <!-- Floating graphic ambient glow circle -->
                        <div class="absolute -right-24 -top-24 w-72 h-72 bg-brand-accent/20 rounded-full filter blur-3xl pointer-events-none"></div>
                        <div class="absolute -left-24 -bottom-24 w-72 h-72 bg-brand-gold/10 rounded-full filter blur-3xl pointer-events-none"></div>

                        <!-- Success View -->
                        <div x-show="isSuccess" 
                             x-transition:enter="transition ease-out duration-500 transform"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="flex flex-col items-center justify-center text-center py-12 relative z-10"
                             style="display: none;">
                            <div class="w-20 h-20 bg-brand-gold/20 text-brand-gold rounded-full flex items-center justify-center mb-6 shadow-inner border border-brand-gold/30">
                                <svg class="w-10 h-10 animate-bounce" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl md:text-3xl font-display font-bold uppercase tracking-wider text-brand-gold mb-2">Message Sent!</h3>
                            <p class="text-brand-subtle text-sm font-light max-w-md leading-relaxed mb-8">
                                Thank you, <span class="font-semibold text-white" x-text="name"></span>, for getting in touch. We have received your inquiry and our team will get back to you shortly.
                            </p>
                            <button @click="resetForm()" class="inline-flex items-center gap-2 px-8 py-3.5 border border-brand-gold bg-brand-gold hover:bg-white hover:text-brand-dark hover:border-white text-brand-dark font-bold text-xs tracking-widest uppercase rounded-full shadow-lg transition-all duration-300">
                                <span>Send Another Message</span>
                            </button>
                        </div>

                        <!-- Form View -->
                        <div x-show="!isSuccess" class="relative z-10">
                            <span class="text-xs font-bold tracking-[0.25em] text-brand-gold uppercase block mb-2">CONTACT US</span>
                            <h2 class="text-3xl md:text-4xl font-bold font-display uppercase tracking-wider text-white mb-3">WRITE US A MESSAGE</h2>
                            
                            <!-- Elegant Gold Sprout Separator -->
                            <div class="flex items-center gap-3 mb-8">
                                <div class="h-[1px] bg-brand-gold/30 w-12"></div>
                                <svg class="w-4 h-4 text-brand-gold" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
                                </svg>
                                <div class="h-[1px] bg-brand-gold/30 w-12"></div>
                            </div>

                            <form @submit.prevent="submitForm()" class="space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    
                                    <!-- Full Name -->
                                    <div class="relative">
                                        <input type="text" 
                                               id="fullname" 
                                               required
                                               x-model="name"
                                               placeholder="Full Name" 
                                               class="w-full bg-white/5 border border-white/20 rounded-xl px-5 py-4 text-white placeholder-white/40 text-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300">
                                    </div>
                                    
                                    <!-- Email Address -->
                                    <div class="relative">
                                        <input type="email" 
                                               id="email" 
                                               required
                                               x-model="email"
                                               placeholder="Email Address" 
                                               class="w-full bg-white/5 border border-white/20 rounded-xl px-5 py-4 text-white placeholder-white/40 text-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300">
                                    </div>

                                    <!-- Phone Number -->
                                    <div class="relative">
                                        <input type="tel" 
                                               id="phone"
                                               x-model="phone"
                                               placeholder="Phone Number" 
                                               class="w-full bg-white/5 border border-white/20 rounded-xl px-5 py-4 text-white placeholder-white/40 text-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300">
                                    </div>

                                    <!-- Subject -->
                                    <div class="relative">
                                        <input type="text" 
                                               id="subject"
                                               x-model="subject"
                                               placeholder="Subject" 
                                               class="w-full bg-white/5 border border-white/20 rounded-xl px-5 py-4 text-white placeholder-white/40 text-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300">
                                    </div>
                                    
                                </div>

                                <!-- Message -->
                                <div class="relative">
                                    <textarea id="message" 
                                              required
                                              x-model="message"
                                              placeholder="Write Message..." 
                                              class="w-full bg-white/5 border border-white/20 rounded-xl px-5 py-4 text-white placeholder-white/40 text-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300 h-40 resize-none"></textarea>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" 
                                        :disabled="isSubmitting"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 border border-brand-gold bg-brand-gold hover:bg-white hover:text-brand-dark hover:border-white text-brand-dark font-bold text-xs tracking-widest uppercase rounded-full shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <!-- Spinner -->
                                    <svg x-show="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-brand-dark" fill="none" viewBox="0 0 24 24" style="display: none;">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span x-text="isSubmitting ? 'Sending...' : 'Send Message'"></span>
                                    <svg x-show="!isSubmitting" class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Corporate Group details & CTAs -->
                <div class="lg:col-span-5 space-y-12">
                    
                    <!-- Group of Companies Card -->
                    <div class="space-y-6">
                        <div class="text-left space-y-1">
                            <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">OUR NETWORK</span>
                            <h2 class="text-2.5xl font-bold font-display uppercase tracking-wider text-brand-dark">GREENLANKA GROUP OF COMPANIES</h2>
                            
                            <div class="flex items-center gap-3 pt-2">
                                <div class="h-[1px] bg-brand-accent/20 w-8"></div>
                                <svg class="w-4 h-4 text-brand-accent" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
                                </svg>
                                <div class="h-[1px] bg-brand-accent/20 w-8"></div>
                            </div>
                        </div>

                        <!-- Division Logos Section -->
                        <div class="flex flex-row items-center gap-4 sm:gap-6 pt-4 justify-start flex-nowrap">
                            <!-- Green Lanka Plants Logo -->
                            <img src="assets/images/common/greenlanka_plants.png" alt="Green Lanka Plants Logo" class="h-10 sm:h-14 w-auto object-contain rounded-lg transition-transform duration-300 hover:scale-105">
                            
                            <!-- Vertical Divider -->
                            <div class="h-10 sm:h-14 w-[1px] bg-brand-primary/20 flex-shrink-0"></div>
                            
                            <!-- Greenlanka Agri & Horticulture Logo -->
                            <img src="assets/images/common/greenlanka_agri.png" alt="Greenlanka Agri & Horticulture Logo" class="h-14 sm:h-20 w-auto object-contain rounded-lg transition-transform duration-300 hover:scale-105">
                        </div>
                    </div>

                    <!-- Get In Touch / Have a Question CTA Panel -->
                    <div class="bg-gradient-to-br from-brand-light to-brand-subtle border border-brand-primary/10 p-8 rounded-3xl relative overflow-hidden shadow-inner text-left">
                        <div class="absolute right-0 bottom-0 text-brand-primary/5 select-none translate-y-6 translate-x-6">
                            <!-- Leaf Watermark -->
                            <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
                            </svg>
                        </div>
                        
                        <div class="relative z-10 space-y-4">
                            <div>
                                <span class="text-[10px] font-bold tracking-[0.2em] text-brand-accent uppercase block">Get In Touch Us</span>
                                <h3 class="text-2xl font-bold font-display text-brand-dark mt-1 uppercase tracking-wider">Have a Question?</h3>
                            </div>
                            <p class="text-xs text-gray-500 font-light leading-relaxed max-w-sm">
                                GREENLANKA AGRI & HORTICULTURE (PVT) LTD is the premier partner for large-scale root balled tree suppliers and landscaping in Sri Lanka. Contact us today or learn more about our journey.
                            </p>
                            <div>
                                <a href="about" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-gold hover:bg-brand-primary hover:text-white text-brand-dark font-bold text-xs tracking-widest uppercase rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                    <span>Learn More</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
