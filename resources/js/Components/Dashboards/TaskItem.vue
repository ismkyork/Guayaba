<script setup>
defineProps({
    task: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['markComplete']);
</script>

<template>
    <div class="border-2 border-slate-200 p-3 transition-all duration-300 hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)] group">
        <div class="flex items-center gap-3">
            <div :class="[
                'w-5 h-5 border-2 flex items-center justify-center transition-colors duration-300',
                task.completed ? 'border-[#2D6A4F] bg-[#2D6A4F]' : 'border-slate-300 bg-white'
            ]">
                <svg v-if="task.completed" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="flex-1">
                <p :class="[
                    'text-sm font-bold tracking-tight transition-colors duration-300',
                    task.completed ? 'text-slate-400 line-through' : 'text-slate-900 group-hover:text-[#2D6A4F]'
                ]">{{ task.name }}</p>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-0.5">Vence: {{ task.dueDate }}</p>
            </div>
            <button 
                v-if="!task.completed" 
                @click="emit('markComplete')"
                class="text-xs font-black uppercase tracking-wider text-[#2D6A4F] border-2 border-[#2D6A4F] px-3 py-1 hover:bg-[#2D6A4F] hover:text-white transition-all duration-300"
            >
                Marcar
            </button>
        </div>
    </div>
</template>