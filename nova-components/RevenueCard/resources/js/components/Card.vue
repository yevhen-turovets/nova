<template>
    <card class="revenue-card bg-white carddark shadow rounded-lg p-4">
        <div v-if="error" class="text-red-500 dark:text-red-400">
            {{ error }}
        </div>
        <div
            v-else-if="!isDataLoaded"
            class="flex items-center justify-center h-full"
        >
            <p class="ff text-gray-700 dark:text-gray-300">Loading data...</p>
        </div>
        <div v-else class="flex flex-col h-full gap-3">
            <!-- First Row: Revenue Heading -->
            <div class="flex justify-between items-start">
                <h2
                    class="text-gray-700 dark:text-gray-200 text-lg leading-7 font-semibold heading_454C52 ff"
                >
                    Revenue
                </h2>
                <button
                    class="text-gray-400 text_9EA5AD"
                >
                    <svg
                        fill="none"
                        height="20"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        width="20"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <circle cx="12" cy="5" r="1"/>
                        <circle cx="12" cy="12" r="1"/>
                        <circle cx="12" cy="19" r="1"/>
                    </svg>
                </button>
            </div>

            <div
                class="flex justify-between items-center w-full bg-white carddark"
            >
                <!-- Gross and Net Volumes (left side) -->
                <div class="flex items-center space-x-8 chartInfo">
                    <div class="flex flex-col">
                        <div class="flex items-center space-x-2 mb-1">
                            <div
                                class="w-3 h-3 bg-0C52E9 rounded-sm rounded"
                            ></div>
                            <span
                                class="text-xs font-semibold ff"
                            >Gross Volume</span
                            >
                        </div>
                        <div class="flex items-baseline">
                            <span
                                class="text-2xl font-semibold dark:text-white ff"
                            >{{ grossRevenue.toLocaleString() }}</span
                            >
                            <span
                                :class="
                                    grossPercentageChange < 0
                                        ? 'text_F34141'
                                        : 'text_53B483'
                                "
                                class="ml-2 text-sm font-medium percChange"
                                style="position: relative; top: 7px"
                            >
                                <svg
                                    v-if="grossPercentageChange > 0"
                                    class="inline mr-1"
                                    fill="none"
                                    height="14"
                                    viewBox="0 0 6 14"
                                    width="6"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        clip-rule="evenodd"
                                        d="M2.64645 0.646447C2.84171 0.451184 3.15829 0.451184 3.35355 0.646447L5.85355 3.14645C6.04882 3.34171 6.04882 3.65829 5.85355 3.85355C5.65829 4.04882 5.34171 4.04882 5.14645 3.85355L3.5 2.20711V13C3.5 13.2761 3.27614 13.5 3 13.5C2.72386 13.5 2.5 13.2761 2.5 13V2.20711L0.853553 3.85355C0.658291 4.04882 0.341709 4.04882 0.146447 3.85355C-0.0488155 3.65829 -0.0488155 3.34171 0.146447 3.14645L2.64645 0.646447Z"
                                        fill="currentColor"
                                        fill-rule="evenodd"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    class="inline mr-1"
                                    fill="none"
                                    height="14"
                                    viewBox="0 0 8 14"
                                    width="8"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        clip-rule="evenodd"
                                        d="M4.00005 0.599998C4.33142 0.599998 4.60005 0.868628 4.60005 1.2V11.2721L6.16038 9.59173C6.38586 9.3489 6.7655 9.33484 7.00832 9.56032C7.25115 9.7858 7.26521 10.1654 7.03973 10.4083L4.43973 13.2083C4.3262 13.3305 4.16689 13.4 4.00005 13.4C3.83321 13.4 3.6739 13.3305 3.56038 13.2083L0.960375 10.4083C0.734894 10.1654 0.748954 9.7858 0.991781 9.56032C1.23461 9.33484 1.61425 9.3489 1.83973 9.59173L3.40005 11.2721V1.2C3.40005 0.868628 3.66868 0.599998 4.00005 0.599998Z"
                                        fill="currentColor"
                                        fill-rule="evenodd"
                                    />
                                </svg>
                                {{
                                    Math.abs(grossPercentageChange).toFixed(2)
                                }}% {{ lastPlaceholder }}
                            </span>
                        </div>
                    </div>
                    <svg
                        fill="none"
                        height="26"
                        viewBox="0 0 24 26"
                        width="24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M12 1L12 25"
                            stroke="#4B5563"
                            stroke-linecap="round"
                        />
                    </svg>
                    <div class="flex flex-col">
                        <div class="flex items-center space-x-2 mb-1">
                            <div
                                class="w-3 h-3 bg-E5E7EA dark:bg-gray-600 rounded-sm"
                                style="margin: 0px; border-radius: 4px"
                            ></div>
                            <span
                                class="text-xs font-semibold ff"
                            >Net Volume</span
                            >
                        </div>
                        <div class="flex items-baseline">
                            <span
                                class="text-2xl font-semibold dark:text-white ff"
                            >{{ netRevenue.toLocaleString() }}</span
                            >
                            <span
                                :class="
                                    netPercentageChange < 0
                                        ? 'text_F34141'
                                        : 'text_53B483'
                                "
                                class="ml-2 text-sm font-medium percChange"
                                style="position: relative; top: 7px"
                            >
                                <svg
                                    v-if="netPercentageChange > 0"
                                    class="inline mr-1"
                                    fill="none"
                                    height="14"
                                    viewBox="0 0 6 14"
                                    width="6"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        clip-rule="evenodd"
                                        d="M2.64645 0.646447C2.84171 0.451184 3.15829 0.451184 3.35355 0.646447L5.85355 3.14645C6.04882 3.34171 6.04882 3.65829 5.85355 3.85355C5.65829 4.04882 5.34171 4.04882 5.14645 3.85355L3.5 2.20711V13C3.5 13.2761 3.27614 13.5 3 13.5C2.72386 13.5 2.5 13.2761 2.5 13V2.20711L0.853553 3.85355C0.658291 4.04882 0.341709 4.04882 0.146447 3.85355C-0.0488155 3.65829 -0.0488155 3.34171 0.146447 3.14645L2.64645 0.646447Z"
                                        fill="currentColor"
                                        fill-rule="evenodd"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    class="inline mr-1"
                                    fill="none"
                                    height="14"
                                    viewBox="0 0 8 14"
                                    width="8"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        clip-rule="evenodd"
                                        d="M4.00005 0.599998C4.33142 0.599998 4.60005 0.868628 4.60005 1.2V11.2721L6.16038 9.59173C6.38586 9.3489 6.7655 9.33484 7.00832 9.56032C7.25115 9.7858 7.26521 10.1654 7.03973 10.4083L4.43973 13.2083C4.3262 13.3305 4.16689 13.4 4.00005 13.4C3.83321 13.4 3.6739 13.3305 3.56038 13.2083L0.960375 10.4083C0.734894 10.1654 0.748954 9.7858 0.991781 9.56032C1.23461 9.33484 1.61425 9.3489 1.83973 9.59173L3.40005 11.2721V1.2C3.40005 0.868628 3.66868 0.599998 4.00005 0.599998Z"
                                        fill="currentColor"
                                        fill-rule="evenodd"
                                    />
                                </svg>
                                {{ Math.abs(netPercentageChange).toFixed(2) }}%
                                {{ lastPlaceholder }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Dropdowns (right side) -->
                <div class="flex space-x-2 select-wrapper">
                    <CustomDropdown v-model="selectedPeriod"/>
                </div>
            </div>

            <!-- Third Row: Chart -->
            <div v-if="chartDataReady" class="flex-grow mt-6 chartContainer">
                <line-chart
                    :data="unwrappedChartData"
                    :options="chartOptions"
                />
            </div>
        </div>
    </card>
</template>

<script>
import {defineComponent, ref, computed, onMounted, watch, toRaw, onUnmounted} from "vue";
import {Line as LineChart} from "vue-chartjs";
import CustomDropdown from "./CustomDropdown.vue";
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement,
    Filler
} from "chart.js";

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement,
    Filler
);

