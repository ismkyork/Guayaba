<script setup>
import { ref, onMounted, computed } from 'vue';
import gsap from 'gsap';

const props = defineProps({
    label: String,
    value: [String, Number],
    change: String,
    icon: String,
    color: {
        type: String,
        default: 'green'
    }
});

const cardRef = ref(null);
const valueRef = ref(null);
const iconRef = ref(null);
const badgeRef = ref(null);

const colorMap = {
    green: {
        cardBorder: 'hover:border-[#2D6A4F]',
        cardShadow: 'hover:shadow-[#2D6A4F]/20',
        text: 'text-[#2D6A4F]',
        iconBg: 'group-hover:bg-[#2D6A4F]',
        iconBorder: 'border-slate-300 group-hover:border-[#2D6A4F]',
        hoverText: 'group-hover:text-[#2D6A4F]',
        badge: 'border-[#2D6A4F] text-[#2D6A4F] group-hover:border-[#2D6A4F] group-hover:text-[#2D6A4F]'
    },
    amber: {
        cardBorder: 'hover:border-amber-500',
        cardShadow: 'hover:shadow-amber-500/20',
        text: 'text-amber-600',
        iconBg: 'group-hover:bg-amber-500',
        iconBorder: 'border-slate-300 group-hover:border-amber-500',
        hoverText: 'group-hover:text-amber-600',
        badge: 'border-amber-500 text-amber-600 group-hover:border-amber-500 group-hover:text-amber-600'
    },
    violet: {
        cardBorder: 'hover:border-violet-500',
        cardShadow: 'hover:shadow-violet-500/20',
        text: 'text-violet-600',
        iconBg: 'group-hover:bg-violet-500',
        iconBorder: 'border-slate-300 group-hover:border-violet-500',
        hoverText: 'group-hover:text-violet-600',
        badge: 'border-violet-500 text-violet-600 group-hover:border-violet-500 group-hover:text-violet-600'
    },
    rose: {
        cardBorder: 'hover:border-rose-500',
        cardShadow: 'hover:shadow-rose-500/20',
        text: 'text-rose-600',
        iconBg: 'group-hover:bg-rose-500',
        iconBorder: 'border-slate-300 group-hover:border-rose-500',
        hoverText: 'group-hover:text-rose-600',
        badge: 'border-rose-500 text-rose-600 group-hover:border-rose-500 group-hover:text-rose-600'
    }
};

const colors = computed(() => colorMap[props.color] || colorMap.green);

// Determina si el cambio es negativo para pintar la alerta de rojo
const isNegative = computed(() => {
    return props.change && props.change.startsWith('-');
});

const badgeClass = computed(() => {
    if (isNegative.value) {
        return 'border-rose-500 text-rose-600 group-hover:border-rose-500 group-hover:text-rose-600';
    }
    return colors.value.badge;
});

// ========== ANIMACIONES GSAP ==========
const animateCard = () => {
    gsap.fromTo(cardRef.value,
        { opacity: 0, y: 40, scale: 0.95 },
        { 
            opacity: 1, 
            y: 0, 
            scale: 1, 
            duration: 0.6, 
            ease: 'back.out(0.4)',
            delay: Math.random() * 0.2
        }
    );
    
    if (valueRef.value) {
        const targetValue = props.value;
        const numericValue = parseFloat(String(targetValue).replace(/[$,]/g, ''));
        
        if (!isNaN(numericValue)) {
            gsap.fromTo(valueRef.value,
                { opacity: 0, scale: 0.8 },
                { opacity: 1, scale: 1, duration: 0.8, ease: 'back.out(0.6)', delay: 0.3 }
            );
        }
    }
    
    if (iconRef.value) {
        gsap.fromTo(iconRef.value,
            { rotation: -30, scale: 0.5, opacity: 0 },
            { rotation: 0, scale: 1, opacity: 1, duration: 0.7, ease: 'back.out(0.5)', delay: 0.4 }
        );
    }
    
    if (badgeRef.value) {
        gsap.fromTo(badgeRef.value,
            { x: 20, opacity: 0 },
            { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out', delay: 0.5 }
        );
    }
};

const animateHover = (isEntering) => {
    if (!cardRef.value) return;
    
    const targetY = isEntering ? -6 : 0;
    const targetScale = isEntering ? 1.02 : 1;
    const targetShadow = isEntering ? '0 20px 40px -8px rgba(0,0,0,0.15)' : '0 10px 15px -3px rgba(0,0,0,0.05)';
    
    gsap.to(cardRef.value, {
        y: targetY,
        scale: targetScale,
        boxShadow: targetShadow,
        duration: 0.4,
        ease: 'power2.out'
    });
};

onMounted(() => {
    animateCard();
});
</script>

<template>
    <div 
        ref="cardRef"
        class="stat-card bg-white border-2 border-slate-300 p-5 shadow-lg hover:shadow-xl transition-all duration-300 ease-out group cursor-pointer"
        :class="[colors.cardBorder, colors.cardShadow]"
        @mouseenter="animateHover(true)"
        @mouseleave="animateHover(false)"
    >
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider transition-colors duration-300 ease-out"
                   :class="[colors.hoverText]">{{ label }}</p>
                <p ref="valueRef" class="text-slate-900 text-4xl font-bold mt-1 tracking-tighter">{{ value }}</p>
                
                <!-- Renderizado condicional para evitar el "cuadrito" vacío -->
                <span v-if="change" ref="badgeRef" class="text-xs font-bold mt-2 inline-block border-2 px-2 py-0.5 transition-all duration-300 ease-out"
                      :class="[badgeClass]">{{ change }}</span>
            </div>
            <div ref="iconRef" class="w-12 h-12 border-2 flex items-center justify-center transition-all duration-300 ease-out"
                 :class="[colors.iconBorder, colors.iconBg]">
                <svg class="w-6 h-6 text-slate-500 transition-all duration-300 ease-out group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" :d="icon" />
                </svg>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>