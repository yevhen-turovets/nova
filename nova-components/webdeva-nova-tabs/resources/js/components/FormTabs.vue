<template>
    <div :class="darkModeClass">
        <div class="tab-group checking">
            <slot>
                <Heading v-if="panel.showTitle" :level="1" v-text="panel.name"/>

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
                            <nav aria-label="Tabs" class="flex gap-8 tab-menu">
                                <a
                                    v-for="(tab, key) in getSortedTabs(tabs)"
                                    :key="key"
                                    :class="getIsTabCurrent(tab) ? 'active tabs-text-' + getCurrentColor() + '-500 tabactive' : 'tab-inactive'"
                                    :dusk="tab.slug + '-tab'"
                                    :ref="tab.slug + '-tab'"
                                    class="tab-item font-semibold border-gray-200 dark:border-gray-600 px-0"
                                    @click.prevent="handleTabClick(tab); handleActiveTab(tab)"
                                    style="border-left: none;"
                                >
                                    <span class="capitalize">{{ tab.properties.title }}</span>
                                </a>
                            </nav>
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

                <div
                    v-for="(tab, index) in getSortedTabs(tabs)"
                    v-show="getIsTabCurrent(tab)"
                    :key="'related-tabs-fields' + index"
                    :ref="getTabRefName(tab)"
                    :class="[
                        'tab fields-tab',
                        getIsTabCurrent(tab) ? 'block' : 'hidden',
                        tab.slug,
                    ]"
                    :label="tab.name"
                >
                    <div
                        class="divide-y divide-gray-100 dark:divide-gray-700"
                        :class="getBodyClass(tab)"
                    >
                        <KeepAlive>
                            <template
                                v-for="(field, index) in tab.fields"
                                :key="'tab-' + index"
                            >
                                <component
                                    v-if="!field.from"
                                    :is="getComponentName(field)"
                                    ref="fields"
                                    :class="{'remove-bottom-border': index === tab.fields.length - 1}"
                                    :errors="validationErrors"
                                    :field="field"
                                    :form-unique-id="formUniqueId"
                                    :related-resource-id="relatedResourceId"
                                    :related-resource-name="relatedResourceName"
                                    :resource-id="resourceId"
                                    :resource-name="resourceName"
                                    :show-help-text="field.helpText != null"
                                    :shown-via-new-relation-modal="shownViaNewRelationModal"
                                    :via-relationship="viaRelationship"
                                    :via-resource="viaResource"
                                    :via-resource-id="viaResourceId"
                                    @field-changed="$emit('field-changed')"
                                    @file-deleted="$emit('update-last-retrieved-at-timestamp')"
                                    @file-upload-started="$emit('file-upload-started')"
                                    @file-upload-finished="$emit('file-upload-finished')"
                                />

                                <component
                                    v-if="field.from"
                                    :is="getComponentName(field)"
                                    :errors="validationErrors"
                                    :resource-id="getResourceId(field)"
                                    :resource-name="field.resourceName"
                                    :field="field"
                                    :via-resource="field.from.viaResource"
                                    :via-resource-id="field.from.viaResourceId"
                                    :via-relationship="field.from.viaRelationship"
                                    :form-unique-id="relationFormUniqueId"
                                    @field-changed="$emit('field-changed')"
                                    @file-deleted="$emit('update-last-retrieved-at-timestamp')"
                                    @file-upload-started="$emit('file-upload-started')"
                                    @file-upload-finished="$emit('file-upload-finished')"
                                    :show-help-text="field.helpText != null"
                                />
                            </template>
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
        tabMode: 'form',
        activeTab: null,
        magicLineLeft: 0,
        magicLineWidth: 0,
    }),
    mounted() {
        console.log('tabs', this.tabs);
        this.updateMagicLine();
    },
    computed: {
        darkModeClass() {
            return {
                // 'dark:text-gray-200': true,
                // 'dark:bg-gray-800 dark:text-gray-200': true,
            };
        },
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
.tab-card {
    box-shadow: none;
}

.tab-item {
  line-height: 20px;
  padding-block: 14px;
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

.tab-inactive {
    color: #9EA5AD;
}

.tab-item:hover {
  color:  #0C52E9;
  transition: color 0.1s ease-in-out;
}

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

.dark #tabs {
    border-bottom-color: #383F45;
}

.dark .tabactive {
    background-color: #17181B;
}

.dark .tab-item {
    background-color: inherit;
    /* color: #9EA5AD; */
    border-color: #334155;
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
