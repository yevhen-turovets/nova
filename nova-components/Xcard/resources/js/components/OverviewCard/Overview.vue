<script setup>
// You can define any props or data you need to display dynamic values here

import {computed} from "vue";

const props = defineProps({
    revenueIncrease: {
        type: String,
        default: '+0',
    },
    percentageIncrease: {
        type: String,
        default: '0%',
    },
    config: {
        type: Object
    },
});

const title = computed(() => {
    return props.config?.config?.data?.title || "Overview";
})

const percentageIncreaseNumber = computed(() => {
    return props.config?.config?.data?.percentageIncrease ?? 0
})

const revenueIncreaseNumber = computed(() => {
    return props.config?.config?.data?.revenueIncrease ?? 0
})

const percentageIncrease = computed(() => {
    return props.config?.config?.data?.percentageIncrease ? `${props.config?.config?.data?.percentageIncrease}%` : '0%'
})

const revenueIncreaseCurrency = computed(() => {
    return props.config?.config?.data?.revenueIncreaseCurrency ?? '0'
})

const revenueIncrease = computed(() => {
    if (props.config?.config?.data?.revenueIncrease) {
        if (props.config?.config?.data?.revenueIncrease > 0) {
            return `+${revenueIncreaseCurrency.value}`
        }
        if (props.config?.config?.data?.revenueIncrease < 0) {
            return `${revenueIncreaseCurrency.value}`
        }

    }
    return revenueIncreaseCurrency.value
})

</script>

<template>
    <div class="overview">
        <!-- Title -->
        <h2 class="overview-title text-3xl font-semibold mb-3">{{ title }}</h2>

        <!-- Summary text -->
        <p class="overview-summary">
            You’ve made <span :class="{
                'positive-change' : true,
                'negative-change':  revenueIncreaseNumber < 0
            }">{{ revenueIncrease }}</span> {{ revenueIncreaseNumber < 0 ? 'less' : 'more' }} than last month,
            that’s a
            <span :class="{
                'positive-change': true,
                 'negative-change':  percentageIncreaseNumber < 0
            }">{{ percentageIncrease }}</span> {{ percentageIncreaseNumber < 0 ? 'decrease' : 'increase' }}
        </p>
    </div>
</template>

<style scoped>
/* Title styling */
.overview-title {
    color: #454C52; /* Slightly dark gray */
    font-family: "Inter", sans-serif !important;
    line-height: 38px;
}

/* Summary text styling */
.overview-summary {
    font-size: 1rem;
    color: #9EA5AD;
}

/* Positive revenue change styling */
.positive-change {
    color: #28a745; /* Green color for positive values */
    font-weight: 500;
}

.negative-change {
    color: #F34141 !important;
}

/* Percentage change styling */
.percentage-change {
    color: #17a2b8; /* Slightly teal blue for percentage */
    font-weight: 500;
}

.dark .overview-title {
    color: white;
}
</style>
