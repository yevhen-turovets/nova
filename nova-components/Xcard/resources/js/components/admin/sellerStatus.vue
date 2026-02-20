<template>
    <div class="w-full">

        <div class="flex justify-between items-start p-4 mb-3 gap-2" style="padding-bottom: 0;">
            <!-- Left-aligned Heading -->
            <h2
                class="blockTitle text-gray-700 dark:bg-white font-semibold heading_454C52 ff"
                style="font-size: 1.2rem; overflow: hidden; text-overflow: ellipsis;"
            >
                Status By Orders
            </h2>

            <!-- Right-aligned Select and Button -->
            <div class="flex items-start space-x-3">
                <!-- Styled Select Box -->
                <div class="relative">
                    <CustomDropdown v-model="selectedPeriodStatus" />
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
        <!-- Table Section -->
        <div class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-fixed">
                    <thead>
                    <tr class="tableHead border-b border-gray-200">
                        <th class="tableHeadCell px-4 py-3 text-xs text-left text-gray-700 font-semibold" style="width: 66.66%;">
                            {{ listItemsName }}
                        </th>
                        <th class="tableHeadCell px-4 py-3 text-xs text-right text-gray-700 font-semibold" style="width: 33.33%;">
                            Percent
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr
                        v-for="(status, index) in orderStatuses"
                        :key="index"
                        class="tableRow border-b border-gray-200"
                    >
                        <td class="px-4 py-4 flex items-center">
                            <div
                                class="bg-gray-200 rounded-full w-8 h-8 flex items-center justify-center mr-3"
                                :class="status.divClass"
                            >
                                <component :is="status.icon" class="w-5 h-5 text-current"
                                           :style="'color:'+status.iconClass+';'"></component>
                            </div>
                            <div class="text-gray-700 font-bold">{{ status.name }}</div>
                        </td>

                        <td class="px-4 py-4 text-right text-gray-700 font-bold">
                            {{ status.amount }}%
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, computed} from 'vue';
import {
    CheckIcon,
    ArrowPathIcon,
} from '@heroicons/vue/24/solid';

import CustomDropdown from "../CustomDropdown.vue";

import {
    XCircleIcon,
    MinusCircleIcon
} from '@heroicons/vue/24/outline';

import {replace, capitalize} from 'lodash'

const selectedNamedStatus = ref('unnamed');
const selectedPeriodStatus = ref('all_time');

const props = defineProps(['data', 'card', 'config']);


const orderStatusesData = {
    cancelled: {
        divClass: 'redB',
        icon: XCircleIcon,
        iconClass: "#F34141",
        name: 'Cancelled',
    },
    completed: {
        divClass: 'greenB',
        icon: CheckIcon,
        iconClass: "#53B483",
        name: 'Completed',
    },
    incomplete: {
        divClass: 'blueB',
        icon: ArrowPathIcon,
        iconClass: "#0A40B6",
        name: 'Processing',
    }
}

const orderStatuses = computed(() => {
    return Object.entries(props.data?.items[selectedPeriodStatus.value])?.map(([status, count]) => {
        return {
            name: orderStatusesData[status]?.name ?? capitalize(replace(status, '_', ' ')),
            amount: count,
            divClass: orderStatusesData[status]?.divClass ?? 'grayB',
            icon: orderStatusesData[status]?.icon ?? MinusCircleIcon,
            iconClass: orderStatusesData[status]?.iconClass ?? "#F34141",
        }
    }) ?? []
})

const listItemsName = computed(() => {
    return props.data?.list_items_name ?? 'Name'
})

// const orderStatuses = ref([
//     {
//         name: 'Completed',
//         amount: 61.05,
//         divClass: 'greenB',
//         icon: CheckIcon,
//         iconClass: "#53B483"
//     },
//     {
//         name: 'Processing',
//         amount: 33.03,
//         divClass: 'blueB',
//         icon: ArrowPathIcon,
//         iconClass: "#0A40B6"
//
//     },
//     {
//         name: 'Cancelled',
//         amount: 5.98,
//         divClass: 'redB',
//         icon: XCircleIcon,
//         iconClass: "#F34141"
//     },
//     // {
//     //     name: 'Custom_Status_Name',
//     //     amount: 3.94,
//     //     divClass: 'grayB',
//     //     icon: MinusIcon,
//     //     iconClass: "#F34141"
//     // },
// ]);
</script>


<style scoped>
/* Style improvements */

.text-gray-700 {
    color: #454c52;
}

.tableRow:nth-child(odd) {
    background-color: #F9FAFB;
}

.greenB {
    background-color: #D9F9E6;
}

.blueB {
    background-color: #9EB9F4;
}

.grayB {
    background-color: #FDE9E9;

}

.redB {
    background-color: #FDE9E9;
}

.tableRow:last-child {
    border-bottom: none !important;
}

.blockButton {
    background-color: #F6F7F9;
}


html.dark .blockTitle {
    color: white;
}

html.dark .blockButton {
    background-color: #383f45;
    border-color: #383f45;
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
