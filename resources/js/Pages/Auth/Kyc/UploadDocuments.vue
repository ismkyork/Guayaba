<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: Object
});

const emit = defineEmits(['update:modelValue', 'next', 'prev']);

// Funciones para atrapar los archivos cuando el usuario los selecciona
const handleDocumentUpload = (event) => {
    const file = event.target.files[0];
    if (file) props.modelValue.document_file = file;
};

const handleFaceUpload = (event) => {
    const file = event.target.files[0];
    if (file) props.modelValue.face_photo = file;
};

// El botón solo se activa si ambos archivos han sido cargados
const isValid = computed(() => {
    return props.modelValue.document_file !== null && props.modelValue.face_photo !== null;
});
</script>

<template>
    <div class="animate-fade-in">
        
        
        <h1 class="text-3xl font-bold text-white mb-2">Carga de documentos</h1>
        <p class="text-gray-400 text-sm mb-8">
            Sube fotos claras y legibles para evitar retrasos en tu verificación.
        </p>

        <div class="space-y-6">
            
            <div class="border-2 border-dashed border-gray-700 rounded-xl p-6 bg-[#181a20] text-center hover:border-red-500 transition-colors">
                <h3 class="text-white font-bold mb-2">1. Cédula de Identidad</h3>
                <p class="text-gray-400 text-xs mb-4">Sube una foto de la parte frontal de tu documento.</p>
                
                <input 
                    type="file" 
                    id="document_file" 
                    accept="image/*" 
                    class="hidden" 
                    @change="handleDocumentUpload"
                >
                <label 
                    for="document_file" 
                    class="inline-block bg-[#1e2329] text-white px-6 py-2 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors text-sm"
                >
                    <i class="fa-solid fa-upload mr-2"></i> Seleccionar archivo
                </label>
                
                <div v-if="modelValue.document_file" class="mt-3 text-green-500 text-sm font-medium">
                    <i class="fa-solid fa-check-circle mr-1"></i> {{ modelValue.document_file.name }}
                </div>
            </div>

            <div class="border-2 border-dashed border-gray-700 rounded-xl p-6 bg-[#181a20] text-center hover:border-red-500 transition-colors">
                <h3 class="text-white font-bold mb-2">2. Foto de tu rostro (Selfie)</h3>
                <p class="text-gray-400 text-xs mb-4">Asegúrate de tener buena iluminación y no usar lentes.</p>
                
                <input 
                    type="file" 
                    id="face_photo" 
                    accept="image/*" 
                    class="hidden" 
                    @change="handleFaceUpload"
                >
                <label 
                    for="face_photo" 
                    class="inline-block bg-[#1e2329] text-white px-6 py-2 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors text-sm"
                >
                    <i class="fa-solid fa-camera mr-2"></i> Tomar / Subir foto
                </label>

                <div v-if="modelValue.face_photo" class="mt-3 text-green-500 text-sm font-medium">
                    <i class="fa-solid fa-check-circle mr-1"></i> {{ modelValue.face_photo.name }}
                </div>
            </div>

        </div>

        <button 
            @click="$emit('next')"
            :disabled="!isValid"
            class="w-full mt-8 py-3 px-4 rounded-lg font-bold text-white transition-all duration-200"
            :class="isValid ? 'bg-red-600 hover:bg-red-700' : 'bg-[#1e2329] text-gray-500 cursor-not-allowed'"
        >
            Subir y finalizar
        </button>
    </div>
</template>