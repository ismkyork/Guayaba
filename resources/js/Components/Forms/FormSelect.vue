<script setup>
defineProps({
    modelValue: [String, Number],
    label: String,
    id: { type: String, required: true },
    options: {
        type: Array,
        required: true // Formato esperado: [{ value: 2, label: 'Empresa' }]
    },
    error: String,
    required: Boolean,
    disabled: Boolean
});

defineEmits(['update:modelValue', 'change']);
</script>

<template>
    <div class="w-full">
        <label v-if="label" :for="id" class="guayaba-label">{{ label }}</label>
        
        <div class="relative">
            <select 
                :id="id"
                :value="modelValue"
                @change="$emit('update:modelValue', $event.target.value); $emit('change', $event)"
                :required="required"
                :disabled="disabled"
                class="guayaba-select transition-colors w-full"
                :class="{
                    'border-[#E85D75] focus:border-[#E85D75]': error,
                    'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed': disabled
                }"
            >
                <option v-for="opt in options" :key="opt.value" :value="opt.value">
                    {{ opt.label }}
                </option>
            </select>
            
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>

        <div v-if="error" class="guayaba-error mt-1">{{ error }}</div>
    </div>
</template>