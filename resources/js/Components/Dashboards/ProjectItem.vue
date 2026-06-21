<script setup>
import StatusBadge from './StatusBadge.vue';

defineProps({
    project: Object
});

const getHoverClass = (status) => {
    const map = {
        'COMPLETADO': 'hover:border-[#2D6A4F] hover:shadow-[#2D6A4F]/20 hover:bg-emerald-50/30',
        'EN PROGRESO': 'hover:border-amber-400 hover:shadow-amber-400/20 hover:bg-amber-50/30',
        'PENDIENTE': 'hover:border-rose-400 hover:shadow-rose-400/20 hover:bg-rose-50/30'
    };
    return map[status] || 'hover:border-slate-400 hover:shadow-slate-400/20';
};

const getProgressColor = (status) => {
    const map = {
        'COMPLETADO': 'bg-[#2D6A4F]',
        'EN PROGRESO': 'bg-amber-500',
        'PENDIENTE': 'bg-rose-500'
    };
    return map[status] || 'bg-slate-500';
};

const getTextColor = (status) => {
    const map = {
        'COMPLETADO': 'text-[#2D6A4F]',
        'EN PROGRESO': 'text-amber-600',
        'PENDIENTE': 'text-rose-600'
    };
    return map[status] || 'text-slate-600';
};
</script>

<template>
    <div class="group border-2 border-slate-200 p-3 transition-all duration-400 ease-out" :class="[getHoverClass(project.status)]">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-900 font-bold tracking-tight">{{ project.name }}</p>
                <p class="text-slate-500 text-xs mt-1">{{ project.client }} • {{ project.team }}</p>
            </div>
            <div class="text-right">
                <StatusBadge :status="project.status" />
                <div class="mt-2 flex items-center gap-2 justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="w-20 h-1.5 bg-slate-200 overflow-hidden">
                        <div class="h-full transition-all duration-700 ease-out" :class="[getProgressColor(project.status)]" :style="{ width: project.progress + '%' }"></div>
                    </div>
                    <span class="text-xs font-bold transition-colors duration-300" :class="[getTextColor(project.status)]">{{ project.progress }}%</span>
                </div>
            </div>
        </div>
    </div>
</template>