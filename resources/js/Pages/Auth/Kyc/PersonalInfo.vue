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

if (props.modelValue.document_number === '00000000') props.modelValue.document_number = '';

// CAMBIO 1: El valor por defecto ahora es la llave limpia
if (!props.modelValue.document_type || props.modelValue.document_type === 'Cédula de Identidad (V)') {
    props.modelValue.document_type = 'cedula_v';
}

// --- FUNCIONES DE RESTRICCIÓN EN TIEMPO REAL ---

const handleDocumentTypeChange = () => {
    props.modelValue.document_number = '';
};

// CAMBIO 2: Actualizamos la condición para usar 'passport'
const handleDocumentNumberInput = () => {
    let val = props.modelValue.document_number.replace(/\D/g, ''); 
    const type = props.modelValue.document_type;

    if (type === 'passport') {
        val = val.slice(0, 9); // Pasaporte: Máximo 9 dígitos
    } else {
        val = val.slice(0, 8); // Cédulas y Licencia: Máximo 8 dígitos
    }

    props.modelValue.document_number = val;
};

const handleYearInput = () => {
    let val = props.modelValue.dobYear.replace(/\D/g, ''); 
    const currentYear = new Date().getFullYear();
    
    if (val.length === 4) {
        let yearInt = parseInt(val);
        if (yearInt > currentYear) val = currentYear.toString();
        else if (yearInt < 1900) val = '1900';
    }
    
    props.modelValue.dobYear = val;
    handleDayInput(); 
};

const handleMonthInput = () => {
    let val = props.modelValue.dobMonth.replace(/\D/g, '');
    if (val !== '') {
        let m = parseInt(val);
        if (m > 12) val = '12'; 
        if (val === '00') val = '01'; 
    }
    props.modelValue.dobMonth = val;
    handleDayInput(); 
};

const handleDayInput = () => {
    let val = props.modelValue.dobDay.replace(/\D/g, '');
    if (val !== '') {
        let day = parseInt(val);
        let month = parseInt(props.modelValue.dobMonth) || 1;
        let year = parseInt(props.modelValue.dobYear) || new Date().getFullYear();
        let maxDays = new Date(year, month, 0).getDate();
        
        if (day > maxDays) val = maxDays.toString(); 
        if (val === '00') val = '01'; 
    }
    props.modelValue.dobDay = val;
};

// --- VALIDACIÓN FINAL ---

const isAgeValid = computed(() => {
    const { dobYear, dobMonth, dobDay } = props.modelValue;
    if (dobYear?.length !== 4 || !dobMonth || !dobDay) return null;

    const year = parseInt(dobYear);
    const month = parseInt(dobMonth);
    const day = parseInt(dobDay);

    const dob = new Date(year, month - 1, day);
    const today = new Date();
    
    if (dob > today) return false; 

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

// CAMBIO 3: Actualizamos la condición de validación visual
const isDocumentValid = computed(() => {
    const docNum = props.modelValue.document_number;
    const type = props.modelValue.document_type;

    if (!docNum) return false;

    if (type === 'passport') {
        return docNum.length === 9; // Pasaporte: ESTRICTAMENTE 9 dígitos
    } else {
        return docNum.length >= 6 && docNum.length <= 8; // Cédulas y Licencia: 6 a 8 dígitos
    }
});

const isValid = computed(() => {
    return isAgeValid.value === true && 
           props.modelValue.firstName.length > 0 && 
           props.modelValue.lastName.length > 0 &&
           isDocumentValid.value === true;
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

            <div>
                <label class="block text-sm font-bold text-white mb-2">Tipo de documento</label>
                <!-- CAMBIO 4: Modificamos el atributo 'value' de cada option -->
                <select 
                    v-model="modelValue.document_type"
                    @change="handleDocumentTypeChange"
                    class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500 cursor-pointer"
                >
                    <option value="cedula_v">Cédula de Identidad (V)</option>
                    <option value="cedula_e">Cédula de Identidad (E)</option>
                    <option value="passport">Pasaporte</option>
                    <option value="license">Licencia de Conducir</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">Número de documento</label>
                <input 
                    v-model="modelValue.document_number" 
                    @input="handleDocumentNumberInput"
                    type="text" 
                    placeholder="Ej. 12345678"
                    class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500"
                >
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