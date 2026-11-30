<script setup>
import { router } from '@inertiajs/vue3';
import ActionButton from '@/Components/ActionButton.vue';

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    },
    featureName: {
        type: String,
        default: 'esta función'
    },
    routeName: {
        type: String,
        default: 'client.pricing' // Ruta por defecto hacia los planes
    }
});

const emit = defineEmits(['close']);

const goToPlans = () => {
    emit('close');
    router.get(route(props.routeName));
};
</script>

<template>
    <Teleport to="body">
        <div v-if="isOpen" class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
            <!-- Fondo oscuro con desenfoque -->
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="emit('close')"></div>
            
            <!-- Tarjeta del Modal -->
            <div class="relative bg-white border-4 border-[#E85D75] p-8 max-w-md w-full shadow-2xl animate-in fade-in zoom-in duration-300">
                
                <!-- Botón de cerrar (X) -->
                <button 
                    @click="emit('close')" 
                    class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 transition-colors"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="text-center">
                    <!-- Icono de Candado / Corona -->
                    <div class="w-20 h-20 bg-rose-50 text-[#E85D75] mx-auto flex items-center justify-center mb-6 rounded-full border-2 border-[#E85D75]">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    
                    <h2 class="text-3xl font-black text-slate-900 tracking-tighter uppercase mb-3">
                        Función Exclusiva
                    </h2>
                    <p class="text-slate-600 font-medium mb-8 text-sm">
                        Para usar <strong class="text-slate-800">"{{ featureName }}"</strong> necesitas el <strong class="text-[#E85D75]">Plan Pro</strong>. 
                        Desbloquea todo el potencial de Guayaba y destaca en la plataforma.
                    </p>

                    <!-- Botones usando tu ActionButton -->
                    <div class="flex flex-col gap-3">
                        <ActionButton 
                            label="Únete" 
                            color="rose" 
                            size="lg"
                            variant="fill"
                            @click="goToPlans"
                        />
                        <ActionButton 
                            label="Después" 
                            color="violet" 
                            size="lg"
                            variant="outline"
                            class="!border-slate-300 !text-slate-500 hover:!border-violet-500 hover:!text-violet-600 hover:!bg-violet-50"
                            @click="emit('close')"
                        />
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>