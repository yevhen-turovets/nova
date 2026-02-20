<template>
    <div class="rounded-lg shadow-md w-full">
        <!-- Header with Tabs -->
        <div
            class="flex justify-between items-start p-4 mb-8"
            style="padding-bottom: 0"
        >
            <h2
                class="blockTitle text-gray-700 font-semibold text-lg heading_454C52"
                style="font-size: 1.2rem"
            >
                Orders by {{ currentChart.singular_label }}
            </h2>
            <button
                class="text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-gray-400"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="12" cy="5" r="1"/>
                    <circle cx="12" cy="12" r="1"/>
                    <circle cx="12" cy="19" r="1"/>
                </svg>
            </button>
        </div>

        <!-- Tabs -->
        <div class="mb-6 switch-button">
            <button class="switch-button-option font-semibold category-btn" :class="{'active': selectedType === 'categories'}"
                        @click="selectedType = 'categories'">Category</button>
            <button class="switch-button-option font-semibold product-btn" :class="{'active': selectedType === 'products'}"
                        @click="selectedType = 'products'">Product</button>
            <div class="switch-button-slider"></div>
        </div>

        <!-- Donut Chart -->
        <div
            class="doughnut-container flex justify-center items-center relative mb-6 px-4"
            v-if="numberOfOrders > 0"
        >
            <!--            <div class="doughnut-container">-->
            <!--                <canvas id="donutChart"></canvas>-->
            <!--                <div class="doughnut-center-text">-->
            <!--                    <div class="text-gray-600 font-medium text-xs">TOP 3 Categories</div>-->
            <!--                    <div class="text-gray-800 font-bold text-2xl">2,464</div>-->
            <!--                </div>-->
            <!--            </div>-->
            <Doughnut
                v-if="chartData"
                :data="chartData"
                :options="chartOptions.options"
            />
            <div class="doughnut-center-text flex flex-col px-2">
                <div class="text-gray-600 font-semibold text-xxs">
                    TOP 3 {{ currentChart.label }}
                </div>
                <div class="text-gray-800 font-semibold text-3xl">{{ numberOfOrders }}</div>
            </div>
        </div>

        <!-- Legend -->
        <div v-if="numberOfOrders > 0" class="doughnut-legend flex text-sm px-4 justify-between gap-2 mb-6">
            <div
                v-for="(item, index) in currentChart.items"
                :key="index"
                class="legend-item flex items-center gap-2 flex-1"
            >
                <span
                    :style="{ backgroundColor: colors[index] }"
                    class="shrink-0 w-2 h-2 inline-block rounded-full"
                ></span>
                <span class="text-xs legend-text">{{ item.name }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import {onMounted, ref, computed, watch} from "vue";
import {
    Chart,
    DoughnutController,
    ArcElement,
    Tooltip,
    Legend,
} from "chart.js";
import {Doughnut} from "vue-chartjs";
import ChartDataLabels from "chartjs-plugin-datalabels";

Chart.register(
    DoughnutController,
    ArcElement,
    Tooltip,
    Legend,
    ChartDataLabels
);

const props = defineProps(["data", "card", "config"]);
console.log(props.data, 'DATA')
const selectedType = ref("categories");
const theme = ref(localStorage.getItem("novaTheme") || "light");

const currentChart = computed(() => {
    return props.data?.types[selectedType.value] ?? null
});

const numberOfOrders = computed(() => {
    return currentChart.value?.items.reduce((acc, item) => acc + item.order_count, 0) ?? 0;
})

const colors = ["#CB0808", "#F78500", "#E8008B"];

const chartData = ref(null);

const chartOptions = computed(() => {
    return {
        type: "doughnut",
        options: {
            cutout: "68%",
            title: {
                display: true,
                text: "Chart.js Doughnut Chart",
            },
            plugins: {
                tooltip: {enabled: true},
                legend: {
                    display: false,
                    // position: "bottom",
                    // labels: {
                    //     color: theme.value === "dark" ? "#9EA5AD" : "#454c52",
                    //     boxHeight: 6,
                    //     usePointStyle: true,
                    //     // pointStyleWidth: 6,
                    //     boxWidth: 6,
                    // },
                },
                datalabels: {
                    color: (context) => {
                        return (
                            context.dataset.backgroundColor[
                                context.dataIndex
                                ] || "#000"
                        );
                    },
                    backgroundColor: "#fff",
                    borderRadius: 50,
                    font: {weight: "bold", size: 12},
                    padding: 14,
                    formatter: (value, context) => {
                        const dataset = context.chart.data.datasets[0].data;
                        const total = dataset.reduce((sum, num) => sum + num, 0);
                        const percent = ((value / total) * 100).toFixed(0);
                        return `${percent}%`;
                    },
                    anchor: "center",
                    align: "center",
                },
            },
        },
    };
});

onMounted(() => {
    window.addEventListener("storage", (e) => {
        if (e.key === "novaThemes") {
            const newTheme = e.newValue;
            theme.value = newTheme;
        }
    });
});

watch(currentChart, (newChart) => {
    if (newChart) {
        chartData.value = {
            labels: newChart?.items?.map((item) => item.name) ?? [],
            datasets: [
                {
                    data: newChart?.items?.map((item) => item.order_count) ?? [],
                    backgroundColor: colors,
                    offset: 0,
                    hoverOffset: 10,
                    borderWidth: 0,
                    radius: "90%",
                },
            ],
        };
    }
}, {
    immediate: true
})

</script>

<style scoped>
.text-xxs {
    font-size: 10px;
}

.doughnut-container {
    position: relative;
    width: 100%;
    height: 200px;
}

.doughnut-center-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

.doughnut-legend {
    justify-content: space-around;
}

.dark .doughnut-center-text div {
    color: #fff;
}

.legend-item {
    min-width: 0;
}

.legend-text {
    overflow: hidden;
    text-overflow: ellipsis;
}

html.dark .blockTitle {
    color: white;
}

canvas {
    filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.2));
}

.switch-button {
    display: flex;
    gap: 12px;
  align-items: center;
  position: relative;
  background: #F6F7F9;
  padding: 4px;
  margin-left: 1rem;
  margin-right: 1rem;
  border-radius: 8px;
  font-size: 14px;
  overflow: hidden;
  text-align: center;
}

.dark .switch-button {
    background: #383f45;
}

.switch-button-option {
  flex: 1;
  border: none;
  background: transparent;
  padding: 3px 9px;
  cursor: pointer;
  font-size: inherit;
  position: relative;
  z-index: 2;
}

.dark .switch-button-option {
    color: white;
}

.switch-button-slider {
  position: absolute;
  left: 4px;
  top: 50%;
  width: calc(50% - 4px);
  height: 26px;
  background: #fff;
  border-radius: 8px;
  transition: transform 300ms ease;
  z-index: 1;
}

.switch-button-option.active {
    color :var(--primary-blue);
}

.switch-button-option.active.product-btn ~ .switch-button-slider {
  transform: translateX(100%) translateY(-50%);
}

.switch-button-option.active.category-btn ~ .switch-button-slider {
  transform: translateX(0) translateY(-50%);
}

.dark .switch-button-slider {
    background: var(--dark-card);
}
</style>
