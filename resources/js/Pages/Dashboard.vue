<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
// Aquí agregamos 'Link' en la importación de Inertia
import { Head, Link } from '@inertiajs/vue3'; 
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div v-if="!$page.props.auth.user.kyc_status || $page.props.auth.user.kyc_status === 'rejected'" class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Verifica tu identidad</h3>
                            <p class="text-gray-600 text-sm mt-1">Es necesario completar este paso para poder acceder a todas las funciones de Guayaba.</p>
                        </div>
                    <Link 
                        :href="route('kyc.verify')" 
                        class="ml-4 inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md font-bold hover:bg-red-700 transition whitespace-nowrap"
                    >
                        Verificar ahora
                    </Link>
                        
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        ¡Bienvenido a Guayaba! Aquí verás tus Squads y Proyectos.
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>