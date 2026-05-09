<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: Object
});

const emit = defineEmits(['update:modelValue', 'next', 'prev']);

// Limpia el campo de la ciudad permitiendo solo letras, tildes, la "ñ" y espacios
const handleCityInput = () => {
    props.modelValue.city = props.modelValue.city.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
};

// Limpia el código postal permitiendo estrictamente solo números
const handlePostalCodeInput = () => {
    props.modelValue.postalCode = props.modelValue.postalCode.replace(/\D/g, '');
};

// Validación reforzada para activar el botón
const isValid = computed(() => {
    const address = props.modelValue.address?.trim() || '';
    const city = props.modelValue.city?.trim() || '';
    const postalCode = props.modelValue.postalCode?.trim() || '';

    const isAddressValid = address.length >= 5; 
    const isCityValid = city.length >= 3;       
    
    // VALIDACIÓN IPOSTEL: Si decide ponerlo, debe tener 4 dígitos y estar entre 1000 y 8999
    const isPostalCodeValid = postalCode.length === 0 || 
        (postalCode.length === 4 && parseInt(postalCode) >= 1000 && parseInt(postalCode) <= 8999);

    return isAddressValid && isCityValid && isPostalCodeValid;
});
</script>

<template>
    <div class="animate-fade-in">
        <!-- Botón de retroceso -->
        
        <h1 class="text-3xl font-bold text-white mb-8">Domicilio</h1>

        <div class="border border-gray-700 rounded-lg p-5 bg-[#181a20] space-y-6">
            
            <!-- Domicilio -->
            <div>
                <label class="block text-sm font-bold text-white mb-2">Domicilio</label>
                <input 
                    v-model="modelValue.address" 
                    type="text" 
                    placeholder="Ej. Urb. La Castellana, Av. Principal"
                    class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500"
                >
            </div>

            <!-- Ciudad -->
            <div>
                <label class="block text-sm font-bold text-white mb-2">Ciudad</label>
                <input 
                    v-model="modelValue.city" 
                    @input="handleCityInput"
                    type="text" 
                    placeholder="Ej. Caracas"
                    class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500"
                >
            </div>

            <!-- Código Postal (Opcional) -->
            <div>
                <label class="block text-sm font-bold text-white mb-2">Código postal (opcional)</label>
                <input 
                    v-model="modelValue.postalCode" 
                    @input="handlePostalCodeInput"
                    type="text" 
                    placeholder="Ej. 1060"
                    maxlength="4"
                    class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500"
                >
            </div>
        </div>

        <!-- País bloqueado -->
        <div class="mt-6">
            <label class="block text-sm font-bold text-white mb-2">País/región</label>
            <div class="w-full bg-[#1e2329] border border-gray-700 text-gray-400 rounded-lg px-4 py-3 cursor-not-allowed flex items-center">
                <span class="mr-3 text-lg">🇻🇪</span> 
                <span>Venezuela</span>
            </div>
        </div>

        <p class="text-gray-400 text-sm mt-6 mb-6">
            Al continuar, confirmas que los datos personales extraídos anteriormente son correctos.
        </p>

        <!-- Botón Continuar -->
        <button 
            @click="$emit('next')"
            :disabled="!isValid"
            class="w-full py-3 px-4 rounded-lg font-bold text-white transition-all duration-200"
            :class="isValid ? 'bg-red-600 hover:bg-red-700' : 'bg-[#1e2329] text-gray-500 cursor-not-allowed'"
        >
            Continuar
        </button>
    </div>
</template>