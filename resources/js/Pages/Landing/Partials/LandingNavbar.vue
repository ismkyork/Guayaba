<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import logoGuayaba from '@/Assets/guayabalogo.png';
import { Link } from '@inertiajs/vue3';

const scrollProgress = ref(0);

const onScrollProgress = () => {
    const h = document.documentElement.scrollHeight - window.innerHeight;
    scrollProgress.value = h > 0 ? (window.scrollY / h) * 100 : 0;
};

onMounted(() => {
    window.addEventListener('scroll', onScrollProgress);
});

onUnmounted(() => {
    window.removeEventListener('scroll', onScrollProgress);
});
</script>

<template>
    <div class="fixed top-0 left-0 w-full h-[3px] z-50 bg-slate-200/80">
        <div class="h-full bg-gradient-to-r from-[#2D6A4F] via-[#E85D75] to-amber-400" :style="{ width: scrollProgress + '%' }" />
    </div>

    <div class="fixed top-5 right-5 z-50 flex items-center gap-3">
        <Link :href="route('login')" class="text-sm text-slate-600 hover:text-[#E85D75] transition-colors hidden sm:inline font-medium">
            Iniciar sesión
        </Link>
        <Link :href="route('register')" class="text-sm font-semibold bg-[#E85D75] hover:bg-[#D94F6A] text-white px-4 py-2 transition-colors shadow-md shadow-[#E85D75]/30">
            Crear cuenta
        </Link>
    </div>

    <nav class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 w-[92%] max-w-3xl bg-white/85 backdrop-blur-xl border border-slate-200/80 px-4 py-2.5 shadow-xl shadow-slate-300/40">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 shrink-0">
                <div class="w-8 h-8 flex items-center justify-center shrink-0">
                    <img :src="logoGuayaba" alt="Guayaba Logo" class="w-full h-full object-contain" />
                </div>
                <span class="font-semibold text-slate-800 text-sm hidden sm:inline">Guayaba</span>
            </div>
            <div class="flex items-center gap-1 sm:gap-4 text-xs sm:text-sm overflow-x-auto">
                <a href="#inicio" class="text-slate-500 hover:text-[#E85D75] whitespace-nowrap px-2 py-1 transition-colors font-medium">Inicio</a>
                <a href="#publico" class="text-slate-500 hover:text-[#E85D75] whitespace-nowrap px-2 py-1 transition-colors font-medium">Público</a>
                <a href="#plataforma-tab" class="text-slate-500 hover:text-[#E85D75] whitespace-nowrap px-2 py-1 transition-colors font-medium">Producto</a>
                <a href="#seguridad" class="text-slate-500 hover:text-[#E85D75] whitespace-nowrap px-2 py-1 transition-colors font-medium">Confianza</a>
            </div>
        </div>
    </nav>
</template>