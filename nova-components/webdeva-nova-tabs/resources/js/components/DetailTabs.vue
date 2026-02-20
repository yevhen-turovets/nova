<template>
    <div :class="darkModeClass">
        <div class="tab-group">
            <slot>
                <Heading :level="1" v-text="panel.name" v-if="panel.showTitle"/>

                <p
                    v-if="panel.helpText"
                    :class="panel.helpText ? 'tabs-mt-2' : 'tabs-mt-3'"
                    class="tabs-text-gray-500 dark:tabs-text-gray-400 tabs-text-sm tabs-font-semibold tabs-italic"
                    v-html="panel.helpText"
                ></p>
            </slot>

            <div
                class="tab-card"
                :class="[panel.showTitle && !panel.showToolbar ? 'tabs-mt-3' : '']"
            >
                <div class="tabs-wrapper overflow-x-hidden">
                    <div id="tabs">
                        <div class="block tabs-block">
                            <nav aria-label="Tabs" class="px-6 flex gap-8 tab-menu">
                                <a
                                    v-for="(tab, key) in getSortedTabs(tabs)"
                                    :key="key"
                                    :dusk="tab.slug + '-tab'"
                                    :class="getIsTabCurrent(tab) ? 'active tabs-text-' + getCurrentColor() + '-500' : ''"
                                    class="tab-item font-semibold border-gray-200 dark:border-gray-600"
                                    @click.prevent="handleTabClick(tab); handleActiveTab(tab)"
                                >
                                    <span class="capitalize">{{ tab.properties.title }}</span>
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>

                <div
                    v-for="(tab, index) in getSortedTabs(tabs)"
                    :key="'related-tabs-fields' + index"
                    :ref="getTabRefName(tab)"
                    :class="['tab', tab.slug, tab.classes,'darkModeTab']"
                    :label="tab.name"
                    v-show="getIsTabCurrent(tab)"
                >
                    <div
                        class="divide-y divide-gray-100 dark:divide-gray-700"
                        :class="getBodyClass(tab)"
                    >
                        <KeepAlive v-for="(field, index) in tab.fields" :key="index">
                            <component
                                :is="getComponentName(field)"
                                :class="{'remove-bottom-border': index === tab.fields.length - 1}"
                                :field="field"
                                :index="index"
                                :resource="resource"
                                :resource-id="resourceId"
                                :resource-name="resourceName"
                                @actionExecuted="actionExecuted"
                            />
                        </KeepAlive>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { nextTick } from 'vue';
import BehavesAsPanel from '../mixins/BehavesAsPanel';
import HasTabs from "../mixins/HasTabs";

export default {
    mixins: [BehavesAsPanel, HasTabs],
    data: () => ({
        tabMode: 'detail',
        activeTab: null,
        magicLineLeft: 0,
        magicLineWidth: 0,
    }),
    computed: {
        darkModeClass() {
            return {
                // 'dark:text-gray-200': true,
                // 'dark:bg-gray-800 dark:text-gray-200': true,
            };
        },
    },
    mounted() {
        this.updateMagicLine();
    },
    methods: {
      handleActiveTab(tab) {
        this.activeTab = tab;
        this.updateMagicLine();
      },
      updateMagicLine() {
            nextTick(() => {
                const activeTabElement = document.querySelector('.tab-menu .tab-item.active');
                if (activeTabElement) {
                    this.magicLineLeft = activeTabElement.offsetLeft;
                    this.magicLineWidth = activeTabElement.offsetWidth;
                }
            });
        }
    },
    watch: {
        activeTab() {
            this.updateMagicLine();
        }
    }
};
</script>

<style scoped>
.tab-item {
    border: none;
    line-height: 20px;
    padding-block: 14px;
    color: #9EA5AD;
    position: relative;
    transition: color 0.2s ease-in-out;
}

.tab-item.active {
    color: #0C52E9;
    position: relative;
}

/* .tab-item.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: 2px;
    width: 100%;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    background-color: #0C52E9;
} */

.tabs-block {
    overflow-x: hidden;
    overflow-y: hidden;
}

/* #region Scroll bar styles */

.tabs-block:hover {
    overflow-x: auto; /* Turn on horizontal scroll on hover */
    position: relative;
    z-index: 10;
}

.tabs-block::-webkit-scrollbar {
    height: 4px;
}

.tabs-block::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 4px;
}

.tabs-block::-webkit-scrollbar-track {
    background-color: #f1f1f1;
    border-radius: 4px;
}
/* #endregion */

.tab-menu a:last-child {
  padding-right: 24px;
}

.dark #tabs {
    border-bottom-color: #383F45;
}

.dark .tab-item {
    background-color: inherit;
    color: #9EA5AD;
}

.dark .tab-item:not(.active):hover {
    color: #64748B !important;
}

.dark .tab-card {
    background-color: inherit;
}

#tabs {
    position: relative;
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
