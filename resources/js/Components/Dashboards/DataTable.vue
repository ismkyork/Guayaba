<script setup>
defineProps({
    title: String,
    headers: Array,
    rows: Array,
    emptyMessage: {
        type: String,
        default: 'No hay datos disponibles'
    }
});
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 ease-out hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)]">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-black text-xl tracking-tighter uppercase">{{ title }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-300 bg-slate-50">
                        <th v-for="header in headers" :key="header" 
                            class="text-left py-3 px-5 text-slate-600 text-xs font-black uppercase tracking-wider">
                            {{ header }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <slot name="row" :row="row" v-for="row in rows" :key="row.id" />
                    <tr v-if="rows?.length === 0">
                        <td :colspan="headers.length" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider">
                            {{ emptyMessage }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>