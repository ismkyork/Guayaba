<script setup>
import { useForm, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth.user;

const form = useForm({
    precio_clase: user.precio_clase || 0,
});

const submit = () => {
    form.put(route('profile.rates.update'), {
        preserveScroll: true,
        onSuccess: () => alert('Tarifa actualizada con éxito'),
    });
};
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-2xl font-black uppercase tracking-tight text-white border-b border-white/20 pb-4">Tarifas y Cobros</h2>
            <p class="mt-2 text-sm text-[#888]">Establece el valor base de tus servicios en la plataforma.</p>
        </header>

        <form @submit.prevent="submit" class="space-y-6">
            <div class="bg-black/50 p-6 border border-white/10 max-w-xl">
                
                <label class="block text-xs font-bold text-[#888] uppercase tracking-widest mb-3">
                    Tarifa Base (USD)
                </label>
                
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#888] font-bold">$</span>
                    <input 
                        v-model="form.precio_clase" 
                        type="number" 
                        step="0.01" 
                        class="w-full bg-black border border-white/20 text-white pl-10 pr-4 py-3 text-lg font-bold focus:border-white focus:ring-0 transition-colors" 
                        required
                    >
                </div>

                <p class="text-xs text-[#888] mt-4 leading-relaxed">
                    Este será el valor de referencia público utilizado para postulaciones, negociaciones y la generación de contratos inteligentes en Escrow.
                </p>
                
            </div>

            <div class="pt-6 border-t border-white/10 flex justify-end">
                <button 
                    type="submit" 
                    :disabled="form.processing" 
                    class="bg-white text-black px-8 py-3 uppercase font-bold tracking-widest text-sm hover:bg-gray-200 transition-all disabled:opacity-50"
                >
                    {{ form.processing ? 'Guardando...' : 'Actualizar Tarifa' }}
                </button>
            </div>
        </form>
    </section>
</template>