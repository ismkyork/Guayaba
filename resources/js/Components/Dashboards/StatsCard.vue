<script setup>
const props = defineProps({
    label: String,
    value: [String, Number],
    change: String,
    icon: String,
    color: {
        type: String,
        default: 'green'
    }
});

const colorMap = {
    green: {
        cardBorder: 'hover:border-[#2D6A4F]',
        cardShadow: 'hover:shadow-[#2D6A4F]/20',
        text: 'text-[#2D6A4F]',
        iconBg: 'group-hover:bg-[#2D6A4F]',
        iconBorder: 'border-slate-300 group-hover:border-[#2D6A4F]',
        hoverText: 'group-hover:text-[#2D6A4F]',
        badge: 'border-[#2D6A4F] text-[#2D6A4F] group-hover:border-[#2D6A4F] group-hover:text-[#2D6A4F]'
    },
    amber: {
        cardBorder: 'hover:border-amber-500',
        cardShadow: 'hover:shadow-amber-500/20',
        text: 'text-amber-600',
        iconBg: 'group-hover:bg-amber-500',
        iconBorder: 'border-slate-300 group-hover:border-amber-500',
        hoverText: 'group-hover:text-amber-600',
        badge: 'border-amber-500 text-amber-600 group-hover:border-amber-500 group-hover:text-amber-600'
    },
    violet: {
        cardBorder: 'hover:border-violet-500',
        cardShadow: 'hover:shadow-violet-500/20',
        text: 'text-violet-600',
        iconBg: 'group-hover:bg-violet-500',
        iconBorder: 'border-slate-300 group-hover:border-violet-500',
        hoverText: 'group-hover:text-violet-600',
        badge: 'border-violet-500 text-violet-600 group-hover:border-violet-500 group-hover:text-violet-600'
    },
    rose: {
        cardBorder: 'hover:border-rose-500',
        cardShadow: 'hover:shadow-rose-500/20',
        text: 'text-rose-600',
        iconBg: 'group-hover:bg-rose-500',
        iconBorder: 'border-slate-300 group-hover:border-rose-500',
        hoverText: 'group-hover:text-rose-600',
        badge: 'border-rose-500 text-rose-600 group-hover:border-rose-500 group-hover:text-rose-600'
    }
};

const colors = colorMap[props.color] || colorMap.green;
</script>

<template>
    <div class="stat-card bg-white border-2 border-slate-300 p-5 shadow-lg hover:shadow-xl transition-all duration-500 ease-out group"
         :class="[colors.cardBorder, colors.cardShadow]">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider transition-colors duration-500 ease-out"
                   :class="[colors.hoverText]">{{ label }}</p>
                <p class="text-slate-900 text-4xl font-bold mt-1 tracking-tighter">{{ value }}</p>
                <span class="text-xs font-bold mt-2 inline-block border-2 px-2 py-0.5 transition-all duration-300 ease-out"
                      :class="[colors.badge]">{{ change }}</span>
            </div>
            <div class="w-12 h-12 border-2 flex items-center justify-center transition-all duration-500 ease-out"
                 :class="[colors.iconBorder, colors.iconBg]">
                <svg class="w-6 h-6 text-slate-500 transition-all duration-500 ease-out group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" :d="icon" />
                </svg>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-card {
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.stat-card:hover {
    transform: translateY(-3px);
}
</style>