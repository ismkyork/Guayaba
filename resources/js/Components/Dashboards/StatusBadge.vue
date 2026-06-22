<script setup>
const props = defineProps({
    status: String,
    type: {
        type: String,
        default: 'status' // status, priority, kyc
    }
});

const statusMap = {
    'COMPLETADO': 'border-[#2D6A4F] text-[#2D6A4F] bg-emerald-50',
    'EN PROGRESO': 'border-amber-500 text-amber-600 bg-amber-50',
    'PENDIENTE': 'border-rose-500 text-rose-600 bg-rose-50',
    'VERIFICADO': 'border-emerald-400 text-emerald-600 bg-emerald-50',
    'PENDIENTE KYC': 'border-amber-400 text-amber-600 bg-amber-50',
    'RECHAZADO': 'border-rose-400 text-rose-600 bg-rose-50',
    'NO INICIADO': 'border-slate-400 text-slate-500 bg-slate-50',
    'ADMIN': 'border-rose-400 text-rose-600 bg-rose-50',
    'CLIENTE': 'border-emerald-400 text-emerald-600 bg-emerald-50',
    'DEVELOPER': 'border-violet-400 text-violet-600 bg-violet-50'
};
// En StatusBadge.vue

const priorityMap = {
    'CRITICA': 'border-rose-400 text-rose-600 bg-rose-50',
    'ALTA': 'border-orange-400 text-orange-600 bg-orange-50',
    'MEDIA': 'border-amber-400 text-amber-600 bg-amber-50',
    'BAJA': 'border-emerald-400 text-emerald-600 bg-emerald-50'
};

const getClass = () => {
    if (props.type === 'priority') {
        return priorityMap[props.status] || 'border-slate-400 text-slate-500 bg-slate-50';
    }
    return statusMap[props.status] || 'border-slate-400 text-slate-500 bg-slate-50';
};
</script>

<template>
    <span class="text-[10px] px-2 py-1 font-bold uppercase tracking-wider border-2" :class="getClass()">
        {{ status }}
    </span>
</template>