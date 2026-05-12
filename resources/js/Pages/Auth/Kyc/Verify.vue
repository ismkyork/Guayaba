<script setup>
import { ref } from 'vue';
import { Head, usePage, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PersonalInfo from './PersonalInfo.vue'; 
import AddressInfo from './AddressInfo.vue';
import DocumentVerification from './DocumentVerification.vue';
import UploadDocuments from './UploadDocuments.vue';
import PendingVerification from './PendingVerification.vue';

const user = usePage().props.auth.user;
const currentStep = ref(1);

// Usamos useForm para habilitar el envío automático de datos e imágenes a Laravel
const form = useForm({
    // Variables visuales (no se envían directamente, se usan para lógica o cálculo)
    country: 'Venezuela',
    termsAccepted: false,
    hasDni: true,
    firstName: user.name || '',
    lastName: user.last_name || '',
    dobYear: '',
    dobMonth: '',
    dobDay: '',

    // Variables EXACTAS para tu base de datos (KycProfile)
    birth_date: '',
    domicile: '',
    city: '',
    postal_code: '',
    document_type: 'Cédula de Identidad (V)', // <-- CORRECCIÓN: Debe coincidir con tu ENUM de MySQL
    document_number: '', // <-- CORRECCIÓN: Lo dejamos vacío desde el inicio
    document_file: null,         // Archivo de la cédula
    face_photo: null             // Archivo de la selfie
});

const nextStep = () => currentStep.value++;
const prevStep = () => currentStep.value--;

// Función que empaqueta y envía los datos al backend
const submitKyc = () => {
    // 1. Armamos la fecha protegiendo las variables con String()
    form.birth_date = `${form.dobYear}-${String(form.dobMonth).padStart(2, '0')}-${String(form.dobDay).padStart(2, '0')}`;
    
    // 2. Enviamos la petición POST
    form.post(route('kyc.store'), {
        preserveScroll: true,
        preserveState: true, // <-- CORRECCIÓN: ¡ESTO ES VITAL PARA QUE AVANCE AL PASO 6!
        onSuccess: () => {
            // Si todo sale perfecto, pasamos al reloj de arena
            currentStep.value = 6; 
        },
        onError: (errors) => {
            // Esto mostrará en pantalla exactamente qué campo falló
            alert("Laravel rechazó estos campos:\n\n" + JSON.stringify(errors, null, 2));
        }
    });
};
</script>

<template>
    <Head title="Verificación de Cuenta" />

    <AuthenticatedLayout>
        <div class="py-12 bg-[#0b0e14] min-h-screen flex justify-center items-start pt-20">
            <div class="max-w-md w-full px-6">
                
                <div v-if="currentStep < 6" class="mb-8">
                    <div class="flex items-center justify-between mb-4 h-6">
                        
                        <button 
                            v-if="currentStep > 1" 
                            @click="prevStep" 
                            class="text-gray-400 hover:text-white flex items-center transition-colors text-sm font-medium"
                        >
                            <i class="fa-solid fa-arrow-left mr-2"></i> Atrás
                        </button>
                        <div v-else></div> <Link 
                            :href="route('dashboard')"
                            class="text-gray-500 hover:text-red-500 transition-colors text-sm font-medium flex items-center"
                        >
                            Salir <i class="fa-solid fa-xmark ml-2 text-lg"></i>
                        </Link>
                    </div>
                    
                    <div class="w-full bg-[#1e2329] h-1.5 rounded-full overflow-hidden">
                        <div 
                            class="bg-red-600 h-full rounded-full transition-all duration-500 ease-out"
                            :style="{ width: (currentStep / 6) * 100 + '%' }"
                        ></div>
                    </div>
                </div>

                <div v-if="currentStep === 1" class="animate-fade-in">
                    <h1 class="text-3xl font-bold text-white mb-8">Verifiquemos tu cuenta</h1>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Lugar de residencia</label>
                        <div class="w-full bg-[#1e2329] border border-gray-700 text-gray-400 rounded-lg px-4 py-3 cursor-not-allowed flex items-center">
                            <span class="mr-3 text-lg">🇻🇪</span> 
                            <span>Venezuela</span>
                        </div>
                    </div>

                    <div class="bg-[#1e2329] rounded-xl p-5 mb-8">
                        <p class="text-gray-300 text-sm mb-4">Deberás completar los siguientes pasos:</p>
                        <ul class="space-y-3">
                            <li class="flex items-start text-gray-300 text-sm"><span class="mr-2 mt-1 text-gray-500 text-[10px]">♦</span>Facilita información básica</li>
                            <li class="flex items-start text-gray-300 text-sm"><span class="mr-2 mt-1 text-gray-500 text-[10px]">♦</span>Haz una fotografía de tu documento de identidad</li>
                            <li class="flex items-start text-gray-300 text-sm"><span class="mr-2 mt-1 text-gray-500 text-[10px]">♦</span>Graba un vídeo de verificación de tus datos biométricos</li>
                            <li class="flex items-start text-gray-300 text-sm"><span class="mr-2 mt-1 text-gray-500 text-[10px]">♦</span>Responde las preguntas adicionales</li>
                        </ul>
                    </div>

                    <div class="flex items-center border border-gray-700 rounded-lg p-4 mb-6 bg-[#181a20]">
                        <input 
                            id="terms" 
                            v-model="form.termsAccepted" 
                            type="checkbox" 
                            class="h-5 w-5 rounded border-gray-500 bg-[#0b0e14] text-red-600 focus:ring-red-500 focus:ring-offset-[#181a20]"
                        >
                        <label for="terms" class="ml-3 block text-sm text-gray-300 cursor-pointer">
                            He leído y acepto los <span class="text-red-500 hover:underline">Términos de uso de Venezuela de Guayaba.</span>
                        </label>
                    </div>

                    <button 
                        @click="nextStep"
                        :disabled="!form.termsAccepted"
                        class="w-full py-3 px-4 rounded-lg font-bold text-white transition-all duration-200"
                        :class="form.termsAccepted ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-600 cursor-not-allowed opacity-50'"
                    >
                        Continuar
                    </button>
                </div>

                <PersonalInfo v-if="currentStep === 2" v-model="form" @next="nextStep" />

                <AddressInfo v-if="currentStep === 3" v-model="form" @next="nextStep" />

                <DocumentVerification v-if="currentStep === 4" @next="nextStep" />

                <UploadDocuments v-if="currentStep === 5" v-model="form" @next="submitKyc" />

                <PendingVerification v-if="currentStep === 6" />

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
.animate-fade-in { animation: fadeIn 0.3s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>