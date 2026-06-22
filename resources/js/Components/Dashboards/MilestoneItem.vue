<script setup>
import StatusBadge from './StatusBadge.vue';

defineProps({
    milestone: Object
});
</script>

<template>
    <div class="group border-2 border-slate-200 p-3 transition-all duration-400 ease-out"
         :class="[milestone.status === 'COMPLETADO' ? 'hover:border-[#2D6A4F] hover:shadow-[#2D6A4F]/20 hover:bg-emerald-50/30' : 'hover:border-amber-400 hover:shadow-amber-400/20 hover:bg-amber-50/30']">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-slate-900 font-bold tracking-tight">{{ milestone.project }}</p>
                <p class="text-slate-500 text-xs mt-1">{{ milestone.milestone }}</p>
            </div>
            <div class="text-right">
                <StatusBadge :status="milestone.status" />
                <p class="text-slate-500 text-xs mt-1">{{ milestone.date }}</p>
            </div>
        </div>
    </div>
</template>