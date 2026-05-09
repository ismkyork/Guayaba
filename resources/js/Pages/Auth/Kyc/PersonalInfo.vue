<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    modelValue: Object
});

const emit = defineEmits(['update:modelValue', 'next', 'prev']);
const user = usePage().props.auth.user;

if (!props.modelValue.firstName) props.modelValue.firstName = user.name || '';
if (!props.modelValue.lastName) props.modelValue.lastName = user.last_name || '';

// --- FUNCIONES DE RESTRICCIÓN EN TIEMPO REAL ---

const handleYearInput = () => {
    let val = props.modelValue.dobYear.replace(/\D/g, ''); // Solo números
    const currentYear = new Date().getFullYear();
    
    // Solo validamos cuando ya escribió los 4 dígitos
    if (val.length === 4) {
        let yearInt = parseInt(val);
        
        // Si escribe un año mayor al actual, lo limitamos al año actual
        if (yearInt > currentYear) {
            val = currentYear.toString();
        } 
        // Si escribe un año menor a 1900, lo limitamos a 1900 por coherencia
        else if (yearInt < 1900) {
            val = '1900';
        }
    }
    
    props.modelValue.dobYear = val;
    handleDayInput(); // Reajusta el día por si es año bisiesto
};

const handleMonthInput = () => {
    let val = props.modelValue.dobMonth.replace(/\D/g, '');
    if (val !== '') {
        let m = parseInt(val);
        if (m > 12) val = '12'; // Límite de mes
        if (val === '00') val = '01'; // Evitar mes 0
    }
    props.modelValue.dobMonth = val;
    handleDayInput(); // Reajusta el día máximo según el nuevo mes
};

const handleDayInput = () => {
    let val = props.modelValue.dobDay.replace(/\D/g, '');
    if (val !== '') {
        let day = parseInt(val);
        let month = parseInt(props.modelValue.dobMonth) || 1;
        let year = parseInt(props.modelValue.dobYear) || new Date().getFullYear();
        
        // Calcula los días exactos del mes (ej. Febrero = 28 o 29, Enero = 31)
        let maxDays = new Date(year, month, 0).getDate();
        
        if (day > maxDays) val = maxDays.toString(); // Límite dinámico del día
        if (val === '00') val = '01'; // Evitar día 0
    }
    props.modelValue.dobDay = val;
};

// --- VALIDACIÓN FINAL (EDAD) ---

const isAgeValid = computed(() => {
    const { dobYear, dobMonth, dobDay } = props.modelValue;
    if (dobYear?.length !== 4 || !dobMonth || !dobDay) return null;

    const year = parseInt(dobYear);
    const month = parseInt(dobMonth);
    const day = parseInt(dobDay);

    const dob = new Date(year, month - 1, day);
    const today = new Date();
    
    if (dob > today) return false; // Fecha en el futuro

    // Verificamos que la fecha es real y JS no la mutó (ej. saltar de Feb 30 a Mar 2)
    if (dob.getFullYear() !== year || dob.getMonth() !== (month - 1) || dob.getDate() !== day) {
        return false;
    }

    let age = today.getFullYear() - dob.getFullYear();
    const monthDiff = today.getMonth() - dob.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
        age--;
    }

    return age >= 18;
});

const isValid = computed(() => {
    return isAgeValid.value === true && 
           props.modelValue.firstName.length > 0 && 
           props.modelValue.lastName.length > 0 &&
           props.modelValue.hasDni === true; // <-- ¡Esta es la regla mágica!
});
</script>

<template>
    <div class="animate-fade-in">
        
        
        <h1 class="text-3xl font-bold text-white mb-2">Información personal</h1>
        <p class="text-gray-400 text-sm mb-8">
            Confirma que la información a continuación coincide con tu documento de identidad.
        </p>

        <div class="border border-gray-700 rounded-lg p-5 bg-[#181a20] space-y-6">
            
            <div>
                <label class="block text-sm font-bold text-white mb-2">Nacionalidad</label>
                <div class="w-full bg-[#1e2329] border border-gray-700 text-gray-400 rounded-lg px-4 py-3 cursor-not-allowed flex items-center">
                    <span class="mr-3 text-lg">🇻🇪</span> 
                    <span>Venezuela</span>
                </div>
            </div>

            <div class="flex items-start">
                <input 
                    id="hasDni" 
                    v-model="modelValue.hasDni" 
                    type="checkbox" 
                    class="h-5 w-5 mt-0.5 rounded border-gray-500 bg-[#0b0e14] text-red-600 focus:ring-red-500"
                >
                <label for="hasDni" class="ml-3 block text-sm text-white cursor-pointer">
                    Tengo un documento de identidad emitido en Venezuela (Cédula de Identidad).
                </label>
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">Nombre</label>
                <input 
                    v-model="modelValue.firstName" 
                    type="text" 
                    readonly
                    class="w-full bg-[#1e2329] border border-gray-700 text-gray-400 rounded-lg px-4 py-3 cursor-not-allowed focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">Apellido(s)</label>
                <input 
                    v-model="modelValue.lastName" 
                    type="text" 
                    readonly
                    class="w-full bg-[#1e2329] border border-gray-700 text-gray-400 rounded-lg px-4 py-3 cursor-not-allowed focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">Fecha de nacimiento (Año/Mes/Día)</label>
                <div class="grid grid-cols-3 gap-3">
                    <input 
                        v-model="modelValue.dobYear" 
                        @input="handleYearInput"
                        type="text" 
                        placeholder="YYYY"
                        maxlength="4"
                        class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 text-center focus:outline-none focus:border-red-500"
                    >
                    <input 
                        v-model="modelValue.dobMonth" 
                        @input="handleMonthInput"
                        type="text" 
                        placeholder="MM"
                        maxlength="2"
                        class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 text-center focus:outline-none focus:border-red-500"
                    >
                    <input 
                        v-model="modelValue.dobDay" 
                        @input="handleDayInput"
                        type="text" 
                        placeholder="DD"
                        maxlength="2"
                        class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 text-center focus:outline-none focus:border-red-500"
                    >
                </div>
                
                <p v-if="isAgeValid === false" class="text-red-500 text-sm mt-2">
                    Debes ser mayor de 18 años para utilizar Guayaba.
                </p>
            </div>
        </div>

        <button 
            @click="$emit('next')"
            :disabled="!isValid"
            class="w-full mt-6 py-3 px-4 rounded-lg font-bold text-white transition-all duration-200"
            :class="isValid ? 'bg-red-600 hover:bg-red-700' : 'bg-[#1e2329] text-gray-500 cursor-not-allowed'"
        >
            Continuar
        </button>
    </div>
</template>