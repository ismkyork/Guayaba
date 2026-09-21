<script setup>
const props = defineProps({
    modelValue: [String, Number],
    label: String,
    id: { type: String, required: true },
    type: { type: String, default: 'text' },
    placeholder: String,
    error: String,
    required: Boolean,
    readonly: Boolean,
    disabled: Boolean,
    maxlength: [String, Number],
    // NUEVA SUPERPOTENCIA: El inyector de filtros en tiempo real
    sanitizer: { type: Function, default: null } 
});

const emit = defineEmits(['update:modelValue', 'input']);

const handleInput = (event) => {
    let value = event.target.value;
    
    // Si el padre le inyectó una función limpiadora, limpia el texto en el acto:
    if (props.sanitizer) {
        value = props.sanitizer(value);
        event.target.value = value; // Obliga al DOM del navegador a obedecer instantáneamente
    }

    emit('update:modelValue', value);
    emit('input', event);
};
</script>

<template>
    <div class="w-full">
        <div class="flex justify-between items-end mb-1" v-if="label || $slots.topRight">
            <label :for="id" class="guayaba-label !mb-0">{{ label }}</label>
            <slot name="topRight" />
        </div>
        
        <input 
            :id="id"
            :type="type"
            :value="modelValue"
            @input="handleInput"
            :placeholder="placeholder"
            :required="required"
            :readonly="readonly"
            :disabled="disabled"
            :maxlength="maxlength"
            class="guayaba-input transition-colors w-full"
            :class="{
                'border-[#E85D75] focus:border-[#E85D75]': error,
                'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed': readonly || disabled
            }"
        >
        
        <div v-if="error" class="guayaba-error mt-1">{{ error }}</div>
    </div>
</template>