export default defineComponent({
    components: {
        LineChart,
        CustomDropdown,
    },
    props: ["card"],
    setup(props) {
        const isDataLoaded = ref(false);
        const error = ref(null);
        const chartData = ref(null);
        const selectedPeriod = ref("year");

        const isDarkMode = ref(document.documentElement.classList.contains("dark"));

        const updateDarkMode = () => {
            isDarkMode.value = document.documentElement.classList.contains("dark");
        };

        const chartOptions = computed(() => ({
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                    labels: {
                        font: {
                            size: 20,
                            family: "Britti-Sans",
                        },
                        color: isDarkMode.value ? "#D1D5DB" : "#4B5563",
                    },
                },
                tooltip: {
                    mode: "index",
                    intersect: false,
                    backgroundColor: isDarkMode.value ? "#374151" : "#FFFFFF",
                    titleColor: isDarkMode.value ? "#D1D5DB" : "#1F2937",
                    bodyColor: isDarkMode.value ? "#D1D5DB" : "#4B5563",
                    borderColor: isDarkMode.value ? "#4B5563" : "#E5E7EB",
                },
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        font: {
                            size: 12,
                            family: "Britti-Sans",
                        },
                        color: isDarkMode.value ? "#D1D5DB" : "#4B5563",
                    },
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [2, 2],
                        color: isDarkMode.value ? "#383F45" : "#F6F7F9",
                    },
                    ticks: {
                        callback: function (value) {
                            return "" + value.toLocaleString();
                        },
                        font: {
                            size: 12,
                            family: "Britti-Sans",
                        },
                        color: isDarkMode.value ? "#D1D5DB" : "#4B5563",
                        maxTicksLimit: 8,
                        minTicksLimit: 6,
                    },
                },
            },
            elements: {
                point: {
                    radius: 0,
                },
                line: {
                    tension: 0.5,
                    borderWidth: 2,
                    // fill: true,
                },
            },
        }));

        const card = computed(() => {
            const options = toRaw(props.card.options);
            return options[selectedPeriod.value];
        });

        const grossRevenue = computed(() => card.value?.gross_amount || 0.0);
        const netRevenue = computed(() => card.value?.net_amount || 0.0);
        const grossPercentageChange = computed(
            () => card.value?.gross_percent_change || 0.0
        );
        const netPercentageChange = computed(
            () => card.value?.net_percent_change || 0.0
        );
        const lastPlaceholder = computed(
            () => card.value?.placeholder_last || "last year"
        );

        const grossGrowthClass = computed(() =>
            grossPercentageChange.value >= 0
                ? "text-green-500 dark:text-green-400"
                : "text-red-500 dark:text-red-400"
        );
        const netGrowthClass = computed(() =>
            netPercentageChange.value >= 0
                ? "text-green-500 dark:text-green-400"
                : "text-red-500 dark:text-red-400"
        );

        const chartDataReady = computed(
            () =>
                chartData.value &&
                chartData.value.labels &&
                chartData.value.datasets
        );

        const unwrappedChartData = computed(() => {
            if (!chartData.value) return null;
            return JSON.parse(JSON.stringify(chartData.value));
        });

        function getLabels(selectedPeriod) {
            const monthNames = [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "May",
                "Jun",
                "Jul",
                "Aug",
                "Sep",
                "Oct",
                "Nov",
                "Dec",
            ];
            if (selectedPeriod === "last_year") {
                const now = new Date();
                const startDate = new Date(
                    now.getFullYear() - 1,
                    now.getMonth(),
                    1
                ); // One year ago
                const endDate = new Date(now.getFullYear(), now.getMonth(), 1); // Current month

                const months = [];

                while (startDate <= endDate) {
                    months.push(monthNames[startDate.getMonth()]); // Add the month's abbreviation
                    startDate.setMonth(startDate.getMonth() + 1); // Move to the next month
                }

                return months;
            }

            if (selectedPeriod === "year") {
                return monthNames;
            }

            if (selectedPeriod === "today") {
                return [
                    "00:00",
                    "01:00",
                    "02:00",
                    "03:00",
                    "04:00",
                    "05:00",
                    "06:00",
                    "07:00",
                    "08:00",
                    "09:00",
                    "10:00",
                    "11:00",
                    "12:00",
                    "13:00",
                    "14:00",
                    "15:00",
                    "16:00",
                    "17:00",
                    "18:00",
                    "19:00",
                    "20:00",
                    "21:00",
                    "22:00",
                    "23:00",
                ];
            }

            return Array.from({length: 31}, (_, i) => i + 1);
        }

        function updateData() {
            try {
                if (!props.card) {
                    throw new Error("Card data is undefined");
                }

                const labels = getLabels(selectedPeriod.value);
                const grossMonthlyData = card.value.gross_monthly_data || [
                    110000, 190000, 150000, 140000, 150000, 155000, 100000,
                    160000, 170000, 180000, 190000, 195000,
                ];
                const netMonthlyData = card.value.net_monthly_data || [
                    100000, 120000, 130000, 135000, 140000, 150000, 155000,
                    160000, 165000, 170000, 180000, 185000,
                ];

                chartData.value = {
                    labels: labels,
                    datasets: [
                        {
                            label: "Gross Volume",
                            data: grossMonthlyData,
                            borderColor: "rgba(12, 82, 233, 1)",
                            fill: false,
                            // fill: true,
                            // backgroundColor: "rgba(12, 82, 233, 0.05)",
                        },
                        {
                            label: "Net Volume",
                            data: netMonthlyData,
                            borderColor: "rgba(206, 210, 214, 1)",
                            fill: false,
                        },
                    ],
                };

                isDataLoaded.value = true;
                error.value = null;
            } catch (err) {
                console.error("Error updating data:", err);
                error.value = `Error loading data: ${err.message}`;
                isDataLoaded.value = false;
            }
        }

        let observer = null;

        onMounted(() => {
            observer = new MutationObserver(updateDarkMode);
            observer.observe(document.documentElement, {attributes: true, attributeFilter: ["class"]});

            updateData();
        });

        onUnmounted(() => {
            if (observer) {
                observer.disconnect();
            }
        });

        watch(selectedPeriod, () => {
            console.log("Updated");
            updateData();
        });

        return {
            isDataLoaded,
            error,
            chartOptions,
            grossRevenue,
            netRevenue,
            grossPercentageChange,
            netPercentageChange,
            grossGrowthClass,
            netGrowthClass,
            lastPlaceholder,
            chartDataReady,
            unwrappedChartData,
            selectedPeriod,
            selectedNamedStatus: "unnamed",
            isDarkMode,
        };
    },
});
</script>

<style scoped>
.revenue-card {
    width: 100%;
    min-height: 400px;
    height: auto;
}

.revenue-card .flex.items-center svg {
    margin-left: 4px;
}

.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23454c52' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding: 8px 36px 8px 12px;
    border-radius: 8px;
}

.flex-grow {
    margin-top: 1rem;
}

.dark .carddark {
    background-color: #24292e;
}

.dark .form-select {
    color: #fafafa;
    background-color: #383f45;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23fafafa' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
}

@media (max-width: 768px) {
    .chartContainer {
        overflow-x: scroll;
        width: calc(100vw - 64px - 32px);
    }

    .revenue-card > div {
        width: calc(100vw - 64px - 32px);
    }

    .chartInfo {
        max-width: 65%;
        overflow: hidden;
    }

    .chartInfo span {
        word-wrap: break-word;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .chartInfo > div {
        flex: 1;
        overflow: hidden;
    }

    .chartInfo > div :last-child {
        flex-direction: column;
    }

    .percChange {
        top: 0 !important;
        margin: 0;
    }
}

@media (max-width: 374px) {
    .chartContainer,
    .revenue-card > div {
        width: calc(374px - 96px);
    }
}
</style>
