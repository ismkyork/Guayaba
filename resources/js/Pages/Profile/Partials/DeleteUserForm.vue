<script setup>
import { ref, nextTick } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section>
        <header class="mb-6">
            <h2 class="text-xl font-black uppercase tracking-tighter text-slate-900">Eliminar Cuenta</h2>
            <p class="text-slate-600 mt-1 text-sm font-medium">Una vez que elimines tu cuenta, todos tus recursos, portafolio y datos se borrarán permanentemente.</p>
        </header>

        <button @click="confirmUserDeletion" class="guayaba-btn-primary w-auto">
            Eliminar Cuenta
        </button>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-8 bg-white border-2 border-slate-200">
                <h2 class="text-xl font-black uppercase tracking-tighter text-slate-900 mb-2">
                    ¿Estás seguro de que quieres eliminar tu cuenta?
                </h2>

                <p class="text-slate-600 text-sm font-medium mb-6">
                    Esta acción no se puede deshacer. Por favor, ingresa tu contraseña para confirmar que deseas eliminar tu cuenta permanentemente.
                </p>

                <div class="w-full mb-8">
                    <label for="password" class="guayaba-label sr-only">Contraseña</label>
                    <input 
                        id="password" ref="passwordInput" type="password" v-model="form.password" 
                        class="guayaba-input tracking-widest" placeholder="Ingresa tu contraseña"
                        @keyup.enter="deleteUser"
                    >
                    <div v-if="form.errors.password" class="guayaba-error">{{ form.errors.password }}</div>
                </div>

                <div class="flex flex-col sm:flex-row justify-end items-center gap-4">
                    <button @click="closeModal" class="text-xs font-bold text-slate-500 uppercase tracking-widest hover:text-slate-800 transition-colors">
                        Cancelar
                    </button>

                    <button @click="deleteUser" :disabled="form.processing" class="guayaba-btn-primary w-full sm:w-auto !py-2.5">
                        Confirmar y Eliminar
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>