<script setup>
import { ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth.user;

// NUEVO: El interruptor mágico. Inicia en falso para mostrar solo el resumen.
const isEditing = ref(false);

const form = useForm({
    bio: user.bio || '',
    main_role: user.main_role || '',
    github_url: user.github_url || '',
    linkedin_url: user.linkedin_url || '',
    portfolio_url: user.portfolio_url || '',
});

const updateStack = () => {
    form.patch(route('profile.update.stack'), {
        preserveScroll: true,
        onSuccess: () => {
            // Cuando se guarda con éxito, cerramos el formulario automáticamente
            isEditing.value = false;
        }
    });
};

// Función para cancelar y restaurar los datos originales
const cancelEdit = () => {
    form.reset();
    form.clearErrors();
    isEditing.value = false;
};
</script>

<template>
    <section>
        <header class="mb-6 flex justify-between items-start">
            <div>
                <h2 class="text-xl font-black uppercase tracking-tighter text-slate-900">Perfil Profesional</h2>
                <p class="text-slate-600 mt-1 text-sm font-medium">Destaca tus habilidades, tu rol principal y muestra tus mejores proyectos.</p>
            </div>
            
            <button v-if="!isEditing" @click="isEditing = true" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 text-xs font-bold uppercase tracking-widest transition-colors">
                Editar
            </button>
        </header>

        <div v-if="!isEditing" class="bg-white border-2 border-slate-100 rounded-sm">
            
            <div class="px-6 py-4 border-b-2 border-slate-100 flex justify-between items-center">
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Rol Principal</span>
                    <span class="font-medium text-slate-800">{{ user.main_role || 'No definido' }}</span>
                </div>
            </div>

            <div class="px-6 py-4 border-b-2 border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Biografía</span>
                <p class="font-medium text-slate-800 text-sm leading-relaxed whitespace-pre-line">
                    {{ user.bio || 'Aún no has escrito una biografía.' }}
                </p>
            </div>

            <div class="px-6 py-4">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Enlaces Externos</span>
                <ul class="space-y-2 text-sm font-medium">
                    <li class="flex items-center gap-2">
                        <span class="text-slate-400 w-20">Portafolio:</span>
                        <a v-if="user.portfolio_url" :href="user.portfolio_url" target="_blank" class="text-[#3F37C9] hover:underline">{{ user.portfolio_url }}</a>
                        <span v-else class="text-slate-300 italic">No vinculado</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-slate-400 w-20">GitHub:</span>
                        <a v-if="user.github_url" :href="user.github_url" target="_blank" class="text-slate-700 hover:underline">{{ user.github_url }}</a>
                        <span v-else class="text-slate-300 italic">No vinculado</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-slate-400 w-20">LinkedIn:</span>
                        <a v-if="user.linkedin_url" :href="user.linkedin_url" target="_blank" class="text-[#0A66C2] hover:underline">{{ user.linkedin_url }}</a>
                        <span v-else class="text-slate-300 italic">No vinculado</span>
                    </li>
                </ul>
            </div>
        </div>

        <form v-else @submit.prevent="updateStack" class="space-y-6 bg-slate-50 p-6 border-2 border-slate-200">
            
            <div>
                <label for="bio" class="guayaba-label">Biografía</label>
                <textarea id="bio" v-model="form.bio" class="guayaba-input min-h-[120px] resize-y" placeholder="Cuéntanos sobre tu experiencia desarrollando..."></textarea>
                <span v-if="form.errors.bio" class="guayaba-error">{{ form.errors.bio }}</span>
            </div>

            <div>
                <label for="main_role" class="guayaba-label">Rol Principal</label>
                <input id="main_role" type="text" v-model="form.main_role" class="guayaba-input" placeholder="Ej: Desarrollador Backend (Laravel)"/>
                <span v-if="form.errors.main_role" class="guayaba-error">{{ form.errors.main_role }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="portfolio_url" class="guayaba-label">Portafolio / Web Personal</label>
                    <input id="portfolio_url" type="url" v-model="form.portfolio_url" class="guayaba-input" placeholder="https://mi-portafolio.dev" />
                    <span v-if="form.errors.portfolio_url" class="guayaba-error">{{ form.errors.portfolio_url }}</span>
                </div>
                <div>
                    <label for="github_url" class="guayaba-label">Perfil de GitHub</label>
                    <input id="github_url" type="url" v-model="form.github_url" class="guayaba-input" placeholder="https://github.com/tu-usuario" />
                    <span v-if="form.errors.github_url" class="guayaba-error">{{ form.errors.github_url }}</span>
                </div>
                <div>
                    <label for="linkedin_url" class="guayaba-label">Perfil de LinkedIn</label>
                    <input id="linkedin_url" type="url" v-model="form.linkedin_url" class="guayaba-input" placeholder="https://linkedin.com/in/tu-usuario" />
                    <span v-if="form.errors.linkedin_url" class="guayaba-error">{{ form.errors.linkedin_url }}</span>
                </div>
            </div>

            <div class="flex items-center gap-4 mt-8 pt-6 border-t-2 border-slate-200">
                <button type="button" @click="cancelEdit" class="px-6 py-3.5 uppercase font-bold tracking-widest text-sm text-slate-500 hover:text-slate-800 transition-colors">
                    Cancelar
                </button>
                
                <button type="submit" class="guayaba-btn-primary w-auto" :disabled="form.processing">
                    {{ form.processing ? 'Guardando...' : 'Guardar Cambios' }}
                </button>
            </div>
        </form>
    </section>
</template>