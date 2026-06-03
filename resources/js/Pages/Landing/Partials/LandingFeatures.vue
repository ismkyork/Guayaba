<script setup>
import { ref, computed } from 'vue';

const activeTab = ref('plataforma');
const tabs = [
    {
        id: 'plataforma',
        label: 'Plataforma',
        title: 'Marketplace de equipos, no de freelancers sueltos',
        description: 'Guayaba conecta empresas con squads ya cohesionados: diseño, desarrollo y QA listos para ejecutar. Publicas el proyecto, recibes postulaciones de equipos verificados y avanzas con contratos y pagos protegidos.',
    },
    {
        id: 'clientes',
        label: 'Para empresas',
        title: 'Contrata con menos riesgo y menos tiempo',
        description: 'Redacta requerimientos con asistencia de IA, revisa portafolios de squads, acepta el match ideal y firma contratos generados automáticamente. Ideal para startups y empresas que necesitan velocidad sin sacrificar control.',
    },
    {
        id: 'squads',
        label: 'Para equipos',
        title: 'Tu squad, más proyectos, misma identidad',
        description: 'Forma o gestiona tu equipo, postula a proyectos alineados con tu stack y construye reputación en la plataforma. Invita miembros por correo y opera bajo un perfil verificado (KYC).',
    },
    {
        id: 'ia',
        label: 'Inteligencia artificial',
        title: 'IA donde aporta valor, no por moda',
        description: 'Autocompletado de proyectos, generación y revisión de contratos según el match, y chatbot de soporte con derivación a tickets humanos. Transparencia: el contenido legal siempre lo revisas antes de firmar.',
        type: 'ia-features',
    },
];

const iaFeatures = [
    { title: 'Proyectos con IA', desc: 'Describe tu idea y deja que la IA estructure objetivos y requisitos. Tú validas cada campo antes de publicar.', accent: 'violet' },
    { title: 'Contratos inteligentes', desc: 'Cláusulas generadas a partir del match cliente–squad. Revisión en pantalla y firma digital en el flujo.', accent: 'coral' },
    { title: 'Soporte 24/7', desc: 'Chatbot con FAQs y escalamiento a soporte humano cuando hace falta.', accent: 'emerald' },
];

const currentTab = computed(() => tabs.find((t) => t.id === activeTab.value));
</script>

<template>
    <section id="publico" class="py-24 px-6 bg-white border-y border-slate-200/80 reveal-section">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">Hecho para los dos lados del marketplace</h2>
                <p class="text-slate-600 mt-3 max-w-xl mx-auto">Misma plataforma, experiencias pensadas para quien contrata y para quien ejecuta.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="group border-2 border-rose-100 bg-gradient-to-br from-white to-rose-50/80 p-8 hover:border-[#E85D75]/50 hover:shadow-lg hover:shadow-rose-100 transition-all">
                    <div class="w-11 h-11 bg-[#E85D75]/15 border border-[#E85D75]/30 flex items-center justify-center mb-5">
                        <svg class="w-5 h-5 text-[#E85D75]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Empresas y clientes</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">Publica proyectos, recibe postulaciones de squads, revisa perfiles y cierra con contrato y reglas claras. Menos tiempo reclutando piezas sueltas.</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li class="flex gap-2"><span class="text-[#E85D75] font-bold">✓</span> Asistente IA al crear proyectos</li>
                        <li class="flex gap-2"><span class="text-[#E85D75] font-bold">✓</span> Dashboard de postulaciones</li>
                        <li class="flex gap-2"><span class="text-[#E85D75] font-bold">✓</span> Contratos con revisión previa</li>
                    </ul>
                </div>
                <div class="group border-2 border-emerald-100 bg-gradient-to-br from-white to-emerald-50/80 p-8 hover:border-[#2D6A4F]/50 hover:shadow-lg hover:shadow-emerald-100 transition-all">
                    <div class="w-11 h-11 bg-[#2D6A4F]/20 border border-[#2D6A4F]/40 flex items-center justify-center mb-5">
                        <svg class="w-5 h-5 text-[#2D6A4F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Squads y talento tech</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">Crea tu equipo, invita por correo, verifica identidad y postula a proyectos que encajan con tu stack. Construye reputación como unidad.</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li class="flex gap-2"><span class="text-[#2D6A4F] font-bold">✓</span> Gestión de miembros e invitaciones</li>
                        <li class="flex gap-2"><span class="text-[#2D6A4F] font-bold">✓</span> KYC para operar con confianza</li>
                        <li class="flex gap-2"><span class="text-[#2D6A4F] font-bold">✓</span> Visibilidad en el marketplace</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="plataforma-tab" class="py-24 px-6 bg-gradient-to-b from-rose-50/60 to-[#FAF8F6] reveal-section">
        <div class="max-w-4xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">El producto en detalle</h2>
                <div class="flex flex-wrap gap-2 p-1 bg-white border border-slate-200 shadow-sm">
                    <button
                        v-for="tab in tabs" :key="tab.id" type="button"
                        class="px-3 py-2 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap"
                        :class="activeTab === tab.id ? 'bg-[#E85D75] text-white shadow-sm' : 'text-slate-600 hover:text-[#E85D75] hover:bg-rose-50'"
                        @click="activeTab = tab.id"
                    >
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <div class="border border-slate-200 bg-white shadow-xl shadow-slate-200/60 p-8 md:p-10 min-h-[280px]">
                <transition mode="out-in" enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0 translate-y-2" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
                    <div v-if="currentTab?.type !== 'ia-features'" :key="activeTab">
                        <h3 class="text-2xl font-bold text-slate-900 mb-4">{{ currentTab?.title }}</h3>
                        <p class="text-slate-600 leading-relaxed text-lg">{{ currentTab?.description }}</p>
                    </div>

                    <div v-else :key="'ia'" class="grid sm:grid-cols-3 gap-4">
                        <div v-for="feat in iaFeatures" :key="feat.title" class="border p-5" :class="{'border-violet-200 bg-violet-50': feat.accent === 'violet', 'border-rose-200 bg-rose-50': feat.accent === 'coral', 'border-emerald-200 bg-emerald-50': feat.accent === 'emerald' }">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5" :class="{ 'bg-violet-200 text-violet-800': feat.accent === 'violet', 'bg-rose-200 text-rose-800': feat.accent === 'coral', 'bg-emerald-200 text-emerald-800': feat.accent === 'emerald' }">
                                IA
                            </span>
                            <h4 class="text-slate-900 font-semibold mt-3 mb-2">{{ feat.title }}</h4>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ feat.desc }}</p>
                        </div>
                    </div>
                </transition>
            </div>
        </div>
    </section>
</template>