<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3'; // <--- 1. INYECTAMOS ROUTER
import ActionButton from '../ActionButton.vue';

const props = defineProps({
    project: { type: Object, required: true }
});

const showModal = ref(false);
const isApplying = ref(false); // Para el spinner del botón

const isLongDescription = computed(() => props.project.description?.length > 100);
const openModal = () => { if (isLongDescription.value) showModal.value = true; };
const closeModal = () => { showModal.value = false; };

// =========================================================
// DISPARO AL BACKEND: Apunta a ProjectMatchController@apply
// =========================================================
const handleApply = () => {
    isApplying.value = true;

    // Asumimos que tu apodo Ziggy en web.php es 'projects.apply'
    router.post(route('projects.apply', props.project.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            isApplying.value = false;
            closeModal(); // Cierra el modal si estaba abierto
        },
        onError: () => { isApplying.value = false; }
    });
};
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-500 flex flex-col overflow-hidden">
        <!-- Cabecera: Título del proyecto -->
        <div class="bg-gradient-to-r from-blue-50/50 to-slate-50/50 p-4 border-b-2 border-slate-300">
            <h2 class="text-xl font-black text-slate-900 tracking-tight truncate">
                {{ project.title }}
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">
                Publicado por: {{ project.company || 'Cliente independiente' }}
            </p>
        </div>

        <!-- Contenido: detalles del proyecto -->
        <div class="p-4 flex-1 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Industria</span>
                <span class="text-[#2D6A4F] font-black uppercase tracking-wider">{{ project.industry || 'Tecnología' }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Presupuesto</span>
                <span class="text-slate-900 font-bold">{{ project.budget || project.budget_range || 'A convenir' }}</span>
            </div>
            
            <!-- Objetivo -->
            <div class="flex justify-between items-start">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Objetivo</span>
                <span class="text-slate-600 text-sm text-right truncate max-w-[60%]">{{ project.general_objective || 'No especificado' }}</span>
            </div>
            
            <!-- Descripción detallada -->
            <div class="border-t-2 border-slate-200 pt-3">
                <p class="text-slate-500 text-xs font-black uppercase tracking-wider mb-1">Requisitos detallados</p>
                <div class="relative">
                    <p 
                        class="text-slate-600 text-sm leading-relaxed max-h-20 overflow-hidden"
                    >
                        {{ getDescription() }}
                    </p>
                    
                    <!-- Gradiente de fondo cuando está colapsado -->
                    <div 
                        v-if="isLongDescription"
                        class="absolute bottom-0 left-0 right-0 h-8 bg-gradient-to-t from-white to-transparent pointer-events-none"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Flecha hacia arriba + Botón de postulación -->
        <div class="p-4 border-t-2 border-slate-300 bg-slate-50/50">
            <!-- Flecha hacia arriba (solo si la descripción es larga) -->
            <div v-if="isLongDescription" class="flex justify-center mb-3">
                <button 
                    @click="openModal"
                    class="text-[#2D6A4F] hover:text-[#1A4A3A] transition-all duration-300 transform hover:scale-110"
                    title="Ver descripción completa"
                    type="button"
                >
                    <svg 
                        class="w-7 h-7" 
                        fill="none" 
                        stroke="currentColor" 
                        viewBox="0 0 24 24"
                    >
                        <path 
                            stroke-linecap="round" 
                            stroke-linejoin="round" 
                            stroke-width="2.5" 
                            d="M5 15l7-7 7 7"
                        />
                    </svg>
                </button>
            </div>

            <!-- Botón de postulación -->
            <ActionButton 
                label="Postularse →"
                color="violet"
                size="md"
                :action="handleApply"
                class="w-full"
            />
        </div>
    </div>

    <!-- Modal para ver la descripción completa -->
    <Teleport to="body">
        <div 
            v-if="showModal" 
            class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[9999] p-4"
            @click.self="closeModal"
        >
            <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] shadow-2xl border-2 border-slate-300 overflow-hidden animate-scale-up">
                <!-- Header del modal -->
                <div class="bg-gradient-to-r from-blue-50/50 to-slate-50/50 p-6 border-b-2 border-slate-300 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Requisitos detallados</h3>
                        <p class="text-sm text-slate-500 font-bold">Proyecto: {{ project.title }}</p>
                    </div>
                    <button 
                        @click="closeModal"
                        class="text-slate-400 hover:text-slate-600 transition-colors duration-200 p-1 rounded-lg hover:bg-slate-100"
                        type="button"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Contenido del modal -->
                <div class="p-6 overflow-y-auto max-h-[60vh]">
                    <p class="text-slate-700 text-base leading-relaxed whitespace-pre-wrap">
                        {{ getDescription() }}
                    </p>
                </div>
                
                <!-- Footer del modal -->
                <div class="p-4 border-t-2 border-slate-300 bg-slate-50/50 flex justify-end">
                    <ActionButton 
                        label="Cerrar"
                        color="green"
                        size="sm"
                        :action="closeModal"
                    />
                </div>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
@keyframes scaleUp {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.animate-scale-up {
    animation: scaleUp 0.2s ease-out;
}
</style>