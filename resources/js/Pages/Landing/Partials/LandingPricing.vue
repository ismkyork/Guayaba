<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import gsap from 'gsap';
import logoGuayaba from '@/Assets/guayabalogo.png';
import { Link } from '@inertiajs/vue3';

const audience = ref('client');
const clientPlans = [
    { name: 'Esencial', price: 'Gratis', features: ['Publicar proyectos', 'Asistente IA en redacción', 'Match con squads verificados'] },
    { name: 'Pro', price: 'Comisión por éxito', features: ['Visibilidad ampliada', 'Contratos IA completos', 'Soporte prioritario', 'Escrow por hitos'] },
];
const squadPlans = [
    { name: 'Esencial', price: 'Gratis', features: ['Crear squad e invitar miembros', 'Postular a proyectos', 'Perfil verificado'] },
    { name: 'Pro', price: 'Comisión por éxito', features: ['Destacado en búsquedas', 'Insignia squad verificado', 'Sin fricción en contratos'] },
];

// --- Easter egg en memoria de Jesus Molina ---
const CLICKS_REQUIRED = 5;
const logoClicks = ref(0);
const isTributeVisible = ref(false);
const isClosingTribute = ref(false);

const overlayRef = ref(null);
const bubbleRef = ref(null);
const highlightRef = ref(null);
const logoRef = ref(null);

let clickResetTimer = null;
let gsapCtx = null;
let floatTween = null;
let driftTween = null;
let highlightTween = null;

onMounted(() => {
    gsapCtx = gsap.context(() => {});
    window.addEventListener('keydown', handleKeydown);
});

const handleLogoClick = () => {
    if (isTributeVisible.value || isClosingTribute.value) return;

    logoClicks.value += 1;

    if (logoRef.value) {
        gsapCtx.add(() => {
            gsap.fromTo(
                logoRef.value,
                { scale: 1 },
                { scale: 0.88, duration: 0.16, yoyo: true, repeat: 1, ease: 'sine.inOut' }
            );
        });
    }

    clearTimeout(clickResetTimer);
    clickResetTimer = setTimeout(() => {
        logoClicks.value = 0;
    }, 1800);

    if (logoClicks.value >= CLICKS_REQUIRED) {
        logoClicks.value = 0;
        clearTimeout(clickResetTimer);
        openTribute();
    }
};

const openTribute = () => {
    isTributeVisible.value = true;
    isClosingTribute.value = false;
};

const killAmbientTweens = () => {
    floatTween?.kill();
    driftTween?.kill();
    highlightTween?.kill();
    floatTween = null;
    driftTween = null;
    highlightTween = null;
};

watch(isTributeVisible, (visible) => {
    if (!visible) return;

    requestAnimationFrame(() => {
        if (!overlayRef.value || !bubbleRef.value) return;

        killAmbientTweens();
        gsap.set(bubbleRef.value, { opacity: 0, scale: 0.42, y: 48, x: -12, rotation: -3.5 });

        gsapCtx.add(() => {
            const tl = gsap.timeline({
                onComplete: () => {
                    if (!bubbleRef.value || isClosingTribute.value) return;

                    floatTween = gsap.to(bubbleRef.value, {
                        y: -20,
                        scale: 1.035,
                        duration: 7.2,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });

                    driftTween = gsap.to(bubbleRef.value, {
                        x: 12,
                        rotation: 2.5,
                        duration: 8.6,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });

                    if (highlightRef.value) {
                        highlightTween = gsap.to(highlightRef.value, {
                            opacity: 0.96,
                            scale: 1.14,
                            duration: 6.4,
                            repeat: -1,
                            yoyo: true,
                            ease: 'sine.inOut',
                        });
                    }
                },
            });

            // 1. Primero se difumina toda la escena de fondo
            tl.fromTo(
                overlayRef.value,
                { opacity: 0, backdropFilter: 'blur(0px)' },
                { opacity: 1, backdropFilter: 'blur(20px)', duration: 1.65, ease: 'sine.inOut' }
            )
            // 2. Después, con calma y amplitud, aparece la burbuja
            .to(
                bubbleRef.value,
                {
                    opacity: 1,
                    scale: 1,
                    y: 0,
                    x: 0,
                    rotation: 0,
                    duration: 2.2,
                    ease: 'power2.out',
                }
            );
        });
    });
});

