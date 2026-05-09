<script setup>
import { ref } from 'vue';

const emit = defineEmits(['next', 'prev']);

// Variable para controlar si el modal se muestra o no
const showModal = ref(false);
</script>

<template>
    <!-- CONTENIDO PRINCIPAL (PASO 4) -->
    <div class="animate-fade-in">
        <!-- Botón de retroceso -->
        
        
        <h1 class="text-3xl font-bold text-white mb-4">Verificación de documentos</h1>
        
        <p class="text-gray-400 text-sm mb-8">
            Se te redirigirá a un tercero de confianza verificado por Guayaba para completar tu verificación biométrica y de identidad.
        </p>

        <div class="bg-[#1e2329] rounded-xl p-5 mb-8">
            <p class="text-gray-300 text-sm mb-4">Deberás completar los siguientes pasos:</p>
            <ul class="space-y-4">
                <li class="flex items-start text-gray-300 text-sm">
                    <span class="mr-3 mt-1 text-gray-500 text-[10px]">♦</span>
                    <span>Usa una Cédula de Identidad venezolana válida para completar la verificación.</span>
                </li>
                <li class="flex items-start text-red-500 text-sm">
                    <span class="mr-3 mt-1 text-red-500 text-[10px]">♦</span>
                    <span>No se aceptan pasaportes ni licencias de conducir.</span>
                </li>
                <li class="flex items-start text-gray-300 text-sm">
                    <span class="mr-3 mt-1 text-gray-500 text-[10px]">♦</span>
                    <span>Completa la verificación biométrica por tu cuenta. No está permitido recibir ayuda de otra persona.</span>
                </li>
            </ul>
        </div>

        <!-- Botón Continuar (Abre el Modal en lugar de avanzar de paso) -->
        <button 
            @click="showModal = true"
            class="w-full py-3 px-4 rounded-lg font-bold text-white bg-red-600 hover:bg-red-700 transition-all duration-200"
        >
            Continuar
        </button>
    </div>

    <!-- MODAL DE CONSENTIMIENTO BIOMÉTRICO -->
    <div 
        v-if="showModal" 
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 px-4 animate-fade-in"
    >
        <!-- Fondo oscuro clickeable para cerrar -->
        <div class="absolute inset-0" @click="showModal = false"></div>

        <!-- Tarjeta del Modal -->
        <div class="relative bg-[#181a20] border border-gray-700 rounded-2xl p-7 max-w-sm w-full shadow-2xl z-10">
            
            <!-- Botón de cerrar superior -->
            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-500 hover:text-white transition-colors">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <!-- Icono de escaneo facial en SVG -->
            <div class="flex justify-center mb-6 mt-2">
                <svg class="w-20 h-20 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Esquinas del escáner -->
                    <path d="M4 8V6a2 2 0 0 1 2-2h2" />
                    <path d="M4 16v2a2 2 0 0 0 2 2h2" />
                    <path d="M20 8V6a2 2 0 0 0-2-2h-2" />
                    <path d="M20 16v2a2 2 0 0 1-2 2h-2" />
                    <!-- Silueta de la cara -->
                    <circle cx="12" cy="10" r="3" />
                    <path d="M7 19c0-2.5 3.5-4 5-4s5 1.5 5 4" />
                </svg>
            </div>

            <!-- Textos del modal -->
            <h2 class="text-xl font-bold text-white text-center mb-4 leading-tight">
                Consentimiento para el tratamiento de datos biométricos
            </h2>
            <p class="text-gray-400 text-[13px] text-center mb-8 leading-relaxed">
                Doy mi consentimiento para que Guayaba utilice mi documento de identidad y una grabación de vídeo de mi rostro con fines de identificación, y acepto que dicha información se conserve para cumplir con las obligaciones legales.
            </p>

            <!-- Botón Aceptar y Continuar (Este sí avanza al Paso 5) -->
            <button 
                @click="$emit('next')"
                class="w-full py-3 px-4 rounded-lg font-bold text-white bg-red-600 hover:bg-red-700 transition-all duration-200"
            >
                Aceptar y continuar
            </button>
        </div>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.2s ease-out forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.98); }
    to { opacity: 1; transform: scale(1); }
}
</style>