<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';

defineOptions({ layout: DashboardLayout });

const form = useForm({
    squad_name: '',
    specialty: '',
});

const submit = () => {
    form.post(route('squads.store'));
};
</script>

<template>
    <Head title="Crear Nuevo Squad | Developer" />

    <!-- Back button -->
    <div class="mb-4">
        <Link :href="route('squads.index')" class="inline-flex items-center text-slate-500 hover:text-[#2D6A4F] font-bold text-xs uppercase tracking-widest transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Volver a mis squads
        </Link>
    </div>

    <SectionTitle 
        title="Nuevo Squad" 
        subtitle="Funda un equipo y conviértete en el líder"
    />

    <div class="flex justify-center mt-8">
        <div class="bg-white border-2 border-slate-300 shadow-lg p-8 w-full max-w-[500px]">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Nombre -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider mb-2">Nombre del Equipo</label>
                    <input 
                        v-model="form.squad_name" 
                        type="text" 
                        placeholder="Ej. Los Titanes del Código"
                        class="w-full bg-white border-2 border-slate-200 text-slate-900 px-4 py-3 focus:outline-none focus:border-[#E85D75] transition-colors placeholder:text-slate-400 text-base"
                        required
                    >
                    <p v-if="form.errors.squad_name" class="text-rose-500 text-sm mt-1 font-bold">{{ form.errors.squad_name }}</p>
                </div>

                <!-- Especialidad -->
                <div class="relative">
                    <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider mb-2">Especialidad Principal</label>
                    <select 
                        v-model="form.specialty"
                        class="w-full bg-white border-2 border-slate-200 text-slate-900 px-4 py-3 focus:outline-none focus:border-[#E85D75] transition-colors text-base appearance-none cursor-pointer pr-10"
                        required
                    >
                        <option value="" disabled>Selecciona una especialidad</option>
                        <option value="Desarrollo Frontend">Desarrollo Frontend</option>
                        <option value="Desarrollo Backend">Desarrollo Backend</option>
                        <option value="Fullstack">Fullstack</option>
                        <option value="Diseño UI/UX">Diseño UI/UX</option>
                        <option value="Marketing Digital">Marketing Digital</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 top-7 flex items-center px-4 text-slate-400">
                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                    <p v-if="form.errors.specialty" class="text-rose-500 text-sm mt-1 font-bold">{{ form.errors.specialty }}</p>
                </div>

                <!-- Botón de acción -->
                <ActionButton 
                    type="submit"
                    :label="form.processing ? 'Creando Squad...' : 'Crear Equipo'"
                    color="green"
                    size="lg"
                    class="w-full mt-4"
                    :loading="form.processing"
                    :disabled="form.processing"
                />
            </form>
        </div>
    </div>
</template>