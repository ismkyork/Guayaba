<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import axios from 'axios';
import ProUpgradeModal from '@/Components/ProUpgradeModal.vue';

// 1. Estado para la generación de IA y Modal Pro
const clientIdea = ref('');
const isGenerating = ref(false);
const aiError = ref(null);
const aiTier = ref(null);
const upgradeNotice = ref(null);
const showProModal = ref(false);
const proFeatureName = ref('la generación de proyectos con IA');

// 2. Formulario de Inertia
const form = useForm({
    title: '',
    general_objective: '',
    detailed_requirements: '',
    complexity_score: 0,
    status: 'open',
    budget_range: 'No especificado',
    suggested_skills: []
});

// Propiedad computada para mostrar el formulario solo si hay datos
const isPopulated = computed(() => form.detailed_requirements.length > 0 || form.general_objective.length > 0);

// 3. Función para solicitar los datos a Gemini
const generateWithAI = async () => {
    if (clientIdea.value.length < 10) {
        aiError.value = 'Por favor, describe tu idea con al menos 10 caracteres.';
        return;
    }

    isGenerating.value = true;
    aiError.value = null;
    upgradeNotice.value = null;

    try {
        const response = await axios.post('/api/ai/generate-project', {
            client_idea: clientIdea.value
        });

        if (response.data.success) {
            aiTier.value = response.data.ai_tier;
            upgradeNotice.value = response.data.upgrade_notice || null;
            form.title = response.data.title;
            form.detailed_requirements = response.data.markdown;
            form.complexity_score = response.data.complexity;
            form.budget_range = response.data.budget_range;
            form.suggested_skills = response.data.suggested_skills;
            form.general_objective = response.data.general_objective || clientIdea.value;
        }
    } catch (error) {
        if (error.response?.status === 403 && error.response?.data?.upgrade_required) {
            proFeatureName.value = error.response.data.feature_name || 'la generación de proyectos con IA';
            showProModal.value = true;
            return;
        }
        aiError.value = error.response?.data?.error || 'Ocurrió un error al conectar con la IA.';
        console.error(error);
    } finally {
        isGenerating.value = false;
    }
};

// 4. Función para guardar en Base de Datos vía Inertia
const submitProject = (status = 'open') => {
    form.status = status; 
    
    form.post('/projects', {
        preserveScroll: true,
        onSuccess: () => {
            console.log('Proyecto guardado con éxito');
        }
    });
};
</script>

