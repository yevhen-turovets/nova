<template>
    <div :class="isSeller ? 'isSeller' : ''" class="card-details bg-white carddark rounded-lg p-4">
        <div :class="cardHeader === 'General' ? 'general-card' : ''" class="flex justify-between items-center mb-3">
            <h2 class="text-gray-700 dark:bg-white font-semibold heading_454C52 left-border ff">
                {{ cardHeader }}
            </h2>
        </div>
        <div v-for="parentItem in preparedItems" :class="cardHeader === 'General' ? 'general-card' : ''">
            <!--Upper items -->
            <div v-if="
                showUpper &&
                parentItem.upperItems &&
                Object.keys(parentItem.upperItems).length
            " class="flex flex-col gap-3 mb-6">
                <div v-for="childItem in parentItem.upperItems" :key="childItem.id" class="product-card">
                    <img :src="productImageUrl(childItem.icon)" alt="Product Image"
                         class="product-img"/>
                    <div>
                        <h1 class="font-semibold product-name">
                            {{ childItem.product_name }} (×{{ childItem.qty }})
                        </h1>
                        <span class="price">{{ childItem.price }}
                            <span v-if="childItem.qty > 1"> × {{ childItem.qty }}</span>
                        </span>
                        <span class="ml-2 text-green font-semibold">In Stock</span>
                    </div>
                </div>
            </div>

            <!--Main content -->
            <div v-if="parentItem.product_name"
                 class="text-gray-700 dark:bg-white heading_454C52 ff min-w-0 truncate font-semibold mb-2">
                {{ parentItem.value }}
            </div>
            <div v-if="parentItem.title" class="flex mb-2 min-w-0">
                <span v-if="parentItem.title"
                      class="custom-width text-gray-700 dark:bg-white heading_454C52 ff min-w-0 truncate">{{
                        parentItem.title
                    }}
                </span>
                <span v-if="parentItem.value" class="ml-1 font-semibold break-word">
                    : <span class="ml-1 font-semibold break-word"> {{ parentItem.value }}</span>
                    <span v-if="parentItem.price && +parentItem.price.replace(/[^\d.-]/g, '')" :class="Math.sign(parentItem.price.replace(/[^\d.-]/g, '')) === -1
                        ? 'text-red-600'
                        : 'text-green-600'
                        " class="ml-1 font-semibold">
                        ({{ parentItem.price ? parentItem.price : '0.00' }})</span>
                </span>
                <div v-if="parentItem.items" class="flex flex-col">
                    <span v-for="item in parentItem.items" class="ml-1 font-semibold break-word">
                        : <span class="ml-1 font-semibold break-word"> {{ item.value }}</span>
                        <span v-if="item.price && +item.price.replace(/[^\d.-]/g, '')" :class="Math.sign(item.price.replace(/[^\d.-]/g, '')) === -1
                            ? 'text-red-600'
                            : 'text-green-600'
                            " class="ml-1 font-semibold">
                            ({{ item.price ? item.price : '0.00' }})</span>
                    </span>
                </div>
            </div>
            <span v-if="parentItem.separator" class="down-section flex"></span>

            <!-- Down items-->
            <div v-if="showDown && parentItem.downItems?.length">
                <div v-for="childItem in parentItem.downItems" :key="childItem.id" class="min-w-0">
                    <span class="truncate custom-width min-w-0 text-gray-700 dark:bg-white heading_454C52 ff">
                        {{ childItem.title }}
                    </span>
                    <span :class="Math.sign(childItem.price.replace(/[^\d.-]/g, '')) === -1 ? 'text-red-600' : 'text-green-600'"
                          class="ml-1 text-gray-700 dark:text-gray-300 font-semibold min-w-0">
                        <span class="text-gray-700"> : </span> {{
                            childItem.price ? childItem.price : '0.00'
                        }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {defineProps, ref, watch} from "vue";

const props = defineProps({
    cardHeader: {
        type: String,
        required: true,
    },
    items: {
        type: Array,
        required: true,
    },
    showDown: {
        type: Boolean,
    },
    showUpper: {
        type: Boolean,
    },
    isSeller: {
        type: Boolean
    }
});

const preparedItems = ref([]);

function groupItemsWithinSeparators(items) {
    let result = [];
    let section = [];

    items.forEach(item => {
        if (item.separator) {
            if (section.length) {
                result.push(...prepareItems(section));
                section = [];
            }
            result.push(item);
        } else {
            section.push(item);
        }
    });

    if (section.length) {
        result.push(...prepareItems(section));
    }

    return result;
}

const prepareItems = (arr) => {
    let outputArray = [];

    if (!arr || arr.length === 0) return outputArray;

    for (let item of arr) {
        if (item.title && outputArray.some(i => i.title === item.title)) {
            continue;
        }

        if (item.title && arr.filter(i => i.title === item.title).length > 1) {
            const newObject = {
                title: item.title,
                items: arr.filter(i => i.title === item.title)
                    .map(i => ({value: i.value, price: i.price}))
            };
            outputArray.push(newObject);
        } else {
            outputArray.push(item);
        }
    }

    return outputArray;
}

const productImageUrl = (icon) => {
    if (typeof icon === "string" && icon.startsWith("http")) {
        return icon;
    }

    return icon ? `/storage/${icon}` : 'https://placehold.co/600x400';
};

watch(() => props.items, (newItems) => {
    if (newItems && newItems.length > 0) {
        preparedItems.value = groupItemsWithinSeparators(newItems);
    }
}, {immediate: true});
</script>

<style scoped>
.product-name {
    font-size: 16px;
    line-height: 24px;
}

.custom-width {
    max-width: 45%;
    min-width: 45%;
}

.text-green {
    color: #53b483;
}

.card-details {
    flex: 1;
    width: 100%;
    min-width: 200px;
    background: #fcfcfc;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    height: fit-content;
    max-height: 700px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #ccc transparent;
}

.product-card {
    display: flex;
    align-items: center;
    gap: 24px;
    background: #f6f7f9;
    border-radius: 8px;
    padding: 12px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.left-border {
    border-left: 3px solid #0C52E9;
    padding-left: 8px;
    font-size: 14px;
}

.isSeller .left-border {
    border-left: 3px solid #d41f79;
}

.product-img {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    object-fit: cover;
}

.price {
    border-right: 1px solid #9ea5ad;
    color: #9ea5ad;
    padding-right: 8px;
}

.down-section {
    border-top: 1px solid #e5e7ea;
    margin-top: 16px;
    padding-top: 16px;
}

.dark .down-section {
    border-top: 1px solid rgba(241, 245, 249, 0.1);
}

.dark .product-card {
    background-color: #383F45;
}

.break-word {
    word-break: break-word;
    overflow-wrap: break-word;
    white-space: normal;
}

.general-card {
    width: 44%;
}
</style>
