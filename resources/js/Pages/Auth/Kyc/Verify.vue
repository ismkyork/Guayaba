<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, usePage, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DiditSdk from '@didit-protocol/sdk-web';
import axios from 'axios';

const user = usePage().props.auth.user;
const errorMsg = ref('');
const isLoading = ref(true);

let diditInstance = null;

onMounted(async () => {
    try {
        const response = await axios.post(route('didit.session'));
        const sessionId = response.data.session_id;

        if (sessionId) {
        const response = await axios.post(route('didit.session'));
        const diditUrl = response.data.url; // Ahora tomamos la url segura directo del backend

        if (diditUrl) {
            diditInstance = DiditSdk.shared;
            
            diditInstance.onComplete = (result) => {
                console.log('Verification result:', result);
                // Redirigir al usuario a su panel principal tras terminar
                window.location.href = '/dashboard';
            };

            diditInstance.startVerification({
                url: diditUrl, // Le pasamos la url limpia
                configuration: {
                    embedContainerId: 'didit-container'
                }
            });
        } else {
            errorMsg.value = "No se pudo obtener la sesión de Didit.";
        }
        } else {
            errorMsg.value = "No se pudo obtener la sesión de Didit.";
        }
    } catch (error) {
        console.error("Error iniciando Didit:", error);
        errorMsg.value = "Error conectando con los servicios de verificación.";
    } finally {
        isLoading.value = false;
    }
});

onUnmounted(() => {
    if (diditInstance) {
        diditInstance.destroy();
    }
});

</script>

<template>
    <Head title="Verificación de Cuenta" />

    <AuthenticatedLayout>
        <div class="py-12 bg-[#0b0e14] min-h-screen flex justify-center items-start pt-20">
            <div class="max-w-md w-full px-6">
                
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4 h-6">
                        <div></div>
                        <Link
                            :href="route('dashboard')"
                            class="text-gray-500 hover:text-red-500 transition-colors text-sm font-medium flex items-center"
                        >
                            Salir <i class="fa-solid fa-xmark ml-2 text-lg"></i>
                        </Link>
                    </div>
                </div>

                <div class="animate-fade-in">
                    <h1 class="text-3xl font-bold text-white mb-8">Verificación de Identidad</h1>
                    <p class="text-gray-400 mb-6">Por favor, completa el proceso de verificación usando la plataforma segura Didit.</p>

                    <div v-if="isLoading" class="text-white text-center py-4">
                         <i class="fa-solid fa-spinner fa-spin mr-2"></i> Cargando plataforma de verificación...
                    </div>

                    <div v-else-if="errorMsg" class="bg-red-900 border border-red-700 text-white px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ errorMsg }}</span>
                    </div>

                    <div id="didit-container" class="bg-white rounded-lg p-2 min-h-[400px]">
                        <!-- Didit iframe will be mounted here -->
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
.animate-fade-in { animation: fadeIn 0.3s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
