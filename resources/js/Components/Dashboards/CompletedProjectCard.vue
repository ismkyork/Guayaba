<script setup>
defineProps({
    project: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <div class="border-2 border-slate-200 p-3 transition-all duration-300 hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)]">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-slate-900 font-bold">{{ project.name }}</p>
                <p class="text-slate-500 text-xs mt-1">{{ project.squad }} • {{ project.completedDate }}</p>
            </div>
            <div class="flex gap-0.5 text-amber-500">
                <span v-for="star in 5" :key="star">★</span>
                <span class="text-slate-400 text-xs ml-2">{{ project.rating }}</span>
            </div>
        </div>
    </div>
</template>