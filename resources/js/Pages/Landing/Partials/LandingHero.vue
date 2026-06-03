<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import gsap from 'gsap';

const titleRef = ref(null);
const subtitleRef = ref(null);
const ctaRef = ref(null);
const canvasRef = ref(null);

let animationId = null;
let ctx = null;
let particles = [];
let width = 0;
let height = 0;
let mouseX = 0;
let mouseY = 0;
let onResize = null;
let onMouseMove = null;

class Particle3D {
    constructor(x, y, z) {
        this.x = x;
        this.y = y;
        this.z = z;
        this.vx = (Math.random() - 0.5) * 0.15;
        this.vy = (Math.random() - 0.5) * 0.15;
        this.vz = (Math.random() - 0.5) * 0.15;
        this.size = Math.random() * 3 + 1;
        this.color = Math.random() > 0.5 ? '#f43f5e' : '#10b981';
    }

    update() {
        this.x += this.vx;
        this.y += this.vy;
        this.z += this.vz;

        const boundX = width * 0.5;
        const boundY = height * 0.5;

        if (this.x < -boundX || this.x > width + boundX) this.vx *= -1;
        if (this.y < -boundY || this.y > height + boundY) this.vy *= -1;
        if (this.z < -80 || this.z > 80) this.vz *= -1;

        const dx = mouseX - this.x;
        const dy = mouseY - this.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 60) {
            this.vx += dx * 0.0003;
            this.vy += dy * 0.0003;
        }

        this.vx += (Math.random() - 0.5) * 0.04;
        this.vy += (Math.random() - 0.5) * 0.04;
        this.vz += (Math.random() - 0.5) * 0.02;

        this.vx *= 0.99;
        this.vy *= 0.99;
        this.vz *= 0.99;
    }

    draw(context) {
        const perspective = 500 / (500 + this.z);
        const x2d = this.x * perspective + width / 2;
        const y2d = this.y * perspective + height / 2;
        const size2d = this.size * perspective;

        if (x2d > -50 && x2d < width + 50 && y2d > -50 && y2d < height + 50) {
            context.beginPath();
            context.arc(x2d, y2d, size2d, 0, Math.PI * 2);
            context.fillStyle = this.color;
            context.fill();

            context.beginPath();
            context.arc(x2d, y2d, size2d * 1.8, 0, Math.PI * 2);
            context.fillStyle = this.color === '#f43f5e' ? 'rgba(244, 63, 94, 0.12)' : 'rgba(16, 185, 129, 0.12)';
            context.fill();
        }
    }
}

const initCanvas = () => {
    const canvas = canvasRef.value;
    if (!canvas) return;
    ctx = canvas.getContext('2d');

    onResize = () => {
        const rect = canvas.parentElement.getBoundingClientRect();
        width = rect.width;
        height = rect.height;
        canvas.width = width;
        canvas.height = height;

        particles = [];
        for (let i = 0; i < 60; i++) {
            particles.push(
                new Particle3D((Math.random() - 0.5) * width * 0.8, (Math.random() - 0.5) * height * 0.8, (Math.random() - 0.5) * 60)
            );
        }
    };

    onMouseMove = (e) => {
        const rect = canvas.getBoundingClientRect();
        mouseX = e.clientX - rect.left - width / 2;
        mouseY = e.clientY - rect.top - height / 2;
    };

    window.addEventListener('resize', onResize);
    window.addEventListener('mousemove', onMouseMove);
    onResize();

    const animate = () => {
        if (!ctx) return;
        ctx.clearRect(0, 0, width, height);

        particles.forEach((particle) => {
            particle.update();
            particle.draw(ctx);
        });

        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dz = particles[i].z - particles[j].z;
                const dist = Math.sqrt(dx * dx + dy * dy + dz * dz);

                if (dist < 230) {
                    const opacity = 0.35 * (1 - dist / 200);
                    ctx.beginPath();
                    ctx.moveTo((particles[i].x * 500) / (500 + particles[i].z) + width / 2, (particles[i].y * 500) / (500 + particles[i].z) + height / 2);
                    ctx.lineTo((particles[j].x * 500) / (500 + particles[j].z) + width / 2, (particles[j].y * 500) / (500 + particles[j].z) + height / 2);
                    ctx.lineWidth = 1.2;
                    ctx.strokeStyle = `rgba(244, 63, 94, ${opacity})`;
                    ctx.stroke();
                }
            }
        }
        animationId = requestAnimationFrame(animate);
    };
    animate();
};

