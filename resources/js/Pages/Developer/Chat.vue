<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });
</script>

<template>
    <Head title="Chat | Developer" />

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-white tracking-tighter">CHAT DEL EQUIPO</h2>
                <p class="text-sm text-gray-500 font-mono">COMUNICACION CON TU SQUAD Y EL CLIENTE</p>
            </div>
        </div>
        <div class="flex flex-col h-[500px]">
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-gray-700 p-4 bg-gray-900/30">
                <div class="flex justify-start">
                    <div class="border border-gray-700 p-3 max-w-xs">
                        <p class="text-xs text-gray-500 font-mono mb-1">MAYKEL (LIDER) - HOY 09:30</p>
                        <p class="text-gray-300 text-sm">EQUIPO, AVANCE DEL DIA: COMPLETAMOS INTEGRACION DE USUARIOS</p>
                    </div>
                </div>
                <div class="flex justify-end">
                    <div class="border-2 border-green-500 p-3 max-w-xs">
                        <p class="text-xs text-green-500 font-mono mb-1">TU - HOY 09:32</p>
                        <p class="text-white text-sm">PERFECTO. YO VOY AVANZANDO CON LOS COMPONENTES DEL FRONTEND</p>
                    </div>
                </div>
                <div class="flex justify-start">
                    <div class="border border-gray-700 p-3 max-w-xs">
                        <p class="text-xs text-gray-500 font-mono mb-1">CLIENTE (TECHCORP) - HOY 09:35</p>
                        <p class="text-gray-300 text-sm">BUEN TRABAJO EQUIPO. CUALQUIER DUDA ME AVISAN</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <input type="text" placeholder="ESCRIBE UN MENSAJE..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
            </div>
            <div class="flex gap-4 mt-4 text-xs text-gray-600 font-mono justify-center">
                <span>● 5 MIEMBROS CONECTADOS</span>
                <span>● CLIENTE PRESENTE</span>
                <span>● ULTIMO MENSAJE HACE 2 MIN</span>
            </div>
        </div>
    </div>
</template>