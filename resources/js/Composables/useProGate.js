import { ref } from 'vue';

const isUpgradeModalOpen = ref(false);
const modalFeatureName = ref('esta función');
const modalRouteName = ref('client.pricing');

export function useProGate() {
    const openUpgradeModal = (featureName = 'esta función', routeName = 'client.pricing') => {
        modalFeatureName.value = featureName;
        modalRouteName.value = routeName;
        isUpgradeModalOpen.value = true;
    };

    const closeUpgradeModal = () => {
        isUpgradeModalOpen.value = false;
    };

    /**
     * Ejecuta `callback` solo si `hasPro` es verdadero; si no, abre el modal.
     */
    const guardProFeature = (hasPro, featureName, callback, routeName = 'client.pricing') => {
        if (hasPro) {
            if (typeof callback === 'function') {
                callback();
            }
            return true;
        }

        openUpgradeModal(featureName, routeName);
        return false;
    };

    return {
        isUpgradeModalOpen,
        modalFeatureName,
        modalRouteName,
        openUpgradeModal,
        closeUpgradeModal,
        guardProFeature,
    };
}