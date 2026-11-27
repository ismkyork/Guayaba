<script setup>
import StatusBadge from './StatusBadge.vue';

defineProps({
    milestone: {
        type: Object,
        required: true
    },
    index: {
        type: Number,
        default: 0
    }
});

const getMilestoneStatus = (milestone) => {
    if (milestone.status) return milestone.status;
    return milestone.completed ? 'completed' : 'pending';
};

const getHoverClass = (milestone) => {
    const status = getMilestoneStatus(milestone);
    if (status === 'completed' || status === 'funded') {
        return 'hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)]';
    }
    if (status === 'in_review') {
        return 'hover:border-amber-400 hover:bg-amber-50/30 hover:shadow-[0_4px_15px_-6px_rgba(245,158,11,0.2)]';
    }
    return 'hover:border-rose-400 hover:bg-rose-50/30 hover:shadow-[0_4px_15px_-6px_rgba(232,93,117,0.2)]';
};

const getBoxClass = (milestone) => {
    const status = getMilestoneStatus(milestone);
    if (status === 'completed') return 'border-[#2D6A4F] bg-[#2D6A4F] text-white';
    if (status === 'funded') return 'border-[#2D6A4F] bg-emerald-50 text-[#2D6A4F]';
    if (status === 'in_review') return 'border-amber-500 bg-amber-50 text-amber-700';
    return 'border-slate-300 bg-white text-slate-400';
};
</script>

<template>
    <div class="flex items-start gap-3 p-4 border-2 border-slate-200 transition-all duration-300"
         :class="[getHoverClass(milestone)]">
        <!-- Indicador numérico o check -->
        <div :class="[
            'w-9 h-9 border-2 flex items-center justify-center flex-shrink-0 transition-colors duration-300 text-sm font-bold',
            getBoxClass(milestone)
        ]">
            <svg v-if="getMilestoneStatus(milestone) === 'completed'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
            <span v-else>{{ index + 1 }}</span>
        </div>

        <!-- Contenido -->
        <div class="flex-1">
            <div class="flex justify-between items-start gap-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">{{ milestone.name }}</h4>
                    <p class="text-xs text-slate-500 mt-1">{{ milestone.description }}</p>
                </div>

                <span
                    v-if="getMilestoneStatus(milestone) === 'funded'"
                    class="flex-shrink-0 px-2.5 py-1 text-[10px] font-black uppercase tracking-widest border border-[#2D6A4F] bg-emerald-50 text-[#2D6A4F]"
                >
                    PAGADO (ESCROW)
                </span>
                <span
                    v-else-if="getMilestoneStatus(milestone) === 'in_review'"
                    class="flex-shrink-0 px-2.5 py-1 text-[10px] font-black uppercase tracking-widest border border-amber-500 bg-amber-50 text-amber-700"
                >
                    EN REVISIÓN
                </span>
                <StatusBadge
                    v-else
                    :status="getMilestoneStatus(milestone) === 'completed' ? 'COMPLETADO' : 'PENDIENTE'"
                    class="flex-shrink-0"
                />
            </div>

            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mt-2">
                Fecha estimada: {{ milestone.date }}
                <span v-if="milestone.amount" class="ml-2 text-slate-600">
                    • ${{ Number(milestone.amount).toFixed(2) }} USD
                </span>
            </p>
        </div>
    </div>
</template>