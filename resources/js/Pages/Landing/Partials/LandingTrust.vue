<script setup>
const steps = [
    { n: '01', title: 'Regístrate y verifica', desc: 'Crea tu cuenta como empresa o squad. Completa KYC para operar con confianza.' },
    { n: '02', title: 'Publica o postula', desc: 'Clientes publican proyectos; squads aplican con su equipo y especialidad.' },
    { n: '03', title: 'Match y contrato', desc: 'Acepta la mejor propuesta. La IA ayuda con el contrato; tú lo apruebas.' },
    { n: '04', title: 'Ejecuta con tranquilidad', desc: 'Comunicación, hitos y pagos bajo reglas claras de la plataforma.' },
];

const trustItems = [
    { title: 'KYC obligatorio', desc: 'Identidad verificada para operar en el marketplace.' },
    { title: 'Confidencialidad', desc: 'Detalles sensibles del proyecto visibles solo tras el match.' },
    { title: 'Contratos trazables', desc: 'Documentos asistidos por IA con revisión humana previa a la firma.' },
];
</script>

<template>
    <section id="como-funciona" class="py-24 px-6 bg-white reveal-section">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 text-center mb-4">Cómo funciona</h2>
            <p class="text-slate-600 text-center mb-14 max-w-lg mx-auto">Cuatro pasos desde el registro hasta la ejecución del proyecto.</p>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div v-for="(step, i) in steps" :key="step.n" class="relative border-2 bg-white p-6 shadow-md transition-all hover:-translate-y-1" :class="[i === 0 ? 'border-rose-200 shadow-rose-100/60' : '', i === 1 ? 'border-violet-200 shadow-violet-100/60' : '', i === 2 ? 'border-amber-200 shadow-amber-100/60' : '', i === 3 ? 'border-emerald-200 shadow-emerald-100/60' : '']">
                    <span class="inline-flex w-10 h-10 items-center justify-center text-sm font-bold text-white mb-2" :class="[i === 0 ? 'bg-[#E85D75]' : '', i === 1 ? 'bg-violet-500' : '', i === 2 ? 'bg-amber-500' : '', i === 3 ? 'bg-[#2D6A4F]' : '']">{{ step.n }}</span>
                    <h3 class="text-slate-900 font-semibold mb-2">{{ step.title }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ step.desc }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="seguridad" class="py-24 px-6 bg-gradient-to-b from-emerald-50 to-[#ECFDF5]/30 border-y border-emerald-100 reveal-section">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Confianza integrada</h2>
                <p class="text-slate-600 mt-3">Porque contratar equipos remotos exige más que un buen portafolio.</p>
            </div>
            <div class="space-y-3">
                <div v-for="(item, i) in trustItems" :key="item.title" class="flex gap-5 items-start p-5 border border-emerald-200/80 bg-white hover:shadow-lg hover:shadow-emerald-100/50 transition-all">
                    <div class="w-10 h-10 shrink-0 bg-[#2D6A4F] flex items-center justify-center text-white font-bold text-sm shadow-sm">
                        {{ i + 1 }}
                    </div>
                    <div>
                        <h3 class="text-slate-900 font-semibold">{{ item.title }}</h3>
                        <p class="text-slate-600 text-sm mt-1">{{ item.desc }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>