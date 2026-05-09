<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';

// Lógica del contador descendente
const countdown = ref(30);
let timer;

onMounted(() => {
    timer = setInterval(() => {
        if (countdown.value > 0) {
            countdown.value--;
        }
    }, 1000);
});

onUnmounted(() => {
    clearInterval(timer); // Limpiamos la memoria al salir de la vista
});
</script>

<template>
    <div class="animate-fade-in flex flex-col items-center text-center mt-4">
        
        <!-- Icono de Reloj de Arena -->
        <div class="mb-6">
            <svg class="w-16 h-16 text-[#eab308] mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 22h14" />
                <path d="M5 2h14" />
                <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22" />
                <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2" />
                <path d="M12 12v5" stroke="currentColor" stroke-width="2" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-white mb-6">Esperando verificación</h1>
        
        <p class="text-gray-400 text-sm mb-4 max-w-md leading-relaxed">
            La verificación está en curso. Por favor abre la App en tu móvil, espera unos segundos, luego utiliza la App para completar la verificación.
        </p>
        
        <p class="text-white font-bold mb-10">
            {{ countdown }} segundos
        </p>

        <!-- Caja del Código QR -->
        <div class="w-full bg-[#181a20] border border-gray-700 rounded-xl p-5 flex items-center justify-start gap-5 mb-8">
            <!-- QR Simulado en SVG -->
            <div class="bg-white p-2 rounded-lg shrink-0">
                <svg class="w-16 h-16" viewBox="0 0 24 24" fill="black">
                    <path d="M3 3h6v6H3V3zm2 2v2h2V5H5zm8-2h6v6h-6V3zm2 2v2h2V5h-2zM3 15h6v6H3v-6zm2 2v2h2v-2H5zm13-2h-2v2h2v-2zm-2 2h-2v2h2v-2zm2 2h-2v2h2v-2zm-4-4h-2v2h2v-2zm-2 4h-2v2h2v-2zm-2-2h-2v2h2v-2zm0-4h-2v2h2v-2zm-2 2h-2v2h2v-2zM15 3h-2v2h2V3zm0 4h-2v2h2V7zm-2 2h-2v2h2V9zm0 4h-2v2h2v-2z"/>
                </svg>
            </div>
            <div class="text-left">
                <h3 class="text-white font-bold text-sm mb-1">Escanea el código QR y abre la App.</h3>
                <p class="text-gray-500 text-xs">Admitimos sistemas operativos iOS y Android</p>
            </div>
        </div>

        <!-- Botón Volver al inicio -->
        <Link 
            :href="route('dashboard')"
            class="w-full py-3 px-4 rounded-lg font-bold text-white bg-red-600 hover:bg-red-700 transition-all duration-200 text-center"
        >
            Volver al inicio
        </Link>
    </div>
</template>