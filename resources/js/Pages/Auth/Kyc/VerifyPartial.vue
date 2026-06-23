<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';
import DiditSdk from '@didit-protocol/sdk-web';
import axios from 'axios';

const emit = defineEmits(['cancel']); // Permite avisarle al perfil que cierre el iframe

const errorMsg = ref('');
const isLoading = ref(true);
let diditInstance = null;

onMounted(async () => {
    try {
        const response = await axios.post(route('didit.session'));
        const diditUrl = response.data.url;

        if (diditUrl) {
            diditInstance = DiditSdk.shared;
            
            diditInstance.onComplete = (result) => {
                console.log('Verification result:', result);
                // Le pedimos a Inertia que recargue los datos del usuario en segundo plano
                router.reload({ only: ['auth'] });
                // Cerramos el componente
                emit('cancel');
            };

            diditInstance.startVerification({
                url: diditUrl,
                configuration: {
                    embedContainerId: 'didit-container'
                }
            });
        } else {
            errorMsg.value = "No se pudo obtener la sesión de Didit.";
        }
    } catch (error) {
        console.error("Error iniciando Didit:", error);
        errorMsg.value = "Error conectando con los servicios de verificación.";
    } finally {
        isLoading.value = false;
    }
});

onUnmounted(() => {
    if (diditInstance) {
        diditInstance.destroy();
    }
});
</script>

<template>
    <div class="bg-slate-50 p-6 border-2 border-slate-200 animate-fade-in">
        
        <div class="flex justify-between items-start mb-6">
            <div>
                <h4 class="text-sm font-bold text-slate-900 uppercase tracking-widest">Verificación en Proceso</h4>
                <p class="text-xs text-slate-500 font-medium mt-1">Sigue las instrucciones en el recuadro seguro de Didit.</p>
            </div>
            <button type="button" @click="$emit('cancel')" class="text-xs font-bold text-slate-500 uppercase tracking-widest hover:text-[#E85D75] transition-colors border-2 border-transparent">
                Cancelar
            </button>
        </div>

        <div v-if="isLoading" class="text-slate-500 text-center py-12 text-xs font-bold uppercase tracking-widest">
            Cargando plataforma segura...
        </div>

        <div v-else-if="errorMsg" class="bg-red-50 border-2 border-red-200 text-red-600 px-4 py-3 text-xs font-bold uppercase tracking-widest mb-4">
            {{ errorMsg }}
        </div>

        <div id="didit-container" class="bg-white border-2 border-slate-200 min-h-[400px] w-full rounded-sm overflow-hidden">
            </div>
        
    </div>
</template>

<style scoped>
.animate-fade-in { animation: fadeIn 0.3s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>