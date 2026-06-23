<script setup>
import { ref, computed } from 'vue';
import { Head, usePage, router, Link } from '@inertiajs/vue3'; 
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdateStackForm from './Partials/UpdateStackForm.vue';

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const user = usePage().props.auth.user;

const params = new URLSearchParams(window.location.search);
const activeTab = ref(params.get('tab') || 'info');

const exitUrl = computed(() => {
    const role = user.role;
    const roleId = user.role_id; // Cruzamos con tu BDD (1: Admin, 2: Cliente, 3: Dev)

    if (role === 'admin' || roleId === 1) {
        return route('admin.dashboard');
    }

    if (role === 'squad_member' || roleId === 3) {
        // Ziggy transformará esto automáticamente en "http://guayaba.test/developer/dashboard"
        return route('dev.dashboard'); 
    }

    if (role === 'client' || roleId === 2) {
        return route('client.dashboard');
    }

    return route('dashboard');
});
</script>

<template>
    <Head title="Perfil de Usuario" />

    <div class="min-h-screen bg-[#FAF8F6] text-slate-800 py-12 px-4 sm:px-6 lg:px-8 selection:bg-[#E85D75]/25 selection:text-slate-900">
        <div class="max-w-6xl mx-auto">
            
            <div class="mb-6">
                <Link :href="exitUrl" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-[#E85D75] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Salir de Configuración
                </Link>
            </div>
            
            <div class="mb-10 border-b-2 border-slate-200 pb-6">
                <h2 class="text-3xl font-black uppercase tracking-tighter text-slate-900">Configuración</h2>
                <p class="text-slate-600 mt-2 font-medium">Gestiona tu identidad y seguridad en la plataforma.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="flex flex-col gap-3 sticky top-24">
                        
                        <Link 
                            :href="route('profile.edit', { tab: 'info' })"
                            :preserve-state="true"
                            :preserve-scroll="true"
                            @click="activeTab = 'info'" 
                            class="text-left px-5 py-3 font-bold uppercase tracking-widest text-sm transition-all border-2 block"
                            :class="activeTab === 'info' ? 'bg-[#E85D75] text-white border-[#E85D75] shadow-md shadow-[#E85D75]/30' : 'bg-white text-slate-600 border-slate-200 hover:border-[#E85D75]/50 hover:bg-rose-50'"
                        >
                            Información Personal
                        </Link>

                        <Link 
                            :href="route('profile.edit', { tab: 'stack' })"
                            :preserve-state="true"
                            :preserve-scroll="true"
                            @click="activeTab = 'stack'" 
                            class="text-left px-5 py-3 font-bold uppercase tracking-widest text-sm transition-all border-2 block"
                            :class="activeTab === 'stack' ? 'bg-[#3F37C9] text-white border-[#3F37C9] shadow-md shadow-[#3F37C9]/30' : 'bg-white text-slate-600 border-slate-200 hover:border-[#3F37C9]/50 hover:bg-indigo-50'"
                        >
                            Perfil Profesional
                        </Link>

                        <Link 
                            :href="route('profile.edit', { tab: 'seguridad' })"
                            :preserve-state="true"
                            :preserve-scroll="true"
                            @click="activeTab = 'seguridad'" 
                            class="text-left px-5 py-3 font-bold uppercase tracking-widest text-sm transition-all border-2 block"
                            :class="activeTab === 'seguridad' ? 'bg-[#2D6A4F] text-white border-[#2D6A4F] shadow-md shadow-[#2D6A4F]/30' : 'bg-white text-slate-600 border-slate-200 hover:border-[#2D6A4F]/50 hover:bg-emerald-50'"
                        >
                            Seguridad
                        </Link>
                        
                    </div>
                </div>

                <div class="md:col-span-8 lg:col-span-9">
                    <div class="bg-white border-2 border-slate-200 p-6 md:p-10 shadow-sm">
                        <transition mode="out-in" enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 translate-y-2" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-150 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            
                            <div v-if="activeTab === 'info'" key="info">
                                <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
                            </div>

                            <div v-else-if="activeTab === 'stack'" key="stack">
                                <UpdateStackForm />
                            </div>

                            <div v-else-if="activeTab === 'seguridad'" key="seguridad" class="space-y-10">
                                <UpdatePasswordForm />
                                <hr class="border-slate-200">
                                <DeleteUserForm />
                            </div>

                        </transition>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>