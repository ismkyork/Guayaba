<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });
</script>

<template>
    <Head title="Soporte IA | Developer" />

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-white tracking-tighter">SOPORTE TECNICO IA</h2>
                <p class="text-sm text-gray-500 font-mono">ASISTENCIA 24/7 PARA DESARROLLADORES</p>
            </div>
        </div>
        <div class="flex flex-col h-[500px]">
            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-gray-700 p-4 bg-gray-900/30">
                <div class="flex justify-start">
                    <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-green-500 text-sm font-mono">HOLA. SOY TU ASISTENTE TECNICO. ¿EN QUE PUEDO AYUDARTE?</p>
                    </div>
                </div>
                <div class="flex justify-start">
                    <div class="border-2 border-red-500 p-3 max-w-xs bg-gray-900/80">
                        <p class="text-red-500 text-sm font-mono">PUEDO AYUDARTE A:</p>
                        <ul class="text-gray-400 text-sm mt-2 space-y-1">
                            <li>VER EL CONTRATO DEL PROYECTO</li>
                            <li>REPORTAR BUGS</li>
                            <li>ACCEDER A DOCUMENTACION TECNICA</li>
                            <li>SOLICITAR RECURSOS ADICIONALES</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <input type="text" placeholder="ESCRIBE TU PREGUNTA TECNICA..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
            </div>
            <div class="flex gap-4 mt-4">
                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">VER CONTRATO</button>
                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">DOCUMENTACION</button>
                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">REPORTAR BUG</button>
            </div>
        </div>
    </div>
</template>