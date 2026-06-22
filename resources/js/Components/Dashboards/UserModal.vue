<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    isOpen: Boolean,
    userData: Object
});

const emit = defineEmits(['close', 'submit']);

const form = useForm({
    name: '',
    last_name: '',
    email: '',
    role_id: '',
    kyc_status: ''
});

// Sincronizar form cuando se abre el modal
const syncForm = () => {
    if (props.userData) {
        form.name = props.userData.name;
        form.last_name = props.userData.last_name;
        form.email = props.userData.email;
        form.role_id = props.userData.role_id;
        form.kyc_status = props.userData.kyc_status || 'none';
    } else {
        form.reset();
    }
};

const submit = () => {
    emit('submit', form);
};

defineExpose({ syncForm, form, submit });
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm">
        <div class="bg-white border-2 border-slate-300 w-full max-w-lg">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">{{ userData ? 'Editar Usuario' : 'Nuevo Usuario' }}</h3>
                <button @click="emit('close')" class="text-slate-400 hover:text-rose-400 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form @submit.prevent="submit" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                        <input v-model="form.name" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Apellido</label>
                        <input v-model="form.last_name" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Correo</label>
                    <input v-model="form.email" type="email" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    <div v-if="form.errors.email" class="text-rose-500 text-xs mt-1 font-bold">{{ form.errors.email }}</div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tipo</label>
                        <select v-model="form.role_id" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                            <option value="1">ADMINISTRADOR</option>
                            <option value="2">CLIENTE</option>
                            <option value="3">DEVELOPER</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">KYC</label>
                        <select v-model="form.kyc_status" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                            <option value="none">NO INICIADO</option>
                            <option value="pending">PENDIENTE</option>
                            <option value="verified">VERIFICADO</option>
                            <option value="rejected">RECHAZADO</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" @click="emit('close')" class="flex-1 px-4 py-2 border-2 border-slate-200 text-slate-600 font-bold hover:border-slate-300 hover:bg-slate-50 transition text-sm uppercase tracking-wider">Cancelar</button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 bg-[#E85D75] text-white font-bold border-2 border-[#E85D75] hover:bg-[#D94F6A] transition text-sm uppercase tracking-wider disabled:opacity-50">
                        {{ form.processing ? 'Guardando...' : (userData ? 'Guardar' : 'Crear') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>