<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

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
    { label: 'Ver Contrato', color: 'border-[#E85D75] text-[#E85D75] hover:bg-rose-50' },
    { label: 'Reportes', color: 'border-[#E85D75] text-[#E85D75] hover:bg-rose-50' },
    { label: 'Ayuda', color: 'border-[#E85D75] text-[#E85D75] hover:bg-rose-50' },
    { label: 'Documentación', color: 'border-[#2D6A4F] text-[#2D6A4F] hover:bg-emerald-50' }
];
</script>

<template>
    <Head title="Soporte IA | Admin" />

    <!-- Título sección -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4">
        <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">Asistente IA</h1>
        <p class="text-slate-500 font-medium text-sm mt-1">Soporte inteligente 24/7</p>
    </div>

    <!-- Chat -->
    <div class="bg-white border-2 border-slate-300 p-6">
        <div class="flex flex-col h-[500px]">
            <!-- Mensajes -->
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-slate-200 p-4 bg-slate-50/50">
                <div v-for="msg in messages" :key="msg.id" class="flex justify-start">
                    <div class="border-2 p-3 max-w-xs" :class="[msg.color, msg.bg]">
                        <!-- Cabecera: text-[10px] como en chat general -->
                        <p class="text-[10px] font-black uppercase tracking-wider mb-1" :class="[msg.color]">
                            {{ msg.sender }} - {{ msg.time }}
                        </p>
                        <!-- Contenido: text-sm font-bold como en chat general -->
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
                <button class="px-6 py-3 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 shadow-lg shadow-[#E85D75]/25 text-sm uppercase tracking-wider">
                    Enviar
                </button>
            </div>

            <!-- Acciones rápidas -->
            <div class="flex gap-3 mt-4 flex-wrap">
                <button v-for="action in quickActions" :key="action.label"
                    class="text-xs font-black uppercase tracking-wider border-2 px-3 py-1.5 transition-all duration-300"
                    :class="[action.color]">
                    {{ action.label }}
                </button>
            </div>
        </div>
    </div>
</template>