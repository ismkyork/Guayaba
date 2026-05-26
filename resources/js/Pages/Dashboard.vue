<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Resumen de tu cuenta
            </h2>
            
            <div class="flex gap-4">
                <Link 
                    :href="route('squads.index')" 
                    class="bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-colors text-sm"
                >
                    Mis Equipos
                </Link>

                <Link 
                    :href="route('squads.create')" 
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors text-sm"
                >
                    Crear Nuevo Squad
                </Link>
            </div>
        </div>

        </AuthenticatedLayout>
</template>