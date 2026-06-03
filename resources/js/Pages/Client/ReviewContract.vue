<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Revisar Contrato | Guayaba" />

    <div class="guayaba-layout !items-start sm:!items-center py-10 overflow-y-auto">
        
        <div class="guayaba-card !max-w-[800px] mt-10 !p-0 overflow-hidden">
            
            <div class="bg-slate-900 p-8 text-white w-full relative">
                <div class="absolute top-4 right-4 bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 px-3 py-1 text-[10px] font-black tracking-widest uppercase flex items-center gap-1.5">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l1.7 4.8H17l-4.1 3.2 1.5 5-4.4-3.4-4.4 3.4 1.5-5L3 6.8h5.3L10 2z"/></svg>
                    Contrato Asistido por IA
                </div>

                <h2 class="text-2xl font-black tracking-tight mb-2 uppercase">Acuerdo de Prestación de Servicios</h2>
                <p class="text-slate-400 text-sm font-medium">Proyecto: Plataforma E-commerce Completa</p>
                <div class="mt-4 flex gap-4 text-xs font-bold text-slate-300">
                    <span>Cliente: Empresa Polar</span>
                    <span class="text-slate-600">|</span>
                    <span>Squad: DevBackend Team</span>
                </div>
            </div>

            <div class="p-8 sm:p-12 bg-white w-full">
                
                <div class="prose prose-sm prose-slate max-w-none font-serif text-slate-700 leading-loose">
                    <p>
                        Este Acuerdo de Prestación de Servicios (el "Acuerdo") entra en vigencia a partir del día <strong>02 de Junio de 2026</strong>, entre <strong>Empresa Polar</strong> (en adelante, el "Cliente") y <strong>DevBackend Team</strong> (en adelante, el "Squad").
                    </p>
                    
                    <h3 class="font-sans font-bold text-slate-900 mt-6 uppercase tracking-wider text-xs">1. Alcance del Trabajo</h3>
                    <p>
                        El Squad se compromete a desarrollar y entregar una plataforma e-commerce funcional, incluyendo integración de pagos, panel de administración y diseño responsivo, según lo detallado en los requerimientos del proyecto publicado.
                    </p>

                    <h3 class="font-sans font-bold text-slate-900 mt-6 uppercase tracking-wider text-xs">2. Hitos y Entregables</h3>
                    <ul class="list-disc pl-5">
                        <li>Semana 2: Maquetación UI/UX completada (30% del pago).</li>
                        <li>Semana 4: Integración de pasarela de pagos (40% del pago).</li>
                        <li>Semana 6: Pruebas y despliegue a producción (30% del pago).</li>
                    </ul>

                    <h3 class="font-sans font-bold text-slate-900 mt-6 uppercase tracking-wider text-xs">3. Propiedad Intelectual</h3>
                    <p>
                        Todo el código fuente, diseños y activos producidos durante este proyecto serán propiedad exclusiva del Cliente una vez que el pago final haya sido procesado exitosamente a través de la plataforma Guayaba.
                    </p>
                </div>

                <div class="mt-12 p-6 border-2 border-slate-100 bg-slate-50 w-full flex flex-col gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" class="mt-1 w-5 h-5 border-2 border-slate-300 text-[#E85D75] focus:ring-[#E85D75] cursor-pointer">
                        <span class="text-sm font-medium text-slate-700">
                            He leído y comprendido el presente contrato generado por la plataforma. Acepto los términos, condiciones y los hitos de pago establecidos.
                        </span>
                    </label>
                </div>

                <div class="pt-8 flex flex-col sm:flex-row gap-4 border-t-2 border-slate-100 mt-8">
                    <button class="w-full sm:w-1/3 bg-white text-slate-600 border-2 border-slate-300 py-3.5 uppercase font-bold tracking-widest text-sm hover:bg-slate-50 hover:text-red-500 hover:border-red-200 transition-all">
                        Solicitar Cambios
                    </button>
                    <button class="guayaba-btn-primary sm:w-2/3 !bg-[#2D6A4F] !border-[#2D6A4F] hover:!bg-[#23533e] shadow-[#2D6A4F]/20 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Firmar y Aceptar Contrato
                    </button>
                </div>

            </div>
        </div>
    </div>
</template>