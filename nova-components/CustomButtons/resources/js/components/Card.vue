<template>
  <div class="flex item-center gap-3 custom-btn-group">
    <button @click="toggleFilter" class="h-9 inline-flex items-center rounded gap-1 menu-button">
      <component :is="FunnelIcon" class="w-5 h-5 darkicon"></component>Filter
    </button>
    <!-- <button class="h-9 px-4 text-white dark:text-white-800 inline-flex items-center rounded bg-primary-500 gap-1"><component :is="PaperClipIcon" class="w-5 h-5 darkicon"></component>Attachment</button> -->
    <button @click="exportCsv" class="h-9 inline-flex items-center rounded gap-1 menu-button" :disabled="isExporting" 
    :class="{'cursor-not-allowed opacity-50': isExporting}">
      <component :is="DocumentArrowUpIcon" class="w-5 h-5 darkicon"></component>Export
    </button>
  </div>
</template>

<script setup>
import {
  FunnelIcon,
  // PaperClipIcon,
  DocumentArrowUpIcon
} from '@heroicons/vue/24/solid';
import { ref } from 'vue';

const delay = (time = 50) => new Promise((resolve) => setTimeout(resolve, time))
const isExporting = ref(false);

const exportCsv = async () => {
  isExporting.value = true;

  const selectAllBtn = document.querySelector('[dusk="select-all-dropdown-trigger"]');

  if (selectAllBtn) {
    selectAllBtn?.click();
    await delay();
    const selectAllCheckbox = document.querySelector('[dusk="select-all-matching-button"]');

    if (selectAllCheckbox) {
      selectAllCheckbox?.click();
      await delay(500);
      const downloadBtn = document.querySelector('[dusk="action-select"]');

      if (downloadBtn) {
        downloadBtn.value = 'export-as-csv';

        const event = new Event('change', { bubbles: true });
        downloadBtn.dispatchEvent(event);
      }
    }
  }

  setTimeout(() => {
    isExporting.value = false;
  }, 1000);
};

const toggleFilter = () => {
  const button = document.querySelector('[dusk="filter-selector"] [dusk="filter-selector-button"]');

  if (button) {
    button?.click();
  }
};
</script>

<style scoped>
.custom-btn-group {
  min-height: auto;
  position: absolute;
  right: 0;
  bottom: 4px;
}

.menu-button {
  background-color: #fff;
  border: 1px solid #CED2D6;
  box-shadow: 0 1px 2px 0 rgba(16, 24, 40, 0.05);
  color: #454C52;
  border-radius: 8px;
  padding: 12px;
  height: 44px;
  z-index: 100;

  transition: background-color 0.3s ease-in-out;
}

.dark .menu-button {
  background-color: #24292E;
  border: 1px solid #24292E;
  color: #fff;
}

.menu-button:hover {
  background: #0C52E9;
  color: #fff;
}

.component-tabs-filter+.custom-btn-group {
  bottom: -64px;
}

@media (max-width: 768px) {
  .component-tabs-filter+.custom-btn-group {
    bottom: -107px;
  }
}

.resource-team-members .menu-button:hover {
  background-color: #D41F79 !important;
}
</style>
