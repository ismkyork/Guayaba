<script setup>
import { usePasswordToggle } from '@/Composables/usePasswordToggle';

defineProps({
    modelValue: String,
    label: { type: String, default: 'Contraseña' },
    id: { type: String, default: 'password' },
    placeholder: { type: String, default: '••••••••' },
    error: String,
    required: { type: Boolean, default: true },
    maxlength: { type: [String, Number], default: 16 }
});

defineEmits(['update:modelValue']);

// El componente se auto-gestiona su propio ojito privado:
const { showPassword, inputType, togglePassword } = usePasswordToggle();
</script>

<template>
    <div class="w-full">
        
        <div class="flex justify-between items-end mb-1" v-if="label || $slots.topRight">
            <label :for="id" class="guayaba-label !mb-0">{{ label }}</label>
            <slot name="topRight" />
        </div>

        <div class="relative w-full">
            <input 
                :id="id"
                :type="inputType"
                :value="modelValue"
                @input="$emit('update:modelValue', $event.target.value)"
                :required="required"
                :maxlength="maxlength"
                :placeholder="placeholder"
                class="guayaba-input !pr-12 tracking-widest transition-colors w-full"
                :class="{ 'border-[#E85D75] focus:border-[#E85D75]': error }"
            >
            
            <button 
                type="button" 
                @click="togglePassword"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none transition-colors"
            >
                <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>

            <slot name="innerRight" />
        </div>

        <div v-if="error" class="guayaba-error mt-1">{{ error }}</div>
        
        <slot name="bottom" />
    </div>
</template>