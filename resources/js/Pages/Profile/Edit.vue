<script setup>
import { ref } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const user = usePage().props.auth.user;
const activeTab = ref('info');
</script>

<template>
    <Head title="Perfil de Usuario" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-[#FAF8F6] text-slate-800 py-12 px-4 sm:px-6 lg:px-8 selection:bg-[#E85D75]/25 selection:text-slate-900">
            <div class="max-w-6xl mx-auto">
                
                <div class="mb-10 border-b-2 border-slate-200 pb-6">
                    <h2 class="text-3xl font-black uppercase tracking-tighter text-slate-900">Configuración</h2>
                    <p class="text-slate-600 mt-2 font-medium">Gestiona tu identidad y seguridad en la plataforma.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                    
                    <div class="md:col-span-4 lg:col-span-3">
                        <div class="flex flex-col gap-3 sticky top-24">
                            
                            <button @click="activeTab = 'info'" 
                                class="text-left px-5 py-3 font-bold uppercase tracking-widest text-sm transition-all border-2"
                                :class="activeTab === 'info' ? 'bg-[#E85D75] text-white border-[#E85D75] shadow-md shadow-[#E85D75]/30' : 'bg-white text-slate-600 border-slate-200 hover:border-[#E85D75]/50 hover:bg-rose-50'">
                                Info Personal
                            </button>

                            <button @click="activeTab = 'seguridad'" 
                                class="text-left px-5 py-3 font-bold uppercase tracking-widest text-sm transition-all border-2"
                                :class="activeTab === 'seguridad' ? 'bg-[#2D6A4F] text-white border-[#2D6A4F] shadow-md shadow-[#2D6A4F]/30' : 'bg-white text-slate-600 border-slate-200 hover:border-[#2D6A4F]/50 hover:bg-emerald-50'">
                                Seguridad
                            </button>
                            
                        </div>
                    </div>

                    <div class="md:col-span-8 lg:col-span-9">
                        <div class="bg-white border-2 border-slate-200 p-6 md:p-10 shadow-sm">
                            <transition mode="out-in" enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 translate-y-2" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-150 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                
                                <div v-if="activeTab === 'info'" key="info">
                                    <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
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
    </AuthenticatedLayout>
</template>