<template>
    <Head title="Crear Proyecto | Guayaba" />

    <div class="guayaba-layout !items-start sm:!items-center py-10 overflow-y-auto">
        <div class="guayaba-card !max-w-[700px] mt-10">
            
            <h2 class="guayaba-title !text-left w-full">Nuevo Proyecto</h2>
            <p class="guayaba-subtitle !text-left w-full border-b-2 border-slate-100 pb-4 mb-6">
                Describe tu necesidad y deja que nuestra IA estructure el proyecto perfecto para los squads.
            </p>

            <div class="w-full space-y-6">
                <div class="w-full">
                    <label class="guayaba-label">Describe tu idea de proyecto</label>
                    <textarea
                        v-model="clientIdea"
                        class="guayaba-input min-h-[120px] resize-y"
                        placeholder="Ej: Necesito un e-commerce para vender zapatos con pasarela de pago..."
                        :disabled="isGenerating"
                    ></textarea>
                    <span v-if="aiError" class="text-red-500 text-sm mt-1 block">{{ aiError }}</span>
                </div>

                <button
                    @click="generateWithAI"
                    :disabled="isGenerating"
                    class="w-full bg-gradient-to-r from-violet-600 to-indigo-600 text-white border-2 border-transparent py-4 px-8 uppercase font-black tracking-widest text-sm hover:from-violet-500 hover:to-indigo-500 transition-all shadow-lg shadow-indigo-500/30 flex justify-center items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <svg v-if="!isGenerating" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    <svg v-else class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ isGenerating ? 'Procesando...' : 'Autocompletar con IA' }}
                </button>

                <div v-if="isGenerating" class="animate-pulse space-y-4 pt-4">
                    <div class="h-10 bg-slate-200 w-full rounded"></div>
                    <div class="h-32 bg-slate-200 w-full rounded"></div>
                    <div class="h-10 bg-slate-200 w-1/2 rounded"></div>
                </div>

                <form @submit.prevent="submitProject('open')" v-if="isPopulated && !isGenerating" class="pt-6 border-t-2 border-slate-100 space-y-6">
                    
                    <div 
                        v-if="upgradeNotice" 
                        class="bg-gradient-to-r from-amber-50 to-indigo-50 border-l-4 border-indigo-600 p-4 rounded-r-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
                    >
                        <div class="text-xs text-slate-700 leading-relaxed">
                            <span class="font-black text-indigo-700 uppercase block mb-0.5">✨ IA Básica </span>
                            {{ upgradeNotice }}
                        </div>
                        <button
                            type="button"
                            @click="proFeatureName = 'la IA avanzada y requisitos técnicos detallados'; showProModal = true"
                            class="shrink-0 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-wider px-4 py-2 rounded transition-colors"
                        >
                            Mejorar a Pro
                        </button>
                    </div>

                    <div class="w-full">
                        <label class="guayaba-label flex justify-between">
                            Título del Proyecto
                            <span class="text-[10px] text-indigo-500 font-bold bg-indigo-50 px-2 py-0.5">✨ Sugerido por IA</span>
                        </label>
                        <input type="text" v-model="form.title" class="guayaba-input">
                        <span v-if="form.errors.title" class="text-red-500 text-xs">{{ form.errors.title }}</span>
                    </div>

                    <div class="w-full sm:w-1/3">
                        <label class="guayaba-label flex justify-between">
                            Complejidad Técnica
                        </label>
                        <div class="flex items-center gap-3 bg-slate-50 border-2 border-slate-200 px-4 py-2 rounded-md">
                            <span class="text-2xl font-black text-indigo-600">{{ form.complexity_score }}</span>
                            <span class="text-xs text-slate-500 font-bold uppercase leading-tight">Puntos de<br>Historia</span>
                        </div>
                    </div>

                    <div class="w-full">
                        <label class="guayaba-label flex justify-between">
                            Objetivo General
                        </label>
                        <input type="text" v-model="form.general_objective" class="guayaba-input">
                        <span v-if="form.errors.general_objective" class="text-red-500 text-xs">{{ form.errors.general_objective }}</span>
                    </div>

                    <div class="w-full">
                        <label class="guayaba-label flex justify-between">
                            Requerimientos (Markdown)
                            <span 
                                class="text-[10px] font-bold px-2 py-0.5"
                                :class="aiTier === 'advanced' ? 'text-emerald-600 bg-emerald-50' : 'text-indigo-500 bg-indigo-50'"
                            >
                                {{ aiTier === 'advanced' ? '✨ IA Avanzada (Plan Pro)' : '✨ IA Básica (Plan Esencial)' }}
                            </span>
                        </label>
                        <textarea v-model="form.detailed_requirements" class="guayaba-input min-h-[300px] font-mono text-sm leading-relaxed"></textarea>
                        <span v-if="form.errors.detailed_requirements" class="text-red-500 text-xs">{{ form.errors.detailed_requirements }}</span>
                    </div>

                    <div class="w-full sm:w-1/2">
                        <label class="guayaba-label">Estado</label>
                        <select v-model="form.status" class="guayaba-select">
                            <option value="draft">Borrador</option>
                            <option value="open">Abierto (Listo para desarrollo)</option>
                        </select>
                        <span v-if="form.errors.status" class="text-red-500 text-xs">{{ form.errors.status }}</span>
                    </div>

                    <div class="pt-8 flex flex-col sm:flex-row gap-4">
                        <button 
                            type="button" 
                            @click="submitProject('draft')"
                            :disabled="form.processing"
                            class="w-full sm:w-1/2 bg-white text-slate-600 border-2 border-slate-300 py-3.5 uppercase font-bold tracking-widest text-sm hover:bg-slate-50 transition-all disabled:opacity-50"
                        >
                            Guardar Borrador
                        </button>
                        <button 
                            type="submit"
                            :disabled="form.processing"
                            class="w-full sm:w-1/2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white border-2 border-transparent py-3.5 uppercase font-bold tracking-widest text-sm hover:from-violet-500 hover:to-indigo-500 disabled:opacity-50"
                        >
                            Publicar Proyecto
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <ProUpgradeModal
        :is-open="showProModal"
        :feature-name="proFeatureName"
        route-name="client.pricing"
        @close="showProModal = false"
    />
</template>