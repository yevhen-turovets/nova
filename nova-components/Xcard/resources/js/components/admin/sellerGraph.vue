<template>
    <div class="w-full">
        <div class="flex justify-between items-start p-4 mb-3 gap-2" style="padding-bottom: 0;">
            <h2
                class="blockTitle text-gray-700 dark:bg-white font-semibold heading_454C52 ff"
                style="font-size: 1.2rem; overflow: hidden; text-overflow: ellipsis;"
            >
                Customer Country
            </h2>

            <div class="flex items-start space-x-3">
                <div class="relative">
                    <CustomDropdown v-model="selectedTimePeriod" />
                </div>

                <button
                    class="text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-gray-400 text_9EA5AD"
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
        </div>

        <div class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-fixed">
                    <thead>
                    <tr class="tableHead border-b border-gray-200">
                        <th class="px-4 py-3 text-xs text-left text-gray-700 font-semibold" style="width: 66.66%;">
                            {{ listItemsName }}
                        </th>
                        <th class="px-4 py-3 text-xs text-right text-gray-700 font-semibold" style="width: 33.33%;">
                            Percent
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr
                        v-for="(country, index) in customerCountries"
                        :key="index"
                        class="tableRow border-b border-gray-200"
                    >
                        <td class="px-4 py-4 flex items-center">
                            <div class=" w-8 h-8 flex items-center justify-center mr-3 rounded-full overflow-hidden shrink-0">
                                <img :src="country.flag" alt="flag" class="w-8 h-8"/>
                            </div>
                            <div class="text-gray-700 font-bold">{{ country.name }}</div>
                        </td>

                        <td class="px-4 py-4 text-right text-gray-700 font-bold">
                            {{ country.amount }}%
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</template>

<script setup>
import {computed, ref} from 'vue';
import {MinusIcon} from "@heroicons/vue/24/solid";
import {lowerCase} from "lodash";
import CustomDropdown from "../CustomDropdown.vue";


const selectedTimePeriod = ref('all_time');

const props = defineProps(['data', 'card', 'config']);


// const customerCountries = ref([
//     {
//         name: 'United States',
//         amount: 81.05,
//         flag: 'https://flagcdn.com/w40/ua.jpg'
//     },
//     {
//         name: 'United Kingdom',
//         amount: 13.03,
//         flag: '/images/uk.png'
//     },
//     {
//         name: 'Germany',
//         amount: 3.98,
//         flag: '/images/germany.png'
//     },
//     {
//         name: 'Saudi Arabia',
//         amount: 1.94,
//         flag: '/images/saudi.png'
//     }
// ]);

const customerCountries = computed(() => {
    return props.data?.items[selectedTimePeriod.value]?.map((item) => {
        return {
            name: item.name,
            amount: item.percent,
            flag: `https://flagcdn.com/w40/${lowerCase(item.code)}.jpg`
        }
    }) ?? []
})

const listItemsName = computed(() => {
    return props.data?.list_items_name ?? 'Name'
})

</script>

<style scoped>
select option {
    width: min-content;
}
.tableRow:nth-child(odd) {
    background-color: #F9FAFB;
}

.text-gray-700 {
    color: #454c52;
}

.blockButton {
    background-color: #F6F7F9;
}

.tableRow:last-child {
    border-bottom: none !important;
}

html.dark .blockButton {
    background-color: #383f45;
    border-color: #383f45;
    color: white;
}

html.dark .blockTitle {
    color: white;
}

html.dark .tableHead {
    background-color: inherit;
    border-bottom: 1px solid #383F45;
}

html.dark .tableHead > th {
    color: white;
}

html.dark .tableHead > th:first-child {
    border-right: none;
}

html.dark .tableRow {
    border-bottom: 1px solid #383F45;
}

html.dark .tableRow td {
    color: #9EA5AD;
}

html.dark .tableRow td div {
    color: #9EA5AD;
}

.dark .tableRow:nth-child(odd) {
    background-color: inherit;
}

.dark .select-arrow svg {
    stroke: #9EA5AD;
}
</style>
