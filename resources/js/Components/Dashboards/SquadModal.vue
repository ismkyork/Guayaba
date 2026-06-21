<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    isOpen: Boolean,
    isCreating: Boolean,
    editingId: Number,
    users: Array,
    squadData: Object
});

const emit = defineEmits(['close', 'submit']);

const form = useForm({
    squad_name: '',
    specialty: '',
    reputation_score: 0,
    leader_user_id: '',
    members: [],
});

// Sincronizar form cuando se abre el modal
const syncForm = () => {
    if (props.squadData && !props.isCreating) {
        form.squad_name = props.squadData.squad_name;
        form.specialty = props.squadData.specialty;
        form.reputation_score = props.squadData.reputation_score ?? 0;
        form.leader_user_id = props.squadData.leader_user_id;
        form.members = props.squadData.members?.map(m => m.id) || [];
    } else {
        form.reset();
        form.members = [];
    }
};

// Exponer form y submit al padre
const submit = () => {
    emit('submit', form);
};

defineExpose({ syncForm, form, submit });
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white border-2 border-slate-300 w-full max-w-2xl">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">{{ isCreating ? 'Crear Squad' : 'Editar Squad' }}</h3>
                <button @click="emit('close')" class="text-slate-400 hover:text-rose-400 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form @submit.prevent="submit" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                        <input v-model="form.squad_name" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Especialidad</label>
                        <input v-model="form.specialty" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Reputación (0-5)</label>
                        <input v-model.number="form.reputation_score" type="number" step="0.1" min="0" max="5" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Líder</label>
                        <select v-model="form.leader_user_id" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                            <option value="" disabled>Selecciona</option>
                            <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }} {{ user.last_name }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Miembros</label>
                    <div class="max-h-40 overflow-y-auto border-2 border-slate-200 bg-slate-50 p-2 space-y-2">
                        <div v-for="user in users" :key="user.id" class="flex items-center gap-2">
                            <input type="checkbox" :value="user.id" v-model="form.members" class="w-4 h-4 border-2 border-slate-300 focus:ring-0">
                            <label class="text-slate-700 text-sm">{{ user.name }} {{ user.last_name }}</label>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" @click="emit('close')" class="flex-1 px-4 py-2 border-2 border-slate-200 text-slate-600 font-bold hover:border-slate-300 hover:bg-slate-50 transition text-sm uppercase tracking-wider">Cancelar</button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 bg-[#E85D75] text-white font-bold border-2 border-[#E85D75] hover:bg-[#D94F6A] transition text-sm uppercase tracking-wider disabled:opacity-50">
                        {{ form.processing ? 'Guardando...' : (isCreating ? 'Crear' : 'Guardar') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>