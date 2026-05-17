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


        <!-- Botón Volver al inicio -->
        <Link 
            :href="route('dashboard')"
            class="w-full py-3 px-4 rounded-lg font-bold text-white bg-red-600 hover:bg-red-700 transition-all duration-200 text-center"
        >
            Volver al inicio
        </Link>
    </div>
</template>