onMounted(() => {
    initCanvas();
    gsap.fromTo(titleRef.value, { y: 28, opacity: 0 }, { y: 0, opacity: 1, duration: 1, ease: 'power3.out' });
    gsap.fromTo(subtitleRef.value, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.9, delay: 0.15, ease: 'power3.out' });
    gsap.fromTo(ctaRef.value, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.9, delay: 0.3, ease: 'power3.out' });
});

onUnmounted(() => {
    if (onResize) window.removeEventListener('resize', onResize);
    if (onMouseMove) window.removeEventListener('mousemove', onMouseMove);
    if (animationId) cancelAnimationFrame(animationId);
});
</script>

<template>
    <section id="inicio" class="relative min-h-screen flex items-center justify-center px-6 pt-24 pb-36">
        <canvas ref="canvasRef" class="absolute inset-0 w-full h-full pointer-events-none opacity-90" />
        <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-[#FAF8F6]/50 to-[#FAF8F6] pointer-events-none" />

        <div class="relative z-10 max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 border border-[#2D6A4F]/30 bg-[#ECFDF5] text-[#166534] text-xs font-semibold px-3 py-1.5 mb-8 shadow-sm">
                <span class="w-1.5 h-1.5 bg-[#2D6A4F] animate-pulse" />
                KYC · Contratos IA · Squads verificados
            </div>

            <h1 ref="titleRef" class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-tight leading-[1.1] mb-6">
                <span class="texto-animado">
                    Conecta empresas con<br />equipos listos<br />para construir.
                </span>
            </h1>

            <p ref="subtitleRef" class="text-lg md:text-xl text-slate-600 max-w-2xl mx-auto mb-10 leading-relaxed">
                Guayaba es el marketplace donde contratas squads completos — no freelancers aislados — con
                verificación de identidad, matching inteligente y contratos asistidos por IA.
            </p>

            <div ref="ctaRef" class="flex flex-col sm:flex-row gap-3 justify-center items-center">
                <Link :href="route('register')" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 bg-[#E85D75] hover:bg-[#D94F6A] text-white font-semibold px-7 py-3.5 transition-all shadow-lg shadow-[#E85D75]/35">
                    Empezar gratis
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </Link>
                <a href="#publico" class="w-full sm:w-auto inline-flex justify-center border-2 border-slate-200 bg-white hover:border-[#E85D75]/50 hover:bg-rose-50/50 text-slate-700 font-medium px-7 py-3.5 transition-colors shadow-sm">
                    Ver cómo funciona
                </a>
            </div>

            <div class="mt-14 grid grid-cols-3 gap-4 max-w-xl mx-auto">
                <div class="bg-rose-100 border-2 border-[#E85D75] p-4 shadow-md text-center">
                    <p class="text-2xl font-bold text-[#C9435E]">Squads</p>
                    <p class="text-xs text-rose-900/70 mt-1 font-medium">Equipos cohesionados</p>
                </div>
                <div class="bg-violet-100 border-2 border-violet-500 p-4 shadow-md text-center">
                    <p class="text-2xl font-bold text-violet-700">IA</p>
                    <p class="text-xs text-violet-900/70 mt-1 font-medium">Proyectos y contratos</p>
                </div>
                <div class="bg-emerald-100 border-2 border-[#2D6A4F] p-4 shadow-md text-center">
                    <p class="text-2xl font-bold text-[#1B4332]">KYC</p>
                    <p class="text-xs text-emerald-900/70 mt-1 font-medium">Perfiles verificados</p>
                </div>
            </div>
        </div>
    </section>
</template>