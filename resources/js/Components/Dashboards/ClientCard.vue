<script setup>
defineProps({
    client: {
        type: Object,
        required: true
    }
});

const getStars = (rating) => {
    const fullStars = Math.floor(rating);
    const hasHalf = rating - fullStars >= 0.5;
    let stars = '';
    for (let i = 0; i < fullStars; i++) stars += '★';
    if (hasHalf) stars += '½';
    for (let i = 0; i < 5 - fullStars - (hasHalf ? 1 : 0); i++) stars += '☆';
    return stars;
};
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-500 flex flex-col overflow-hidden">
        <!-- Cabecera -->
        <div class="bg-gradient-to-r from-rose-50/50 to-slate-50/50 p-4 border-b-2 border-slate-300">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ client.company }}</h2>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Cliente: {{ client.clientName }}</p>
                </div>
                <div class="text-right">
                    <div class="text-amber-500 text-sm font-bold">{{ getStars(client.reputation) }}</div>
                    <span class="text-slate-400 text-xs font-bold">({{ client.reputation }})</span>
                </div>
            </div>
        </div>

        <!-- Contenido -->
        <div class="p-4 flex-1 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Industria</span>
                <span class="text-[#2D6A4F] font-black uppercase tracking-wider">{{ client.industry }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Presupuesto</span>
                <span class="text-slate-900 font-bold">{{ client.budget }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Proyectos</span>
                <div class="flex gap-3">
                    <span class="text-[#2D6A4F] text-xs font-bold">{{ client.activeProjects }} activos</span>
                    <span class="text-slate-400 text-xs font-bold">{{ client.totalProjects }} total</span>
                </div>
            </div>
            <p class="text-slate-600 text-sm leading-relaxed border-t-2 border-slate-200 pt-3 mt-1">
                {{ client.description }}
            </p>
        </div>

        <!-- Botón -->
        <div class="p-4 border-t-2 border-slate-300 bg-slate-50/50">
            <button class="w-full py-2.5 bg-violet-500 text-white font-black border-2 border-violet-500 hover:bg-violet-600 transition-all duration-300 text-sm uppercase tracking-wider shadow-lg shadow-violet-500/25 hover:shadow-violet-500/40">
                Postularse →
            </button>
        </div>
    </div>
</template>