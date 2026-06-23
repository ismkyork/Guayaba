<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from './StatusBadge.vue';
import ActionButton from '../ActionButton.vue';

defineProps({
    squad: {
        type: Object,
        required: true
    },
    type: {
        type: String,
        default: 'leader', // 'leader' | 'member'
        validator: (value) => ['leader', 'member'].includes(value)
    }
});
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-500 p-6 flex flex-col justify-between">
        <div>
            <!-- Cabecera -->
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-black text-slate-900 tracking-tight uppercase">{{ squad.squad_name }}</h3>
                <span :class="[
                    'text-[10px] px-2 py-1 font-bold uppercase tracking-wider border-2',
                    type === 'leader' 
                        ? 'border-green-500 text-green-500 bg-rose-50' 
                        : 'border-slate-300 text-slate-500 bg-slate-50'
                ]">
                    {{ type === 'leader' ? 'LÍDER' : 'MIEMBRO' }}
                </span>
            </div>

            <!-- Contenido según tipo -->
            <div v-if="type === 'leader'" class="space-y-3 text-xs text-slate-600 mb-6">
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="font-bold uppercase tracking-wider">Estatus</span>
                    <span class="text-[#2D6A4F] font-bold flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-[#2D6A4F]"></div> {{ squad.status || 'Activo' }}
                    </span>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="font-bold uppercase tracking-wider">Miembros</span>
                    <span class="font-bold text-slate-800">{{ squad.members_count || 0 }} / {{ squad.max_members || 5 }}</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span class="font-bold uppercase tracking-wider">Fondos por cobrar</span>
                    <span class="text-[#2D6A4F] font-bold">${{ squad.pending_funds || '0' }}</span>
                </div>
            </div>

            <div v-else class="space-y-3 text-xs text-slate-600 mb-6">
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="font-bold uppercase tracking-wider">Líder</span>
                    <span class="font-bold text-slate-800">{{ squad.leader_name || 'Sin líder' }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="font-bold uppercase tracking-wider">Tu rol</span>
                    <span class="font-bold text-slate-800">{{ squad.role || 'Miembro' }}</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span class="font-bold uppercase tracking-wider">Tareas pendientes</span>
                    <span class="bg-[#2D6A4F] text-white font-bold px-2 py-0.5">{{ squad.pending_tasks || 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Acciones -->
        <div class="flex gap-2 mt-auto">
            <ActionButton 
                v-if="type === 'leader'"
                label="Administrar"
                color="green"
                size="sm"
                class="flex-1"
                :route="'squads.edit'"
                :params="{ id: squad.id }"
            />
            <ActionButton 
                v-else
                label="Ver Proyectos"
                color="rose"
                size="sm"
                variant="outline"
                class="flex-1"
                :route="'squads.show'"
                :params="{ id: squad.id }"
            />
            <!-- Botón Peticiones en gris (sin ActionButton) -->
            <button 
                v-if="type === 'leader'"
                class="flex-1 bg-white border-2 border-slate-300 hover:border-slate-400 text-slate-600 font-bold py-2 text-xs uppercase tracking-widest transition-colors"
            >
                Peticiones ({{ squad.pending_requests || 0 }})
            </button>
            <ActionButton 
                v-else
                label="Salir"
                color="rose"
                size="sm"
                variant="outline"
                class="flex-1"
                :action="() => {}"
            />
        </div>
    </div>
</template>