<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const isLoading = ref(false);

const subscribeToPro = async () => {
    isLoading.value = true;
    try {
        const response = await axios.post(route('subscription.create'));
        
        if (response.data.success && response.data.checkout_url) {
            window.location.href = response.data.checkout_url;
        }
    } catch (error) {
        console.error('Error al conectar con PayPal:', error);
        alert('Hubo un error al intentar conectar con PayPal. Intenta de nuevo.');
    } finally {
        isLoading.value = false;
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
            <div class="bg-white rounded-2xl border border-slate-200 p-8 flex flex-col transition-all hover:shadow-md">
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
                
                <button disabled class="w-full py-3 rounded-lg font-bold bg-slate-100 text-slate-400 cursor-not-allowed">
                    Tu Plan Actual
                </button>
            </div>

            <!-- PLAN PRO (Premium) -->
            <div class="bg-white rounded-2xl border-2 border-emerald-500 p-8 flex flex-col relative shadow-[0_10px_30px_-5px_rgba(16,185,129,0.15)] transform md:-translate-y-4">
                <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-emerald-500 text-white px-4 py-1 rounded-full text-xs font-black tracking-widest uppercase">
                    Recomendado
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
                    @click="subscribeToPro" 
                    :disabled="isLoading"
                    class="w-full py-3 rounded-lg font-bold bg-emerald-500 hover:bg-emerald-600 text-white transition-colors flex justify-center items-center gap-2"
                >
                    <span v-if="isLoading">Conectando con PayPal...</span>
                    <span v-else>Mejorar a Pro</span>
                </button>
            </div>

        </div>
    </div>
</template>