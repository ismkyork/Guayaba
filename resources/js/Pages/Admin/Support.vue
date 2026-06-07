<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });
</script>

<template>
    <Head title="Soporte IA | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">ASISTENTE IA</h1>
        <p class="text-gray-500 font-mono mt-2">SOPORTE INTELIGENTE 24/7</p>
    </div>

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
        <div class="flex flex-col h-[500px]">
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4">
                <div class="flex justify-start">
                    <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-green-500 text-sm font-mono">HOLA. SOY EL ASISTENTE IA DE GUAYABA. ¿EN QUE PUEDO AYUDARTE?</p>
                    </div>
                </div>
                <div class="flex justify-start">
                    <div class="border-2 border-red-500 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-red-500 text-sm font-mono">PUEDO AYUDARTE A:</p>
                        <ul class="text-gray-400 text-sm mt-2 space-y-1">
                            <li>VER CONTRATOS FIRMADOS</li>
                            <li>GENERAR REPORTES</li>
                            <li>GESTIONAR USUARIOS</li>
                            <li>CONFIGURACION DEL SISTEMA</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <input type="text" placeholder="ESCRIBE TU PREGUNTA..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
            </div>
            <div class="flex gap-4 mt-4">
                <button class="text-green-500 text-sm font-mono hover:text-white border border-green-500 px-3 py-1 hover:bg-green-500/10">VER CONTRATO</button>
                <button class="text-green-500 text-sm font-mono hover:text-white border border-green-500 px-3 py-1 hover:bg-green-500/10">REPORTES</button>
                <button class="text-green-500 text-sm font-mono hover:text-white border border-green-500 px-3 py-1 hover:bg-green-500/10">AYUDA</button>
            </div>
        </div>
    </div>
</template>