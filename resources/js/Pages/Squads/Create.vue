<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    squad_name: '',
    specialty: '',
});

const submit = () => {
    form.post(route('squads.store'));
};
</script>

<template>
    <Head title="Crear Nuevo Squad" />

    <AuthenticatedLayout>
        <div class="py-12 bg-[#0b0e14] min-h-screen text-white flex justify-center items-start pt-20">
            <div class="max-w-md w-full px-6">
                
                <div class="mb-8 flex items-center">
                    <Link :href="route('squads.index')" class="text-gray-400 hover:text-white transition-colors mr-4">
                        <i class="fa-solid fa-arrow-left"></i>
                    </Link>
                    <div>
                        <h1 class="text-3xl font-bold text-white">Nuevo Squad</h1>
                        <p class="text-gray-400 text-sm mt-1">Funda un equipo y conviértete en el líder.</p>
                    </div>
                </div>

                <div class="bg-[#181a20] border border-gray-800 rounded-xl p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <div>
                            <label class="block text-sm font-bold text-white mb-2">Nombre del equipo</label>
                            <input 
                                v-model="form.squad_name" 
                                type="text" 
                                placeholder="Ej. Los Titanes del Código"
                                class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500"
                                required
                            >
                            <p v-if="form.errors.squad_name" class="text-red-500 text-xs mt-2">{{ form.errors.squad_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-white mb-2">Especialidad principal</label>
                            <select 
                                v-model="form.specialty"
                                class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500 cursor-pointer"
                                required
                            >
                                <option value="" disabled>Selecciona una especialidad</option>
                                <option value="Desarrollo Frontend">Desarrollo Frontend</option>
                                <option value="Desarrollo Backend">Desarrollo Backend</option>
                                <option value="Fullstack">Fullstack</option>
                                <option value="Diseño UI/UX">Diseño UI/UX</option>
                                <option value="Marketing Digital">Marketing Digital</option>
                            </select>
                            <p v-if="form.errors.specialty" class="text-red-500 text-xs mt-2">{{ form.errors.specialty }}</p>
                        </div>

                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="w-full bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white font-bold py-3 px-4 rounded-lg transition-colors mt-4"
                        >
                            {{ form.processing ? 'Creando...' : 'Crear Equipo' }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>