<script setup>
import { onMounted, onUnmounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// 1. Recibimos los props de autenticación de Laravel
defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

// 2. Importamos el CSS (tres niveles arriba: Landing -> Pages -> js -> css)
import '../../../css/landing.css';

// 3. Rutas a los Partials (como Landing.vue y Partials están en la misma carpeta, usamos ./)
import LandingNavbar from './Partials/LandingNavbar.vue';
import LandingHero from './Partials/LandingHero.vue';
import LandingFeatures from './Partials/LandingFeatures.vue';
import LandingTrust from './Partials/LandingTrust.vue';
import LandingPricing from './Partials/LandingPricing.vue';

gsap.registerPlugin(ScrollTrigger);

onMounted(() => {
    gsap.utils.toArray('.reveal-section').forEach((el) => {
        gsap.fromTo(
            el,
            { y: 24, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.8,
                ease: 'power2.out',
                scrollTrigger: { trigger: el, start: 'top 88%', toggleActions: 'play none none reverse' },
            },
        );
    });
});

onUnmounted(() => {
    ScrollTrigger.getAll().forEach((t) => t.kill());
});
</script>

<template>
    <div class="min-h-screen bg-[#FAF8F6] text-slate-800 font-sans antialiased overflow-x-hidden selection:bg-[#E85D75]/25 selection:text-slate-900">
        <Head title="Guayaba | Conecta con Squads" />

        <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute -top-32 left-1/4 w-[520px] h-[520px] bg-[#E85D75]/40 blur-[90px]" />
            <div class="absolute top-1/3 -right-20 w-[480px] h-[480px] bg-[#2D6A4F]/35 blur-[90px]" />
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-rose-300/40 blur-[80px]" />
        </div>

        <!-- 4. Le pasamos los props al Navbar -->
        <LandingNavbar :canLogin="canLogin" :canRegister="canRegister" />
        
        <LandingHero />
        <LandingFeatures />
        <LandingTrust />
        <LandingPricing />
    </div>
</template>