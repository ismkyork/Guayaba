<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <Head title="Verificar Correo | Guayaba" />

    <div class="guayaba-layout">
        
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute top-1/4 -left-20 w-[400px] h-[400px] bg-[#E85D75]/20 blur-[100px] rounded-full" />
            <div class="absolute bottom-1/4 -right-20 w-[400px] h-[400px] bg-[#2D6A4F]/15 blur-[100px] rounded-full" />
        </div>

        <div class="guayaba-card">
            
            <div class="guayaba-logo-box">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>

            <h2 class="guayaba-title">Verifica tu correo</h2>
            
            <p class="guayaba-subtitle">
                ¡Gracias por registrarte! Antes de comenzar, ¿podrías verificar tu dirección de correo electrónico haciendo clic en el enlace que te acabamos de enviar? Si no lo recibiste, con gusto te enviaremos otro.
            </p>

            <div 
                v-if="verificationLinkSent" 
                class="mb-6 w-full text-sm font-bold text-[#2D6A4F] bg-emerald-50 border-2 border-emerald-200 px-4 py-3 text-center"
            >
                Se ha enviado un nuevo enlace de verificación a tu correo.
            </div>

            <form @submit.prevent="submit" class="w-full flex flex-col items-center">
                
                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="guayaba-btn-primary"
                >
                    {{ form.processing ? 'Enviando...' : 'Reenviar Enlace' }}
                </button>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="mt-6 text-xs font-bold text-slate-400 hover:text-[#E85D75] uppercase tracking-widest transition-colors focus:outline-none"
                >
                    Cerrar Sesión
                </Link>

            </form>
        </div>
    </div>
</template>