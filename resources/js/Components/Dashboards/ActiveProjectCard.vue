<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from './StatusBadge.vue';
import ActionButton from '../ActionButton.vue';

defineProps({
    project: {
        type: Object,
        required: true
    },
    showBadge: {
        type: Boolean,
        default: true
    }
});
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Proyecto Activo</h2>
            <span v-if="showBadge" class="text-xs text-[#2D6A4F] font-black border-2 border-[#2D6A4F] px-2 py-0.5">En Desarrollo</span>
        </div>
        <div class="p-5">
            <div class="mb-4">
                <p class="text-xl font-black text-slate-900">{{ project.name }}</p>
                <p class="text-sm text-slate-500 font-bold uppercase tracking-wider mt-1">Cliente: {{ project.client }} • {{ project.budget }}</p>
                <p class="text-sm text-slate-600 mt-2">{{ project.description }}</p>
            </div>
            <div class="mb-4">
                <div class="flex justify-between text-sm text-slate-500 font-bold uppercase tracking-wider mb-1">
                    <span>Progreso General</span>
                    <span class="text-[#2D6A4F]">{{ project.progress }}%</span>
                </div>
                <div class="w-full h-2 bg-slate-200">
                    <div class="h-full bg-[#2D6A4F] transition-all duration-700" :style="{ width: project.progress + '%' }"></div>
                </div>
            </div>
            <div class="flex gap-3">
                <ActionButton
                    label="Ver Proyecto"
                    color="green"
                    size="sm"
                    class="flex-1"
                    :route="'dev.projects'"
                />
                <button class="px-3 py-2 border-2 border-slate-300 text-slate-600 font-bold hover:border-[#2D6A4F] hover:text-[#2D6A4F] transition-all duration-300 text-sm uppercase tracking-wider">
                    Reportar Avance
                </button>
            </div>
        </div>
    </div>
</template>