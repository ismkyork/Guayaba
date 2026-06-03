import { ref, computed } from 'vue';

export function usePasswordToggle() {
    const showPassword = ref(false);
    
    // Computada que devuelve automáticamente 'text' o 'password'
    const inputType = computed(() => showPassword.value ? 'text' : 'password');
    
    // Función para alternar el estado
    const togglePassword = () => {
        showPassword.value = !showPassword.value;
    };

    return {
        showPassword,
        inputType,
        togglePassword
    };
}