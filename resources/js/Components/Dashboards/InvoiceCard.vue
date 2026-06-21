<script setup>
import StatusBadge from './StatusBadge.vue';

const props = defineProps({
    invoice: {
        type: Object,
        required: true
    }
});

const isPaid = props.invoice.status === 'PAGADO';
const hoverColor = isPaid ? 'hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)]' 
                          : 'hover:border-rose-400 hover:bg-rose-50/30 hover:shadow-[0_4px_15px_-6px_rgba(232,93,117,0.2)]';
</script>

<template>
    <div class="border-2 border-slate-200 p-3 transition-all duration-300"
         :class="[hoverColor]">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-slate-900 font-bold">{{ invoice.project }}</p>
                <p class="text-slate-500 text-xs mt-1">{{ invoice.id }} • {{ invoice.date }}</p>
            </div>
            <div class="text-right">
                <p class="text-slate-900 font-bold">{{ invoice.amount }}</p>
                <StatusBadge :status="invoice.status === 'PAGADO' ? 'COMPLETADO' : 'PENDIENTE'" />
            </div>
        </div>
    </div>
</template>