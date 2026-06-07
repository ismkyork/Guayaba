<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
// Usamos el layout moderno con el sidebar
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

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

    <div class="mb-8 border-l-4 border-green-500 pl-4 flex items-center gap-4">
        <Link :href="route('dev.dashboard')" class="text-gray-400 hover:text-green-500 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </Link>
        <div>
            <h1 class="text-white font-black text-4xl tracking-tighter">NUEVO SQUAD</h1>
            <p class="text-gray-500 font-mono mt-2">FUNDA UN EQUIPO Y CONVIERTETE EN EL LIDER</p>
        </div>
    </div>

    <div class="flex justify-center items-start mt-12">
        <div class="guayaba-card relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-bl from-green-500/20 to-transparent"></div>
            
            <div class="guayaba-logo-box">
                S
            </div>
            
            <h2 class="guayaba-title text-xl mb-6 text-slate-800">CONFIGURACION</h2>
            
            <form @submit.prevent="submit" class="w-full space-y-5">
                
                <div>
                    <label class="guayaba-label text-slate-700">NOMBRE DEL EQUIPO</label>
                    <input 
                        v-model="form.squad_name" 
                        type="text" 
                        placeholder="Ej. Los Titanes del Código"
                        class="guayaba-input w-full"
                        required
                    >
                    <span v-if="form.errors.squad_name" class="guayaba-error">{{ form.errors.squad_name }}</span>
                </div>

                <div class="relative">
                    <label class="guayaba-label text-slate-700">ESPECIALIDAD PRINCIPAL</label>
                    <select 
                        v-model="form.specialty"
                        class="guayaba-select w-full"
                        required
                    >
                        <option value="" disabled>Selecciona una especialidad</option>
                        <option value="Desarrollo Frontend">Desarrollo Frontend</option>
                        <option value="Desarrollo Backend">Desarrollo Backend</option>
                        <option value="Fullstack">Fullstack</option>
                        <option value="Diseño UI/UX">Diseño UI/UX</option>
                        <option value="Marketing Digital">Marketing Digital</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 top-7 flex items-center px-4 text-slate-500">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                    <span v-if="form.errors.specialty" class="guayaba-error">{{ form.errors.specialty }}</span>
                </div>

                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="guayaba-btn-primary mt-6 !bg-green-500 !border-green-500 !text-black hover:!bg-green-400 !shadow-green-500/20"
                >
                    {{ form.processing ? 'CREANDO SQUAD...' : 'CREAR EQUIPO' }}
                </button>
            </form>
        </div>
    </div>
</template>

<style scoped>
/* Aprovechamos las clases que pasaste, pero forzamos unos pequeños overrides para que cuadren en este entorno */
.guayaba-card {
    @apply w-full max-w-[500px] bg-white border-2 border-slate-200 p-8 flex flex-col items-center;
}
.guayaba-logo-box {
    @apply w-12 h-12 bg-gradient-to-br from-[#E85D75] to-[#2D6A4F] flex items-center justify-center text-white font-black text-xl mb-6 shadow-sm;
}
.guayaba-title {
    @apply font-black text-slate-900 tracking-tight text-center uppercase;
}
.guayaba-label {
    @apply block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2;
}
.guayaba-input {
    @apply w-full bg-white border-2 border-slate-300 text-slate-800 px-4 py-3 font-mono text-sm focus:border-green-500 focus:outline-none transition-colors placeholder:text-slate-400;
}
.guayaba-select {
    @apply guayaba-input appearance-none cursor-pointer pr-10;
}
.guayaba-btn-primary {
    @apply w-full py-3.5 px-8 uppercase font-bold tracking-widest text-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed flex justify-center items-center;
}
.guayaba-error {
    @apply text-red-500 font-mono text-xs mt-1 block;
}
</style>