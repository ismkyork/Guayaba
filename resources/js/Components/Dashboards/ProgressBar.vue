<script setup>
defineProps({
    progress: Number,
    status: String
});

const getColor = () => {
    const map = {
        'COMPLETADO': 'bg-[#2D6A4F]',
        'EN PROGRESO': 'bg-amber-500',
        'PENDIENTE': 'bg-rose-500'
    };
    return map[status] || 'bg-slate-500';
};

const getTextColor = () => {
    const map = {
        'COMPLETADO': 'text-[#2D6A4F]',
        'EN PROGRESO': 'text-amber-600',
        'PENDIENTE': 'text-rose-600'
    };
    return map[status] || 'text-slate-600';
};
</script>

<template>
    <div class="mt-2 flex items-center gap-2 justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
        <div class="w-20 h-1.5 bg-slate-200 overflow-hidden">
            <div class="h-full transition-all duration-700 ease-out" :class="[getColor()]" :style="{ width: progress + '%' }"></div>
        </div>
        <span class="text-xs font-bold transition-colors duration-300" :class="[getTextColor()]">{{ progress }}%</span>
    </div>
</template>