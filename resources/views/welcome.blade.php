<x-home-layout>
    <!-- Hero Section -->
    <x-serene.section background="bg-serene-bg" padding="pt-40 pb-32">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <h1 class="font-display text-6xl lg:text-7xl font-extrabold text-serene-text leading-[1.1] tracking-tight">
                    Expert Consultations, <br/>
                    <span class="text-serene-primary">Simplified.</span>
                </h1>
                <p class="text-xl text-serene-text/60 leading-relaxed max-w-lg">
                    Experience a more refined way to book your professional appointments. SereneBook combines high-end design with seamless scheduling.
                </p>
                <div class="flex items-center gap-6 pt-4">
                    <x-serene.button>Book Now</x-serene.button>
                    <a href="#" class="text-sm font-semibold text-serene-primary hover:underline underline-offset-4">Learn our process —</a>
                </div>
                
                <div class="pt-8 flex items-center gap-12 border-none">
                    <div>
                        <div class="text-2xl font-bold font-display">12k+</div>
                        <div class="text-sm opacity-50 font-medium">Successful Bookings</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold font-display">4.9/5</div>
                        <div class="text-sm opacity-50 font-medium">Customer Rating</div>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="aspect-[4/5] rounded-[40px] overflow-hidden ambient-shadow">
                    <img src="/images/home/hero-bg.png" alt="Modern Interior" class="w-full h-full object-cover grayscale-[20%] hover:scale-105 transition-transform duration-700">
                </div>
                <!-- Glass Card Overlay -->
                <div class="absolute -bottom-10 -left-10 glassmorphism p-8 rounded-[32px] ambient-shadow max-w-xs transition-transform duration-500 hover:-translate-y-2">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-serene-primary/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-serene-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold font-display">Fast Booking</div>
                            <div class="text-xs opacity-60">Under 60 seconds</div>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed opacity-80">
                        "The smoothest booking experience I've ever used. Truly matches their brand name."
                    </p>
                </div>
            </div>
        </div>
    </x-serene.section>

    <!-- Services Section -->
    <x-serene.section background="bg-serene-surface-low" padding="py-32" id="services">
        <div class="mb-20">
            <h2 class="font-display text-4xl font-bold mb-4">Our Professional Categories</h2>
            <p class="text-serene-text/60 max-w-2xl">Tailored specifically for high-end service providers and discerning clients who value their time.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-10">
            <!-- Wellness -->
            <x-serene.card class="group">
                <div class="aspect-video rounded-2xl overflow-hidden mb-8">
                    <img src="/images/home/wellness.png" alt="Wellness" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="font-display text-2xl font-bold mb-3">Wellness & Spa</h3>
                <p class="text-serene-text/60 text-sm leading-relaxed mb-8">Reconnect with your inner self through our carefully curated list of premium spa and wellness practitioners.</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-serene-primary/40">12 Specialists</span>
                    <a href="#" class="text-serene-primary font-bold text-sm">Explore</a>
                </div>
            </x-serene.card>

            <!-- Dental (Placeholder image) -->
            <x-serene.card class="group">
                <div class="aspect-video rounded-2xl bg-serene-surface-high flex items-center justify-center mb-8 overflow-hidden">
                   <div class="text-serene-primary/20 font-display font-bold text-lg">Dental Care</div>
                </div>
                <h3 class="font-display text-2xl font-bold mb-3">Dental & Medical</h3>
                <p class="text-serene-text/60 text-sm leading-relaxed mb-8">Precision care and expert medical consultations, scheduled with absolute ease and confidentiality.</p>
                 <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-serene-primary/40">8 Specialists</span>
                    <a href="#" class="text-serene-primary font-bold text-sm">Explore</a>
                </div>
            </x-serene.card>

            <!-- Legal (Placeholder image) -->
            <x-serene.card class="group">
                <div class="aspect-video rounded-2xl bg-serene-surface-high flex items-center justify-center mb-8 overflow-hidden">
                    <div class="text-serene-primary/20 font-display font-bold text-lg">Legal Consulting</div>
                </div>
                <h3 class="font-display text-2xl font-bold mb-3">Professional Services</h3>
                <p class="text-serene-text/60 text-sm leading-relaxed mb-8">Legal and business consultations from the city's top-rated professionals, available on your terms.</p>
                 <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-serene-primary/40">24 Specialists</span>
                    <a href="#" class="text-serene-primary font-bold text-sm">Explore</a>
                </div>
            </x-serene.card>
        </div>
    </x-serene.section>

    <!-- Process Section -->
    <x-serene.section background="bg-serene-bg" padding="py-32">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div class="relative">
                <div class="aspect-square bg-serene-primary rounded-[60px] p-16 flex flex-col justify-between">
                    <h2 class="font-display text-5xl font-bold text-white leading-tight">Modern <br/> Simplicity.</h2>
                    <div class="space-y-4">
                        <div class="p-6 bg-white/10 rounded-2xl backdrop-blur-md">
                            <div class="font-bold text-white mb-1">Book in Seconds</div>
                            <div class="text-white/60 text-sm">Our 3-step flow is designed for minimal friction.</div>
                        </div>
                    </div>
                </div>
                <!-- Float elements if needed -->
            </div>
            
            <div class="space-y-16">
                <div>
                   <span class="inline-block px-4 py-2 bg-serene-primary/10 text-serene-primary rounded-full text-xs font-bold uppercase mb-6">Our Process</span>
                   <h2 class="font-display text-4xl font-bold mb-6">How it Works</h2>
                   <p class="text-serene-text/60">We've removed the complexity from scheduling, so you can focus on what matters most.</p>
                </div>

                <div class="space-y-12">
                    <div class="flex gap-8">
                        <div class="text-3xl font-display font-extrabold text-serene-primary/20 shrink-0">01</div>
                        <div>
                             <h4 class="text-xl font-bold mb-2">Find your service</h4>
                             <p class="text-serene-text/60 text-sm">Browse our directory of top-tier practitioners and specialists.</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-8">
                        <div class="text-3xl font-display font-extrabold text-serene-primary/20 shrink-0">02</div>
                        <div>
                             <h4 class="text-xl font-bold mb-2">Choose your slot</h4>
                             <p class="text-serene-text/60 text-sm">View real-time availability and select a time that fits your schedule.</p>
                        </div>
                    </div>

                    <div class="flex gap-8">
                        <div class="text-3xl font-display font-extrabold text-serene-primary/20 shrink-0">03</div>
                        <div>
                             <h4 class="text-xl font-bold mb-2">Instant Confirmation</h4>
                             <p class="text-serene-text/60 text-sm">Receive immediate confirmation and digital calendar sync.</p>
                        </div>
                    </div>
                </div>
                
                <x-serene.button variant="secondary" class="border border-serene-primary/20 shadow-none">View Full Guide</x-serene.button>
            </div>
        </div>
    </x-serene.section>
</x-home-layout>
