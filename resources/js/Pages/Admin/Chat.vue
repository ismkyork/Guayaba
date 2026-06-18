<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const messages = ref([
    {
        id: 1,
        sender: 'SISTEMA',
        time: 'HOY 09:30',
        content: 'Bienvenido al chat de Guayaba',
        type: 'system'
    },
    {
        id: 2,
        sender: 'TÚ',
        time: 'HOY 09:32',
        content: 'Hola. ¿Cómo va el progreso del proyecto?',
        type: 'sent'
    },
    {
        id: 3,
        sender: 'SOPORTE',
        time: 'HOY 09:33',
        content: 'Todo bien. El proyecto E-COMMERCE va al 65% de progreso.',
        type: 'received'
    }
]);
</script>

<template>
    <Head title="Chat General | Admin" />

    <!-- Título sección -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4">
        <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">Chat General</h1>
        <p class="text-slate-500 font-medium text-sm mt-1">Comunicación con equipos y clientes</p>
    </div>

    <!-- Chat -->
    <div class="bg-white border-2 border-slate-300 p-6">
        <div class="flex flex-col h-[500px]">
            <!-- Mensajes -->
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-slate-200 p-4 bg-slate-50/50">
                <!-- Mensaje Sistema -->
                <div class="flex justify-start">
                    <div class="border-2 border-slate-300 p-3 max-w-xs bg-white">
                        <p class="text-[10px] text-slate-500 font-black uppercase tracking-wider mb-1">{{ messages[0].sender }} - {{ messages[0].time }}</p>
                        <p class="text-slate-700 text-sm font-bold">{{ messages[0].content }}</p>
                    </div>
                </div>

                <!-- Mensaje Enviado (Tú) -->
                <div class="flex justify-end">
                    <div class="border-2 border-[#E85D75] p-3 max-w-xs bg-rose-50">
                        <p class="text-[10px] text-[#E85D75] font-black uppercase tracking-wider mb-1">{{ messages[1].sender }} - {{ messages[1].time }}</p>
                        <p class="text-slate-800 text-sm font-bold">{{ messages[1].content }}</p>
                    </div>
                </div>

                <!-- Mensaje Recibido -->
                <div class="flex justify-start">
                    <div class="border-2 border-[#2D6A4F] p-3 max-w-xs bg-emerald-50">
                        <p class="text-[10px] text-[#2D6A4F] font-black uppercase tracking-wider mb-1">{{ messages[2].sender }} - {{ messages[2].time }}</p>
                        <p class="text-slate-700 text-sm font-bold">{{ messages[2].content }}</p>
                    </div>
                </div>
            </div>

            <!-- Input -->
            <div class="flex gap-2">
                <input 
                    type="text" 
                    placeholder="Escribe un mensaje..." 
                    class="flex-1 px-4 py-3 bg-white border-2 border-slate-300 text-slate-900 placeholder-slate-400 font-mono text-sm focus:outline-none focus:border-[#E85D75]"
                >
                <button class="px-6 py-3 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 shadow-[3px_3px_0px_0px_#cbd5e1] active:shadow-none active:translate-x-0.5 active:translate-y-0.5 text-sm uppercase tracking-wider">
                    Enviar
                </button>
            </div>

            <!-- Estado -->
            <div class="flex gap-4 mt-4 text-xs text-slate-500 font-black uppercase tracking-wider justify-center border-t-2 border-slate-200 pt-4">
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-emerald-500 inline-block"></span>
                    3 Conectados
                </span>
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-amber-500 inline-block animate-pulse"></span>
                    Última actividad hace 2 min
                </span>
            </div>
        </div>
    </div>
</template>