<script setup>
import { Link } from '@inertiajs/vue3';
import ActionButton from '../ActionButton.vue';
import StatusBadge from './StatusBadge.vue';

defineProps({
    members: {
        type: Array,
        required: true
    },
    squadId: {
        type: Number,
        default: null
    },
    isLeader: {
        type: Boolean,
        default: false
    },
    showActions: {
        type: Boolean,
        default: true
    }
});
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Equipo Asignado</h2>
            <ActionButton
                v-if="showActions && isLeader"
                label="Gestionar Squad →"
                color="green"
                size="sm"
                :route="'squads.show'"
                :params="{ squad: squadId }"
            />
            <ActionButton
                v-if="showActions && !isLeader"
                label="+ Crear Squad"
                color="violet"
                size="sm"
                :route="'squads.create'"
            />
        </div>

        <div v-if="members.length > 0" class="p-5 space-y-3">
            <div v-for="member in members" :key="member.name"
                 class="flex items-center gap-3 p-2 border-2 border-slate-200 hover:border-[#2D6A4F] transition-all duration-300">
                <div class="w-8 h-8 border-2 border-[#2D6A4F] flex items-center justify-center bg-[#2D6A4F]/10">
                    <span class="text-[#2D6A4F] font-black text-xs">{{ member.avatar }}</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-900">{{ member.name }}</p>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">{{ member.role }}</p>
                </div>
                <div class="ml-auto">
                    <StatusBadge status="Activo" />
                </div>
            </div>
        </div>

        <div v-else class="p-10 text-center border-t-2 border-dashed border-slate-200 flex flex-col items-center justify-center gap-2">
            <p class="text-lg font-black text-slate-700 uppercase tracking-wider">Sin equipo asignado</p>
            <p class="text-sm text-slate-500 font-medium">Aún no perteneces a ningún escuadrón activo.</p>
        </div>
    </div>
</template>