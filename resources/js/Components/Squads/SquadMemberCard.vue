<script setup>
import ActionButton from '@/Components/ActionButton.vue'; // ¡Usamos el botón de tu compañero!

defineProps({
    user: {
        type: Object,
        required: true
    },
    isLeader: {
        type: Boolean,
        default: false
    },
    canKick: {
        type: Boolean,
        default: false
    }
});

defineEmits(['kick']);
</script>

<template>
    <div 
        class="flex items-center gap-4 p-4 border-2 rounded-lg transition-all duration-300 group"
        :class="isLeader ? 'border-[#E85D75]/30 bg-rose-50/50' : 'border-slate-100 hover:border-slate-200 bg-white'"
    >
        <div 
            class="w-12 h-12 rounded-full text-white flex items-center justify-center font-black text-lg shadow-sm flex-shrink-0"
            :class="isLeader ? 'bg-[#E85D75]' : 'bg-[#2D6A4F]'"
        >
            {{ user.name.charAt(0) }}
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-slate-900 truncate">{{ user.name }}</p>
            <p class="text-xs text-slate-500 truncate">{{ user.email }}</p>
        </div>

        <span 
            v-if="isLeader" 
            class="bg-white text-[#E85D75] text-[10px] font-black px-2.5 py-1 rounded border border-[#E85D75]/30 uppercase tracking-widest"
        >
            Líder
        </span>

        <div v-else-if="canKick" class="opacity-0 group-hover:opacity-100 transition-opacity duration-200">
            <ActionButton 
                label="Expulsar" 
                color="rose" 
                variant="outline" 
                size="sm"
                icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                @click="$emit('kick', user.id)"
            />
        </div>
    </div>
</template>