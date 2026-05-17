<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, usePage, Link } from '@inertiajs/vue3'; // <-- Agregamos Link aquí y eliminamos KycForm
import { computed } from 'vue';

const user = computed(() => usePage().props.auth.user);
defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
    <Head title="Profile" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Perfil de Usuario</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- SECCIÓN DE VERIFICACIÓN KYC -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <section class="max-w-xl">
                        
                        <!-- ESTADO: APROBADO -->
                        <div v-if="user.kyc_status === 'approved'">
                            <h2 class="text-lg font-medium text-gray-900">Verificación de Identidad</h2>
                            <div class="mt-4 p-4 bg-green-50 rounded-md border border-green-200">
                                <p class="text-green-700 font-semibold">
                                    <i class="fa-solid fa-shield-check"></i> Tu cuenta está verificada.
                                </p>
                            </div>
                        </div>
                        
                        <!-- ESTADO: PENDIENTE -->
                        <div v-else-if="user.kyc_status === 'pending'">
                            <h2 class="text-lg font-medium text-gray-900">Verificación de Identidad</h2>
                            <div class="mt-4 p-4 bg-yellow-50 rounded-md border border-yellow-200">
                                <p class="text-yellow-700 font-semibold">
                                    <i class="fa-solid fa-clock"></i> Tus documentos están en revisión.
                                </p>
                            </div>
                        </div>
                        
                        <!-- ESTADO: NO VERIFICADO (Muestra el botón) -->
                        <div v-else>
                            <h2 class="text-lg font-medium text-gray-900">Verificación de Identidad</h2>
                            <p class="mt-1 text-sm text-gray-600 mb-6">
                                Es necesario completar este paso para poder acceder a todas las funciones de tu cuenta.
                            </p>
                            
                            <!-- BOTÓN DE REDIRECCIÓN -->
                            <Link 
                                :href="route('kyc.verify')" 
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                Verificar ahora
                            </Link>

                        </div>

                    </section>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>