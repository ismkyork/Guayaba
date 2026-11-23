<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

// Recibimos los datos del Hito (Milestone) y del Proyecto desde el controlador
const props = defineProps({
    milestone: {
        type: Object,
        required: true
    },
    project: {
        type: Object,
        required: true
    }
});

const isProcessing = ref(false);
const paymentError = ref('');

const processPayment = async () => {
    isProcessing.value = true;
    paymentError.value = '';
    try {
        // Hacemos POST a la ruta que ya tienes en web.php conectada al EscrowController
        const response = await axios.post(route('paypal.pay', props.milestone.id));
        
        if (response.data.success && response.data.checkout_url) {
            // Redirigimos a la pasarela de PayPal
            window.location.href = response.data.checkout_url;
        }
    } catch (error) {
        console.error('Error procesando el pago:', error);
        paymentError.value = error.response?.data?.error
            || error.response?.data?.message
            || 'Hubo un problema al iniciar el pago seguro. Intenta de nuevo.';
        isProcessing.value = false;
    }
};
</script>

<template>
    <Head title="Pago Seguro | Guayaba" />

    <SectionTitle 
        title="PAGO SEGURO (ESCROW)" 
        subtitle="Tu dinero está protegido. Solo se liberará al Squad cuando apruebes la entrega."
    />

    <div class="max-w-4xl mx-auto py-8">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col md:flex-row">
            
            <!-- Detalles de la Factura -->
            <div class="p-8 md:w-2/3 bg-slate-50 border-r border-slate-200">
                <div class="uppercase tracking-wider text-sm font-black text-slate-400 mb-2">Detalles del Cobro</div>
                <h3 class="text-2xl font-black text-slate-800 mb-6">Hito: {{ milestone.title }}</h3>
                
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center border-b border-slate-200 pb-4">
                        <span class="text-slate-500 font-medium">Proyecto</span>
                        <span class="text-slate-800 font-bold">{{ project.title }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-slate-200 pb-4">
                        <span class="text-slate-500 font-medium">Squad Asignado</span>
                        <span class="text-emerald-600 font-bold">Verificado ✓</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-slate-800 font-black text-lg">Total a Pagar</span>
                        <span class="text-3xl font-black text-slate-900">${{ milestone.amount }}</span>
                    </div>
                </div>

                <div class="bg-emerald-50 text-emerald-700 p-4 rounded-lg flex items-start gap-3 border border-emerald-100">
                    <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <div class="text-sm font-medium">
                        <strong>Garantía Guayaba:</strong> Este pago quedará congelado en nuestra bóveda virtual. El equipo de desarrollo no recibirá los fondos hasta que tú marques este hito como "Completado y Aprobado".
                    </div>
                </div>
            </div>

            <!-- Panel de Acción (Pago) -->
            <div class="p-8 md:w-1/3 bg-white flex flex-col justify-center items-center text-center">
                <div class="mb-6">
                    <!-- Logo de PayPal (SVG simple) -->
                    <svg class="w-20 h-20 mx-auto text-slate-300 mb-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106z"/>
                    </svg>
                    <h4 class="font-black text-slate-800 text-lg">Checkout Seguro</h4>
                    <p class="text-sm text-slate-500 mt-2">Serás redirigido a PayPal para completar tu pago de forma encriptada.</p>
                </div>
                <p v-if="paymentError" class="w-full mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                    {{ paymentError }}
                </p>
                <button 
    @click="processPayment" 
    :disabled="isProcessing"
    class="w-full py-4 rounded-xl font-black bg-blue-600 hover:bg-blue-700 text-white transition-all shadow-lg shadow-blue-500/30 flex justify-center items-center gap-2"
>
    <span v-if="isProcessing">Procesando...</span>
    <span v-else>Pagar con PayPal</span>
</button>
                
                <a :href="route('client.dashboard')" class="mt-6 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">
                    Cancelar y volver
                </a>
            </div>

        </div>
    </div>
</template>