<template>
    <div class="sales-card bg-white carddark rounded-lg p-4 overflow-x-hidden" :class="{
        'seller-card': isSeller
    }" style="padding-top:1.2rem;">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-gray-700 dark:bg-white font-semibold heading_454C52 ff truncate" style="font-size: 1.2rem;">
                {{ cardHeading }}
            </h2>

            <button class="text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-gray-400 text_9EA5AD">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="5" r="1"/>
                    <circle cx="12" cy="12" r="1"/>
                    <circle cx="12" cy="19" r="1"/>
                </svg>
            </button>
        </div>
        <p class="text-xs mb-1 text_9EA5AD dark:text-gray-400 ff greyfg">{{
                placeholder_range
            }}</p>
        <h1 class="text-3xl text-gray-800 dark:text-gray-100 font-semibold mb-2 heading_454C52 ff"
            style="margin-top:16px; font-size: 1.6rem;">{{ cardSales.toLocaleString() }}</h1>
        <p v-if="trend !== null && placeholder_last !== null" class="text-sm flex items-center">
            <svg v-if="trend === '1'" fill="none" height="20" viewBox="0 0 24 24" width="20"
                 xmlns="http://www.w3.org/2000/svg">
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
            <span :class="trend === '1' ? 'text_53B483' : 'text_F34141'" class="ml-1 font-medium"
                  style="font-family: 'Britti-Sans', sans-serif !important;">{{
                    Math.abs(cardGrowth).toFixed(1)
                }}%</span>
            <span class="text-gray-500 dark:text-gray-400 ml-1 text_9EA5AD ff greyfg">vs {{ placeholder_last }}</span>
        </p>
        <div v-if="cardSalesSecond !== null" class="flex items-center gap-2">
            <span class="text-xl ff">{{ cardSalesSecond }}</span>
            <span class="greyfg inline-block truncate">{{ cardSalesSecondLabel }}</span>
        </div>
    </div>
</template>

<script>
import {ref, onMounted} from 'vue';

export default {
    props: ['card'],

    setup(props) {
        const cardSales = ref(props.card.data.sales || 0);
        const cardGrowth = ref(props.card.data.growth ?? 0.0);
        const cardHeading = ref(props.card.data.cardHeading || 'Today Sales');
        const trend = ref(props.card.data.trend || '0');
        const placeholder_last = ref(props.card.data.placeholder_last || null);
        const placeholder_range = ref(props.card.data.placeholder_range || 'Dec 31');
        const cardSalesSecond = ref(props.card.data.sales_second || null);
        const cardSalesSecondLabel = ref(props.card.data.sales_second_label || null);
        const isSeller = ref(props.card.data.isSellerClass || false);

        onMounted(() => {
            console.log('Card data received:', props.card);
        });

        return {
            cardSales,
            cardGrowth,
            cardHeading,
            trend,
            placeholder_last,
            placeholder_range,
            isSeller,
            cardSalesSecond,
            cardSalesSecondLabel
        };
    }
};
</script>

<style scoped>
.sales-card {
    width: 100%;
    box-shadow: 0 1px 4px 0 rgba(12, 12, 13, 0.15);
}

.dark .ff {
    color: white;
}

.dark .greyfg {
    color: #9EA5AD;
}

.dark .carddark {
    background-color: #24292E;
}
</style>
