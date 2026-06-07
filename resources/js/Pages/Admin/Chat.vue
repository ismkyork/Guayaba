<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });
</script>

<template>
    <Head title="Chat General | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">CHAT GENERAL</h1>
        <p class="text-gray-500 font-mono mt-2">COMUNICACION CON EQUIPOS Y CLIENTES</p>
    </div>

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
        <div class="flex flex-col h-[500px]">
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4">
                <div class="flex justify-start">
                    <div class="border border-gray-700 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-xs text-gray-500 font-mono mb-1">SISTEMA - HOY 09:30</p>
                        <p class="text-gray-300 text-sm">BIENVENIDO AL CHAT DE GUAYABA</p>
                    </div>
                </div>
                <div class="flex justify-end">
                    <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-xs text-green-500 font-mono mb-1">TU - HOY 09:32</p>
                        <p class="text-white text-sm">HOLA. ¿COMO VA EL PROGRESO DEL PROYECTO?</p>
                    </div>
                </div>
                <div class="flex justify-start">
                    <div class="border border-gray-700 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-xs text-gray-500 font-mono mb-1">SOPORTE - HOY 09:33</p>
                        <p class="text-gray-300 text-sm">TODO BIEN. EL PROYECTO E-COMMERCE VA AL 65% DE PROGRESO.</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <input type="text" placeholder="ESCRIBE UN MENSAJE..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
            </div>
            <div class="flex gap-4 mt-4 text-xs text-gray-600 font-mono justify-center">
                <span>● 3 CONECTADOS</span>
                <span>● ULTIMA ACTIVIDAD HACE 2 MIN</span>
            </div>
        </div>
    </div>
</template>