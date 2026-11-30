<script setup>
const props = defineProps({
    title: String,
    emptyMessage: {
        type: String,
        default: 'No hay elementos disponibles'
    },
    isEmpty: {
        type: Boolean,
        default: false
    },
    color: {
        type: String,
        default: 'green',
        validator: (value) => ['green', 'amber', 'rose', 'violet'].includes(value)
    }
});

const colorMap = {
    green: {
        shadow: 'hover:shadow-[#2D6A4F]/20',
        hoverBorder: 'hover:border-[#2D6A4F]',
        hoverBg: 'hover:bg-emerald-50/30'
    },
    amber: {
        shadow: 'hover:shadow-amber-500/20',
        hoverBorder: 'hover:border-amber-400',
        hoverBg: 'hover:bg-amber-50/30'
    },
    rose: {
        shadow: 'hover:shadow-[#E85D75]/20',
        hoverBorder: 'hover:border-rose-400',
        hoverBg: 'hover:bg-rose-50/30'
    },
    violet: {
        shadow: 'hover:shadow-violet-500/20',
        hoverBorder: 'hover:border-violet-400',
        hoverBg: 'hover:bg-violet-50/30'
    }
};

const colors = colorMap[props.color] || colorMap.green;
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500"
         :class="[`hover:shadow-xl`, colors.shadow]">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">{{ title }}</h2>
        </div>
        <div class="p-4 space-y-3">
            <slot />
            <div v-if="isEmpty" 
                 class="text-center py-8 text-slate-500 font-black uppercase tracking-wider">
                {{ emptyMessage }}
            </div>
        </div>
    </div>
</template>