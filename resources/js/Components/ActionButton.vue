<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    label: {
        type: String,
        required: true
    },
    route: {
        type: String,
        default: null
    },
    params: {
        type: Object,
        default: () => ({})
    },
    action: {
        type: Function,
        default: null
    },
    color: {
        type: String,
        default: 'rose',
        validator: (value) => ['rose', 'green', 'amber', 'violet'].includes(value)
    },
    variant: {
        type: String,
        default: 'fill',
        validator: (value) => ['fill', 'outline'].includes(value)
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value)
    },
    disabled: {
        type: Boolean,
        default: false
    },
    type: {
        type: String,
        default: 'button'
    },
    loading: {
        type: Boolean,
        default: false
    },
    icon: {
        type: String,
        default: null
    },
    class: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['click']);

const colorMap = {
    rose: {
        fill: {
            bg: 'bg-[#E85D75]',
            border: 'border-[#E85D75]',
            text: 'text-white',
            hover: 'hover:bg-[#D94F6A]',
            shadow: 'shadow-lg shadow-[#E85D75]/25',
            disabled: 'disabled:opacity-50 disabled:shadow-none'
        },
        outline: {
            bg: 'bg-transparent',
            border: 'border-[#E85D75]',
            text: 'text-[#E85D75]',
            hover: 'hover:bg-rose-50',
            shadow: '',
            disabled: 'disabled:opacity-50'
        }
    },
    green: {
        fill: {
            bg: 'bg-[#2D6A4F]',
            border: 'border-[#2D6A4F]',
            text: 'text-white',
            hover: 'hover:bg-[#1b4332]',
            shadow: 'shadow-lg shadow-[#2D6A4F]/25',
            disabled: 'disabled:opacity-50 disabled:shadow-none'
        },
        outline: {
            bg: 'bg-transparent',
            border: 'border-[#2D6A4F]',
            text: 'text-[#2D6A4F]',
            hover: 'hover:bg-emerald-50',
            shadow: '',
            disabled: 'disabled:opacity-50'
        }
    },
    amber: {
        fill: {
            bg: 'bg-amber-500',
            border: 'border-amber-500',
            text: 'text-white',
            hover: 'hover:bg-amber-600',
            shadow: 'shadow-lg shadow-amber-500/25',
            disabled: 'disabled:opacity-50 disabled:shadow-none'
        },
        outline: {
            bg: 'bg-transparent',
            border: 'border-amber-500',
            text: 'text-amber-500',
            hover: 'hover:bg-amber-50',
            shadow: '',
            disabled: 'disabled:opacity-50'
        }
    },
    violet: {
        fill: {
            bg: 'bg-violet-500',
            border: 'border-violet-500',
            text: 'text-white',
            hover: 'hover:bg-violet-600',
            shadow: 'shadow-lg shadow-violet-500/25',
            disabled: 'disabled:opacity-50 disabled:shadow-none'
        },
        outline: {
            bg: 'bg-transparent',
            border: 'border-violet-500',
            text: 'text-violet-500',
            hover: 'hover:bg-violet-50',
            shadow: '',
            disabled: 'disabled:opacity-50'
        }
    }
};

const sizeMap = {
    sm: 'px-3 py-1.5 text-xs',
    md: 'px-4 py-2 text-sm',
    lg: 'px-6 py-3 text-base'
};

const getStyles = () => {
    const variantStyles = colorMap[props.color][props.variant];
    const sizeStyles = sizeMap[props.size];
    
    return {
        base: 'inline-flex items-center justify-center gap-2 font-bold border-2 uppercase tracking-wider transition-all duration-300',
        variant: `${variantStyles.bg} ${variantStyles.border} ${variantStyles.text} ${variantStyles.hover} ${variantStyles.shadow} ${variantStyles.disabled}`,
        size: sizeStyles,
        disabled: props.disabled ? 'cursor-not-allowed' : 'cursor-pointer'
    };
};

const styles = getStyles();
const isLink = props.route !== null;
const component = isLink ? Link : 'button';
const combinedClass = `${styles.base} ${styles.variant} ${styles.size} ${styles.disabled} ${props.class}`;

// ✅ Construir la URL correctamente para el Link
const linkHref = isLink ? route(props.route, props.params) : undefined;

const handleClick = (event) => {
    if (!isLink && props.action) {
        props.action(event);
    }
    emit('click', event);
};
</script>

<template>
    <component
        :is="component"
        :href="linkHref"
        :type="isLink ? undefined : type"
        :disabled="isLink ? undefined : disabled || loading"
        :class="combinedClass"
        @click="handleClick"
    >
        <!-- Icono izquierdo si existe -->
        <svg v-if="icon && !loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icon" />
        </svg>
        
        <!-- Spinner de carga -->
        <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        
        <!-- Texto del botón -->
        <span>{{ loading ? 'Cargando...' : label }}</span>
    </component>
</template>