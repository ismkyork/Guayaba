<script setup>
defineProps({
    squad: {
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
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ squad.name }}</h2>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Líder: {{ squad.leader }}</p>
                </div>
                <div class="text-right">
                    <div class="text-amber-500 text-sm font-bold">{{ getStars(squad.reputation) }}</div>
                    <span class="text-slate-400 text-xs font-bold">({{ squad.reputation }})</span>
                </div>
            </div>
        </div>

        <!-- Contenido -->
        <div class="p-4 flex-1 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Especialidad</span>
                <span class="text-[#2D6A4F] font-black uppercase tracking-wider">{{ squad.specialty }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Miembros</span>
                <span class="text-slate-900 font-bold">{{ squad.members }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Proyectos Completados</span>
                <span class="text-slate-900 font-bold">{{ squad.projectsCompleted }}</span>
            </div>
            <p class="text-slate-600 text-sm leading-relaxed border-t-2 border-slate-200 pt-3 mt-1">
                {{ squad.description }}
            </p>
        </div>

        <!-- Botón -->
        <div class="p-4 border-t-2 border-slate-300 bg-slate-50/50">
            <button class="w-full py-2.5 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 text-sm uppercase tracking-wider shadow-lg shadow-[#E85D75]/25 hover:shadow-[#E85D75]/40">
                Contratar Squad →
            </button>
        </div>
    </div>
</template>