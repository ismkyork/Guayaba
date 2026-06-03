import { computed } from 'vue';

export function usePasswordSecurity(passwordRef) {
    const reqLength = computed(() => passwordRef.value.length >= 8 && passwordRef.value.length <= 16);
    const reqUpper = computed(() => /[A-Z]/.test(passwordRef.value));
    const reqNumber = computed(() => /\d/.test(passwordRef.value));
    const reqSymbol = computed(() => /[^a-zA-Z0-9\s]/.test(passwordRef.value));

    const passwordScore = computed(() => {
        let score = 0;
        if (!passwordRef.value) return 0;
        if (reqLength.value) score += 1;
        if (reqUpper.value) score += 1;
        if (reqNumber.value) score += 1;
        if (reqSymbol.value) score += 1;
        return score;
    });

    const strengthLabel = computed(() => {
        switch(passwordScore.value) {
            case 1: return 'Muy débil';
            case 2: return 'Débil';
            case 3: return 'Buena';
            case 4: return 'Fuerte';
            default: return '';
        }
    });

    return { reqLength, reqUpper, reqNumber, reqSymbol, passwordScore, strengthLabel };
}