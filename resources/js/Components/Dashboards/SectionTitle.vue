<script setup>
import ActionButton from '@/Components/ActionButton.vue';

defineProps({
    title: String,
    subtitle: String,
    actionText: String,
    actionRoute: String,
    actionColor: {
        type: String,
        default: 'rose'
    }
});

const emit = defineEmits(['action']);
</script>

<template>
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-slate-900 font-black text-4xl tracking-tighter uppercase">{{ title }}</h1>
            <p v-if="subtitle" class="text-slate-500 text-sm mt-1">{{ subtitle }}</p>
        </div>
        <div class="flex items-center gap-3">
            <slot name="actions" />
            <ActionButton 
                v-if="actionText && !$slots.actions"
                :label="actionText"
                :route="actionRoute"
                :color="actionColor"
                @click="emit('action')"
            />
        </div>
    </div>
</template>