<script setup>
import { ref } from 'vue';
import logoGuayaba from '@/Assets/guayabalogo.png';
import { Link } from '@inertiajs/vue3';

const audience = ref('client');
const clientPlans = [
    { name: 'Esencial', price: 'Gratis', features: ['Publicar proyectos', 'Asistente IA en redacción', 'Match con squads verificados'] },
    { name: 'Pro', price: 'Comisión por éxito', features: ['Visibilidad ampliada', 'Contratos IA completos', 'Soporte prioritario', 'Escrow por hitos'] },
];
const squadPlans = [
    { name: 'Esencial', price: 'Gratis', features: ['Crear squad e invitar miembros', 'Postular a proyectos', 'Perfil verificado'] },
    { name: 'Pro', price: 'Comisión por éxito', features: ['Destacado en búsquedas', 'Insignia squad verificado', 'Sin fricción en contratos'] },
];
</script>

<template>
    <section id="planes" class="py-24 px-6 bg-[#FAF8F6] reveal-section">
        <div class="max-w-4xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Planes</h2>
                <div class="flex border border-slate-200 p-1 bg-white shadow-sm">
                    <button type="button" class="px-4 py-2 text-sm font-medium transition-colors" :class="audience === 'client' ? 'bg-[#E85D75] text-white' : 'text-slate-600 hover:bg-rose-50'" @click="audience = 'client'">Empresas</button>
                    <button type="button" class="px-4 py-2 text-sm font-medium transition-colors" :class="audience === 'squad' ? 'bg-[#2D6A4F] text-white' : 'text-slate-600 hover:bg-emerald-50'" @click="audience = 'squad'">Squads</button>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div v-for="(plan, idx) in audience === 'client' ? clientPlans : squadPlans" :key="plan.name" class="border-2 p-8 bg-white transition-all" :class="idx === 1 ? 'border-[#E85D75] shadow-xl shadow-rose-200/50 ring-2 ring-rose-100' : 'border-slate-200 shadow-md'">
                    <div v-if="idx === 1" class="text-[10px] font-bold uppercase tracking-wide text-[#E85D75] mb-2">Recomendado</div>
                    <h3 class="text-xl font-bold text-slate-900">{{ plan.name }}</h3>
                    <p class="text-[#E85D75] font-semibold mt-1 mb-6">{{ plan.price }}</p>
                    <ul class="space-y-3">
                        <li v-for="f in plan.features" :key="f" class="flex gap-2 text-sm text-slate-700">
                            <span class="text-[#2D6A4F] shrink-0 font-bold">✓</span> {{ f }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6 reveal-section">
        <div class="max-w-3xl mx-auto text-center bg-gradient-to-br from-[#E85D75] via-[#D94F6A] to-[#2D6A4F] p-10 md:p-14 shadow-2xl shadow-rose-300/40 text-white">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Listo para probar Guayaba</h2>
            <p class="text-white/90 mb-8 max-w-md mx-auto">Crea tu cuenta, completa la verificación y explora squads, proyectos y herramientas IA del marketplace.</p>
            <Link :href="route('register')" class="inline-flex bg-white text-[#E85D75] hover:bg-rose-50 font-semibold px-8 py-3.5 transition-colors shadow-lg">Registrarse ahora</Link>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-white py-8 px-6 pb-28">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 flex items-center justify-center shrink-0">
                    <img :src="logoGuayaba" alt="Guayaba Logo" class="w-full h-full object-contain" />
                </div>
                <span class="text-slate-800 font-semibold">Guayaba</span>
            </div>
            <p>© {{ new Date().getFullYear() }} Guayaba — Marketplace de talento tecnológico.</p>
        </div>
    </footer>
</template>