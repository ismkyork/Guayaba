<script setup>
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

// Variables reactivas solo para simular la vista estática
const isGenerating = ref(false);
const isPopulated = ref(true); // Cambia a false para ver el estado inicial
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
                        class="guayaba-input min-h-[120px] resize-y" 
                        placeholder="Ej: Necesito un e-commerce para vender zapatos con pasarela de pago y panel de administrador..."
                    ></textarea>
                </div>

                <button 
                    class="w-full bg-gradient-to-r from-violet-600 to-indigo-600 text-white border-2 border-transparent py-4 px-8 uppercase font-black tracking-widest text-sm hover:from-violet-500 hover:to-indigo-500 transition-all shadow-lg shadow-indigo-500/30 flex justify-center items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    Autocompletar con IA
                </button>

                <div v-if="isGenerating" class="animate-pulse space-y-4 pt-4">
                    <div class="h-10 bg-slate-200 w-full"></div>
                    <div class="h-32 bg-slate-200 w-full"></div>
                    <div class="h-10 bg-slate-200 w-1/2"></div>
                </div>

                <div v-if="isPopulated" class="pt-6 border-t-2 border-slate-100 space-y-6">
                    <div class="w-full">
                        <label class="guayaba-label flex justify-between">
                            Título del Proyecto
                            <span class="text-[10px] text-indigo-500 font-bold bg-indigo-50 px-2 py-0.5">✨ Generado</span>
                        </label>
                        <input type="text" class="guayaba-input" value="Plataforma E-commerce Completa para Calzado">
                    </div>

                    <div class="w-full">
                        <label class="guayaba-label flex justify-between">
                            Descripción (Markdown)
                            <span class="text-[10px] text-indigo-500 font-bold bg-indigo-50 px-2 py-0.5">✨ Generado</span>
                        </label>
                        <textarea class="guayaba-input min-h-[200px] font-mono text-sm leading-relaxed">## Objetivo
Desarrollar una tienda online...

## Requerimientos Técnicos
- Pasarela de pago (Stripe/PayPal)
- Panel Administrativo (CRUD de productos)
- Autenticación de usuarios</textarea>
                    </div>

                    <div class="w-full sm:w-1/2">
                        <label class="guayaba-label">Complejidad / Puntos</label>
                        <select class="guayaba-select">
                            <option>Baja (1-3 Puntos)</option>
                            <option selected>Media (4-8 Puntos)</option>
                            <option>Alta (9-13 Puntos)</option>
                        </select>
                    </div>
                </div>

                <div class="pt-8 flex flex-col sm:flex-row gap-4">
                    <button class="w-full sm:w-1/2 bg-white text-slate-600 border-2 border-slate-300 py-3.5 uppercase font-bold tracking-widest text-sm hover:bg-slate-50 transition-all">
                        Guardar Borrador
                    </button>
                    <button class="guayaba-btn-primary sm:w-1/2">
                        Publicar Proyecto
                    </button>
                </div>

            </div>
        </div>
    </div>
</template>