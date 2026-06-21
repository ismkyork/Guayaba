<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';

defineOptions({ layout: DashboardLayout });

const messages = ref([
    {
        id: 1,
        sender: 'ASISTENTE IA',
        time: 'AHORA',
        content: 'Hola. Soy el asistente IA de Guayaba. ¿En qué puedo ayudarte?',
        color: 'border-[#E85D75] text-[#E85D75]',
        bg: 'bg-rose-50'
    },
    {
        id: 2,
        sender: 'ASISTENTE IA',
        time: 'AHORA',
        content: 'Puedo ayudarte a:',
        color: 'border-[#2D6A4F] text-[#2D6A4F]',
        bg: 'bg-emerald-50',
        list: ['Ver contratos firmados', 'Generar reportes', 'Gestionar usuarios', 'Configuración del sistema']
    }
]);

const quickActions = [
    { label: 'Ver Contrato', color: 'rose' },
    { label: 'Reportes', color: 'rose' },
    { label: 'Ayuda', color: 'rose' },
    { label: 'Documentación', color: 'green' }
];
</script>

<template>
    <Head title="Soporte IA | Admin" />

    <SectionTitle 
        title="Asistente IA" 
        subtitle="Soporte inteligente 24/7"
    />

    <!-- Chat -->
    <div class="bg-white border-2 border-slate-300 p-6">
        <div class="flex flex-col h-[500px]">
            <!-- Mensajes -->
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-slate-200 p-4 bg-slate-50/50">
                <div v-for="msg in messages" :key="msg.id" class="flex justify-start">
                    <div class="border-2 p-3 max-w-xs" :class="[msg.color, msg.bg]">
                        <p class="text-[10px] font-black uppercase tracking-wider mb-1" :class="[msg.color]">
                            {{ msg.sender }} - {{ msg.time }}
                        </p>
                        <p class="text-sm font-bold text-slate-800">{{ msg.content }}</p>
                        <ul v-if="msg.list" class="text-sm text-slate-700 mt-2 space-y-1">
                            <li v-for="item in msg.list" :key="item">• {{ item }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Input -->
            <div class="flex gap-2">
                <input 
                    type="text" 
                    placeholder="Escribe tu pregunta..." 
                    class="flex-1 px-4 py-3 bg-white border-2 border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-[#E85D75]"
                >
                <ActionButton 
                    label="Enviar"
                    color="rose"
                    size="lg"
                    type="submit"
                />
            </div>

            <!-- Acciones rápidas -->
            <div class="flex gap-3 mt-4 flex-wrap">
                <ActionButton 
                    v-for="action in quickActions" 
                    :key="action.label"
                    :label="action.label"
                    :color="action.color"
                    variant="outline"
                    size="sm"
                />
            </div>
        </div>
    </div>
</template>