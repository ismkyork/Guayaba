<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    currentPlan: { type: String, default: 'esencial' },
    isPro: { type: Boolean, default: false },
    canRestoreFree: { type: Boolean, default: false },
    proEndsAt: { type: String, default: null },
    capabilities: { type: Array, default: () => [] }
});

const isLoading = ref(false);


const subscribeToPro = async () => {
    if (props.isPro) return;
    isLoading.value = true;
    try {
        const response = await axios.post(route('subscription.create'));
        
        if (response.data.success && response.data.checkout_url) {
            window.location.href = response.data.checkout_url;
        }
    } catch (error) {
        console.error('Error al procesar suscripción:', error);
        const backendMessage = error.response?.data?.error || 'Hubo un error al intentar conectar con PayPal. Intenta de nuevo.';
        alert(backendMessage);
    } finally {
        isLoading.value = false;
    }
};

const downgradeToBasic = () => {
    if (!props.isPro) return;

    if (confirm('¿Estás seguro de que deseas cancelar tu suscripción Pro y regresar al Plan Básico?')) {
        router.post(route('membership.downgrade'), {}, {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <Head title="Planes y Suscripciones | Cliente" />

    <SectionTitle 
        title="MEJORA TU EXPERIENCIA" 
        subtitle="Elige el plan que mejor se adapte a las necesidades de tu proyecto"
    />

    <div class="max-w-5xl mx-auto py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- PLAN BÁSICO (Gratis) -->
            <div 
                class="bg-white rounded-2xl p-8 flex flex-col transition-all hover:shadow-md"
                :class="!isPro ? 'border-2 border-slate-400' : 'border border-slate-200'">
                <h3 class="text-2xl font-black text-slate-800 mb-2">Plan Básico</h3>
                <p class="text-slate-500 mb-6 flex-grow">Ideal para explorar la plataforma y proyectos sencillos.</p>
                <div class="text-4xl font-black text-slate-900 mb-6">$0 <span class="text-lg text-slate-400 font-normal">/mes</span></div>
                
                <ul class="space-y-4 mb-8 text-slate-600">
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-500 font-bold">✓</span> Generación de proyectos con IA básica
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-500 font-bold">✓</span> Acceso al Marketplace estándar
                    </li>
                    <li class="flex items-center gap-3 text-slate-400">
                        <span>✕</span> Sin Smart Contracts generados por IA
                    </li>
                    <li class="flex items-center gap-3 text-slate-400">
                        <span>✕</span> Sin soporte prioritario
                    </li>
                </ul>
                
                <button 
                    v-if="!isPro" 
                    disabled 
                    class="w-full py-3 rounded-lg font-bold bg-slate-100 text-slate-400 cursor-not-allowed"
                >
                    Tu Plan Actual
                </button>
                <button 
                    v-else 
                    @click="downgradeToBasic"
                    class="w-full py-3 rounded-lg font-bold bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 hover:border-rose-200 transition-colors cursor-pointer"
                >
                    Cambiar a Plan Básico
                </button>
            </div>

            <!-- PLAN PRO (Premium) -->
            <div class="bg-white rounded-2xl border-2 border-emerald-500 p-8 flex flex-col relative shadow-[0_10px_30px_-5px_rgba(16,185,129,0.15)] transform md:-translate-y-4">
                <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-emerald-500 text-white px-4 py-1 rounded-full text-xs font-black tracking-widest uppercase">
                    {{ isPro ? 'Plan Activo' : 'Recomendado' }}
                </div>
                
                <h3 class="text-2xl font-black text-slate-800 mb-2">Plan Pro</h3>
                <p class="text-slate-500 mb-6 flex-grow">Desata todo el poder de Guayaba para proyectos serios.</p>
                <div class="text-4xl font-black text-slate-900 mb-6">$19.99 <span class="text-lg text-slate-400 font-normal">/mes</span></div>
                
                <ul class="space-y-4 mb-8 text-slate-700">
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-500 font-black">✓</span> Generación de proyectos con IA Avanzada
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-500 font-black">✓</span> Generación de Smart Contracts (NDA y Propiedad Intelectual)
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-500 font-black">✓</span> Destacar proyectos en el Marketplace
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-500 font-black">✓</span> Soporte prioritario 24/7
                    </li>
                </ul>
                
                <button 
                    v-if="isPro"
                    disabled
                    class="w-full py-3 rounded-lg font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-not-allowed flex justify-center items-center gap-2"
                >
                    <span>✓ Tu Plan Actual</span>
                </button>
                <button 
                    v-else
                    @click="subscribeToPro" 
                    :disabled="isLoading"
                    class="w-full py-3 rounded-lg font-bold bg-emerald-500 hover:bg-emerald-600 text-white transition-colors flex justify-center items-center gap-2 cursor-pointer"
                >
                    <span v-if="isLoading">{{ canRestoreFree ? 'Reactivando Plan...' : 'Conectando con PayPal...' }}</span>
                    <span v-else>{{ canRestoreFree ? `Reactivar Pro Gratis (Vigente hasta ${proEndsAt})` : 'Mejorar a Pro' }}</span>
                </button>
            </div>

        </div>
    </div>
</template>