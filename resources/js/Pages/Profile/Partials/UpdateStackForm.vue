<script setup>
import { useForm, usePage } from '@inertiajs/vue3';

// En Inertia, puedes recibir los catálogos (todas las materias) 
// y las selecciones previas del usuario a través de usePage().props
// Aquí simulamos cómo se capturan si las envías desde el controlador
const props = defineProps({
    todasLasMaterias: {
        type: Array,
        default: () => []
    },
    todosLosSistemas: {
        type: Array,
        default: () => []
    }
});

const misMateriasIniciales = usePage().props.mis_materias || [];
const misSistemasIniciales = usePage().props.mis_sistemas || [];

const form = useForm({
    materias: misMateriasIniciales,
    sistemas: misSistemasIniciales,
});

const submit = () => {
    form.put(route('profile.stack.update'), {
        preserveScroll: true,
        onSuccess: () => alert('Stack actualizado con éxito'),
    });
};
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-2xl font-black uppercase tracking-tight text-white border-b border-white/20 pb-4">Materias y Sistemas</h2>
            <p class="mt-2 text-sm text-[#888]">Configura tu stack tecnológico y las plataformas donde operas.</p>
        </header>

        <form @submit.prevent="submit" class="space-y-10">

            <!-- Bloque de Materias -->
            <div class="border border-white/10 bg-black/50 p-6 md:p-8">
                <h3 class="text-sm font-bold text-white uppercase tracking-widest mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-white inline-block"></span>
                    Materias / Especialidades
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Iteración real (Se mostrará cuando envíes los datos desde el backend) -->
                    <label v-for="materia in props.todasLasMaterias" :key="materia.id" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" :value="materia.id" v-model="form.materias" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">{{ materia.nombre }}</span>
                    </label>

                    <!-- Mockups visuales para que veas el diseño inmediatamente -->
                    <label v-if="!props.todasLasMaterias.length" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" value="mock1" v-model="form.materias" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">Desarrollo Frontend</span>
                    </label>
                    <label v-if="!props.todasLasMaterias.length" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" value="mock2" v-model="form.materias" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">Arquitectura Backend</span>
                    </label>
                     <label v-if="!props.todasLasMaterias.length" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" value="mock3" v-model="form.materias" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">UI / UX Design</span>
                    </label>
                </div>
            </div>

            <!-- Bloque de Sistemas -->
            <div class="border border-white/10 bg-black/50 p-6 md:p-8">
                <h3 class="text-sm font-bold text-white uppercase tracking-widest mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-white inline-block"></span>
                    Sistemas / Plataformas
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Iteración real -->
                    <label v-for="sistema in props.todosLosSistemas" :key="sistema.id" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" :value="sistema.id" v-model="form.sistemas" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">{{ sistema.nombre }}</span>
                    </label>

                    <!-- Mockups visuales -->
                    <label v-if="!props.todosLosSistemas.length" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" value="sys1" v-model="form.sistemas" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">AWS</span>
                    </label>
                    <label v-if="!props.todosLosSistemas.length" class="flex items-center gap-3 p-4 border border-white/10 hover:border-white/30 transition-colors cursor-pointer bg-[#111]">
                        <input type="checkbox" value="sys2" v-model="form.sistemas" 
                            class="w-5 h-5 appearance-none border border-white/30 checked:bg-white focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer relative after:content-[''] after:absolute after:inset-0 checked:after:bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJibGFjayIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0ic3F1YXJlIiBzdHJva2UtbGluZWpvaW49Im1pdGVyIj48cG9seWxpbmUgcG9pbnRzPSIyMCA2IDkgMTcgNCAxMiI+PC9wb2x5bGluZT48L3N2Zz4=')] after:bg-center after:bg-no-repeat after:bg-[length:70%]">
                        <span class="text-sm font-medium text-white/80 select-none">Google Cloud</span>
                    </label>
                </div>
            </div>

            <div class="pt-6 border-t border-white/10 flex justify-end">
                <button type="submit" :disabled="form.processing"
                    class="bg-white text-black px-8 py-3 uppercase font-bold tracking-widest text-sm hover:bg-gray-200 transition-all disabled:opacity-50">
                    {{ form.processing ? 'Guardando...' : 'Guardar Stack' }}
                </button>
            </div>
        </form>
    </section>
</template>