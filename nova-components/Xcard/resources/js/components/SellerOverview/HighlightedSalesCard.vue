<template>
    <div
        class="sales-card rounded-lg p-4 carddark"
        :style="{ paddingTop: '1.2rem', backgroundColor: data.highlighted || (isDarkMode ? '#24292E' : '#ffffff') }"
        :class="{ 'text-white': data.highlighted, 'bg-white carddark': !data.highlighted }"
    >
        <div class="flex justify-between items-center mb-2">
            <h2
                class="font-semibold heading_454C52 ff"
                :style="{ fontSize: '1.2rem', color: data.highlighted ? '#ffffff' : (isDarkMode ? '#ffffff' : '#454C52') }"
            >
                {{ data.heading }}
            </h2>

            <button :class="data.highlighted ? 'text-white' : 'text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-gray-400 text_9EA5AD'">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="5" r="1"/>
                    <circle cx="12" cy="12" r="1"/>
                    <circle cx="12" cy="19" r="1"/>
                </svg>
            </button>
        </div>

        <p class="text-xs mb-1 ff greyfg" :style="{ fontWeight: 700, color: data.highlighted ? '#ffffff' : (isDarkMode ? '#9EA5AD' : '#9EA5AD') }">
            {{ data.range }}
        </p>

        <h1
            class="text-3xl font-semibold mb-2 heading_454C52 ff"
            :style="{ marginTop: '16px', fontSize: '1.6rem', color: data.highlighted ? '#ffffff' : (isDarkMode ? '#ffffff' : '#454C52') }"
        >
            {{ data.stats }}
        </h1>

        <p class="text-sm flex items-center">
            <svg v-if="parseFloat(data.change) > 0" fill="none" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
                <g stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <path d="m3 17 6-6 4 4 8-8" stroke="#53B483"/>
                    <path d="m17 7h4v4" stroke="#53B483"/>
                </g>
            </svg>
            <svg v-else fill="none" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
                <g stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <path d="m3 7 6 6 4-4 8 8" stroke="#F34141"/>
                    <path d="m17 17h4v-4" stroke="#F34141"/>
                </g>
            </svg>
            <span :class="parseFloat(data.change) > 0 ? 'text_53B483' : 'text_F34141'" class="ml-1 font-medium" style="font-family: 'Britti-Sans', sans-serif !important;">
                {{ Math.abs(data.change).toFixed(1) }}%
            </span>
            <span :class="{ 'text-white': data.highlighted, 'text-gray-500 dark:text-gray-400': !data.highlighted }" class="ml-1 text_9EA5AD ff greyfg">
                vs {{ data.vs }}
            </span>
        </p>
    </div>
</template>

<script setup>
const props = defineProps(['data']);
import { computed } from 'vue';
const isDarkMode = computed(() => window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
</script>

<style scoped>
.sales-card {
    width: 100%;
    max-width: 414px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.dark .sales-card {
    box-shadow: 0 1px 3px 0 rgba(255, 255, 255, 0.1), 0 1px 2px 0 rgba(255, 255, 255, 0.06);
}
.text_53B483 {
    color: #53B483;
}

.text_9EA5AD {
    color: #9EA5AD;
}

.text_F34141 {
    color: #F34141;
}
</style>