const closeTribute = () => {
    if (!isTributeVisible.value || isClosingTribute.value) return;
    isClosingTribute.value = true;
    killAmbientTweens();

    if (!overlayRef.value || !bubbleRef.value) {
        isTributeVisible.value = false;
        isClosingTribute.value = false;
        return;
    }

    gsapCtx.add(() => {
        const tl = gsap.timeline({
            ease: 'sine.inOut',
            onComplete: () => {
                isTributeVisible.value = false;
                isClosingTribute.value = false;
            },
        });

        tl.to(bubbleRef.value, {
            opacity: 0,
            scale: 0.72,
            y: -18,
            duration: 1.05,
        }).to(
            overlayRef.value,
            {
                opacity: 0,
                backdropFilter: 'blur(0px)',
                duration: 1.1,
            },
            '-=0.35'
        );
    });
};

const handleKeydown = (e) => {
    if (e.key === 'Escape' && isTributeVisible.value) {
        closeTribute();
    }
};

onBeforeUnmount(() => {
    clearTimeout(clickResetTimer);
    killAmbientTweens();
    window.removeEventListener('keydown', handleKeydown);
    gsapCtx?.revert();
});
</script>

<template>
    <section id="planes" class="py-24 px-6 bg-[#FAF8F6] reveal-section">
        <div class="max-w-4xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Planes</h2>
                <div class="flex border border-slate-200 p-1 bg-white shadow-sm">
                    <button type="button" class="px-4 py-2 text-sm font-medium transition-colors" :class="audience === 'client' ? 'bg-[#E85D75] text-white' : 'text-slate-600 hover:bg-rose-50'" @click="audience = 'client'">Empresas</button>
                    <button type="button" class="px-4 py-2 text-sm font-medium transition-colors" :class="audience === 'squad' ? 'bg-[#2D6A4F] text-white' : 'text-slate-600 hover:bg-emerald-50'" @click="audience = 'squad'">Squads</button>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div v-for="(plan, idx) in audience === 'client' ? clientPlans : squadPlans" :key="plan.name" class="border-2 p-8 bg-white transition-all" :class="idx === 1 ? 'border-[#E85D75] shadow-xl shadow-rose-200/50 ring-2 ring-rose-100' : 'border-slate-200 shadow-md'">
                    <div v-if="idx === 1" class="text-[10px] font-bold uppercase tracking-wide text-[#E85D75] mb-2">Recomendado</div>
                    <h3 class="text-xl font-bold text-slate-900">{{ plan.name }}</h3>
                    <p class="text-[#E85D75] font-semibold mt-1 mb-6">{{ plan.price }}</p>
                    <ul class="space-y-3">
                        <li v-for="f in plan.features" :key="f" class="flex gap-2 text-sm text-slate-700">
                            <span class="text-[#2D6A4F] shrink-0 font-bold">✓</span> {{ f }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6 reveal-section">
        <div class="max-w-3xl mx-auto text-center bg-gradient-to-br from-[#E85D75] via-[#D94F6A] to-[#2D6A4F] p-10 md:p-14 shadow-2xl shadow-rose-300/40 text-white">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Listo para probar Guayaba</h2>
            <p class="text-white/90 mb-8 max-w-md mx-auto">Crea tu cuenta, completa la verificación y explora squads, proyectos y herramientas IA del marketplace.</p>
            <Link :href="route('register')" class="inline-flex bg-white text-[#E85D75] hover:bg-rose-50 font-semibold px-8 py-3.5 transition-colors shadow-lg">Registrarse ahora</Link>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-white py-8 px-6 pb-28">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="flex items-center gap-2">
                <button
                    ref="logoRef"
                    type="button"
                    @click="handleLogoClick"
                    aria-label="Logo de Guayaba"
                    class="w-8 h-8 flex items-center justify-center shrink-0 cursor-pointer focus:outline-none"
                >
                    <img :src="logoGuayaba" alt="Guayaba Logo" class="w-full h-full object-contain select-none" />
                </button>
                <span class="text-slate-800 font-semibold">Guayaba</span>
            </div>
            <p>© {{ new Date().getFullYear() }} Guayaba — Marketplace de talento tecnológico. En Honor a Jesus Molina, Gran Frontend y gran amigo.</p>
        </div>
    </footer>

    <Teleport to="body">
        <div
            v-if="isTributeVisible"
            ref="overlayRef"
            @click="closeTribute"
            class="fixed inset-0 z-[9999] flex items-center justify-center p-6 bg-neutral-500/25"
            style="backdrop-filter: blur(0px); opacity: 0;"
        >
            <!-- Tipografía cursiva refinada estilo editorial -->
            <component :is="'style'">
                @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,500;1,600&display=swap');
            </component>

            <!-- Burbuja Frutiger Aero en tonos grises -->
            <div
                ref="bubbleRef"
                @click.stop="closeTribute"
                title="Clic para cerrar"
                style="opacity: 0;"
                class="aero-bubble relative w-80 h-80 sm:w-[25rem] sm:h-[25rem] rounded-full flex items-center justify-center p-10 text-center cursor-pointer select-none overflow-hidden"
            >
                <!-- Reflejo de luz grisáceo en expansión suave -->
                <span
                    ref="highlightRef"
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 rounded-full opacity-75"
                    style="background: radial-gradient(circle at 26% 22%, rgba(255, 255, 255, 0.85) 0%, rgba(229, 231, 235, 0.36) 28%, transparent 58%);"
                ></span>

                <!-- Brillo de borde gris metálico/acuoso -->
                <span
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 rounded-full"
                    style="box-shadow: inset 0 0 36px rgba(255, 255, 255, 0.65), inset 0 -18px 34px rgba(107, 114, 128, 0.22), inset 14px 10px 26px rgba(209, 213, 219, 0.28), inset -12px -8px 24px rgba(156, 163, 175, 0.2);"
                ></span>

                <!-- Texto en cursiva refinada en gris suave -->
                <p
                    class="relative z-10 italic font-semibold text-3xl sm:text-[2.15rem] leading-snug tracking-normal text-neutral-500 drop-shadow-[0_1px_8px_rgba(115,115,115,0.25)]"
                    style="font-family: 'Cormorant Garamond', Georgia, serif;"
                >
                    “En la amada memoria de Jesus Molina”
                </p>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
.aero-bubble {
    background:
        radial-gradient(circle at 25% 20%, rgba(255, 255, 255, 0.72), transparent 46%),
        radial-gradient(circle at 78% 76%, rgba(156, 163, 175, 0.26), transparent 54%),
        radial-gradient(circle at 74% 26%, rgba(229, 231, 235, 0.32), transparent 50%),
        radial-gradient(circle at 24% 80%, rgba(107, 114, 128, 0.2), transparent 52%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.38), rgba(212, 212, 216, 0.2));
    backdrop-filter: blur(20px) saturate(110%) brightness(1.02);
    -webkit-backdrop-filter: blur(20px) saturate(110%) brightness(1.02);
    border: 1.5px solid rgba(255, 255, 255, 0.82);
    box-shadow:
        0 28px 80px -12px rgba(64, 64, 64, 0.28),
        0 12px 36px -8px rgba(23, 23, 23, 0.18),
        0 0 48px rgba(163, 163, 163, 0.22);
}
</style>