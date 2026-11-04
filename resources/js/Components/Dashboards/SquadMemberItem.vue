<script setup>
import StatusBadge from './StatusBadge.vue';

defineProps({
    member: {
        type: Object,
        required: true
    },
    isLeader: {
        type: Boolean,
        default: false
    },
    showRemove: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['remove']);

// El backend ya calcula 'avatar' con la inicial correcta (UTF-8 safe). Fallback por si no viene.
const getInitial = (member) => {
    if (member.avatar) return member.avatar;
    if (member.name) return member.name.charAt(0).toUpperCase();
    return 'U';
};
</script>

<template>
    <div class="flex items-center gap-4 p-3 rounded-lg transition-all duration-300"
         :class="[
             isLeader
                 ? 'border-2 border-[#E85D75]/20 bg-rose-50/50'
                 : 'border-2 border-slate-100 hover:border-[#2D6A4F] group'
         ]">
        <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm text-white"
             :class="[isLeader ? 'bg-[#E85D75]' : 'bg-[#2D6A4F]']">
            {{ getInitial(member) }}
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-slate-900 truncate">{{ member.name }}</p>
            <p class="text-xs text-slate-500 truncate">{{ member.email }}</p>
        </div>
        <StatusBadge v-if="isLeader" status="Líder" />
        <button
            v-if="showRemove && !isLeader"
            @click="emit('remove')"
            title="Expulsar miembro"
            class="p-1 text-slate-300 hover:text-rose-600 hover:bg-rose-50 rounded transition-all opacity-0 group-hover:opacity-100 focus:opacity-100 border-none bg-transparent cursor-pointer"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>
</template>