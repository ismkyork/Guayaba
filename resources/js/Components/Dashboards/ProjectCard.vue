<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from './StatusBadge.vue';

defineProps({
    project: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <div class="border-2 border-slate-200 p-4 transition-all duration-300 hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)]">
        <div class="flex justify-between items-start mb-3">
            <div>
                <h3 class="text-lg font-bold text-slate-900">{{ project.name }}</h3>
                <p class="text-sm text-slate-500 font-bold uppercase tracking-wider mt-1">
                    {{ project.squad }} | Vence: {{ project.dueDate }} | Prioridad: 
                    <span :class="project.priority === 'CRITICA' ? 'text-rose-600' : project.priority === 'ALTA' ? 'text-orange-500' : 'text-amber-500'">
                        {{ project.priority }}
                    </span>
                </p>
            </div>
            <span class="text-sm font-bold text-slate-900 bg-slate-100 px-3 py-1 border-2 border-slate-200">{{ project.budget }}</span>
        </div>
        <div class="mb-3">
            <div class="flex justify-between text-sm text-slate-500 font-bold uppercase tracking-wider mb-1">
                <span>Progreso</span>
                <span class="text-[#2D6A4F]">{{ project.progress }}%</span>
            </div>
            <div class="w-full h-2 bg-slate-200">
                <div class="h-full bg-[#2D6A4F] transition-all duration-700" :style="{ width: project.progress + '%' }"></div>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <p class="text-sm text-slate-500 font-bold uppercase tracking-wider">Próximo hito: {{ project.nextMilestone }}</p>
            <Link 
                :href="route('client.projects.show', { project: project.id })" 
                class="text-sm font-black text-[#2D6A4F] hover:text-[#1b4332] uppercase tracking-wider hover:underline transition-colors"
            >
                Ver detalles →
            </Link>
        </div>
    </div>
</template>