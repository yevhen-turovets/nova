<template>
    <div class="tabs-index-component w-full">
        <div class="tabs-content">
            <nav class="tabs">
                <ul>
                    <li v-for="tab in tabsTitle" :class="{ active: activeTab === tab.id }" class="font-semibold" :key="tab.id"
                        @click="setTab(tab)">
                        {{ tab.display_name }}
                    </li>
                </ul>
            </nav>
            <div>
                <slot :active-tab="activeTab"></slot>
            </div>

            <div
                id="magic-line"
                :style="{
                    width: magicLineWidth + 'px',
                    left: magicLineLeft + 'px',
                    transition: 'left 0.3s ease, width 0.3s ease'
                }"
            ></div>
        </div>
    </div>
</template>

<script setup>
import {ref, defineEmits, watch, onMounted, nextTick} from 'vue';

const props = defineProps(['card']);
const tabsTitle = props.card.tabsTitle.tabsTitle;
const activeTab = ref(tabsTitle[0].id);
const emit = defineEmits(['tab-changed']);

const magicLineLeft = ref(0);
const magicLineWidth = ref(0);

function setTab(tab) {
    activeTab.value = tab.id;
    emit('tab-changed', tab.id);

    const newUrl = new URL(window.location);
    newUrl.searchParams.set('status_id', tab.id);
    window.history.pushState({}, '', newUrl);

    Nova.$emit('refresh-resources');
}

const updateMagicLine = () => {
    nextTick(() => {
        const activeTabElement = document.querySelector('.tabs li.active');
        if (activeTabElement) {
            magicLineLeft.value = activeTabElement.offsetLeft;
            magicLineWidth.value = activeTabElement.offsetWidth;
        }
    });
};

onMounted(() => {
    updateMagicLine();
});

watch(activeTab, () => {
    updateMagicLine();
});

watch(
    () => window.location.search,
    (newSearch) => {
        const urlParams = new URLSearchParams(newSearch);
        const statusId = urlParams.get('status_id');
        if (statusId) {
            activeTab.value = parseInt(statusId);
        }
    },
    {immediate: true}
);
</script>

<style scoped>
.tabs-index-component {
    height: 53px;
    min-height: 53px;
    margin-bottom: 19.5px;
    white-space: nowrap;
    overflow: hidden;
}

.tabs-content {
    border-bottom: 1px solid #CED2D6;
    position: relative;
}

.tabs {
    overflow-x: hidden;
    overflow-y: hidden;
    /* position: relative; */
}

/* #region Scroll bar styles */

.tabs:hover {
    overflow-x: auto; /* Turn on horizontal scroll on hover */
    position: relative;
    z-index: 10;
}

.tabs::-webkit-scrollbar {
    height: 4px;
}

.tabs::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 4px;
}

.tabs::-webkit-scrollbar-track {
    background-color: #f1f1f1;
    border-radius: 4px;
}
/* #endregion */

.tabs ul {
    display: flex;
    gap: 32px;
    list-style: none;
    padding: 0;
}

.tabs li {
    color: #9EA5AD;
    cursor: pointer;
    line-height: 20px;
    padding: 14px 0;
    position: relative;
    transition: color 0.2s ease-in-out;
}
.tabs li:hover{
    color: #0C52E9;
    transition: color 0.1s ease-in-out;
}

.tabs li.active {
    color: #0C52E9;
}

/* .tabs li::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: 2px;
    width: 100%;
    background-color: #0C52E9;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    transform: scale(0);
    transform-origin: left;
    transition: none;
}

.tabs li.active::after {
    transform: scaleX(1);
    transition: transform 0.3s ease-in-out;
} */

.dark .tab-item {
    background-color: inherit;
    color: #9EA5AD;
}
.dark .tabs-content {
    border-bottom-color: #383F45;
}


#magic-line {
    position: absolute;
    bottom: 0;
    height: 2px;
    background-color: #0C52E9;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    transition: left 0.3s ease, width 0.3s ease;
    z-index: 1;
}
</style>
