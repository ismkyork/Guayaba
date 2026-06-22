<script setup>
const props = defineProps({
    activity: Object,
    color: {
        type: String,
        default: 'green'
    }
});

const colorMap = {
    green: {
        border: 'hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)]',
        dot: 'bg-[#2D6A4F]',
        text: 'text-[#2D6A4F]'
    },
    rose: {
        border: 'hover:border-[#E85D75] hover:bg-rose-50/30 hover:shadow-[0_4px_15px_-6px_rgba(232,93,117,0.2)]',
        dot: 'bg-[#E85D75]',
        text: 'text-[#E85D75]'
    },
    violet: {
        border: 'hover:border-violet-400 hover:bg-violet-50/30 hover:shadow-[0_4px_15px_-6px_rgba(139,92,246,0.2)]',
        dot: 'bg-violet-500',
        text: 'text-violet-600'
    }
};

const colors = colorMap[props.color] || colorMap.green;
</script>

<template>
    <div class="border-2 border-slate-200 p-3 transition-all duration-400 ease-out" :class="[colors.border]">
        <div class="flex items-start gap-3">
            <div class="w-2 h-2 mt-1 transition-all duration-300 ease-out hover:scale-150" :class="[colors.dot]"></div>
            <div>
                <p class="text-sm text-slate-800 font-bold uppercase tracking-wide">
                    {{ activity.action }} <span class="transition-all duration-300 ease-out" :class="[colors.text]">{{ activity.project }}</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ activity.user }} • {{ activity.time }}</p>
            </div>
        </div>
    </div>
</template>