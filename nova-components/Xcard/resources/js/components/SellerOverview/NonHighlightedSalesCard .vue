<script setup>
import { computed } from 'vue';
import { ArrowUpRight, MoreVertical } from 'lucide-react';

const props = defineProps({
  data: {
    type: Object,
    required: true
  }
});

const isDarkMode = computed(() => window.matchMedia('(prefers-color-scheme: dark)').matches);
</script>

<template>
  <div class="sales-card rounded-lg p-4" :style="{ paddingTop: '1.2rem', backgroundColor: props.data.highlighted ? '#ffffff' : (isDarkMode ? '#24292E' : '#ffffff') }">
    <div class="flex justify-between items-center mb-2">
      <h2 class="font-semibold heading_454C52 ff" :style="{ fontSize: '1.2rem', color: props.data.highlighted ? '#454C52' : (isDarkMode ? '#ffffff' : '#454C52') }">
        {{ props.data.heading }}
      </h2>
      <button :class="props.data.highlighted ? 'text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-gray-400 text_9EA5AD' : 'text-white'">
        <MoreVertical size="20" />
      </button>
    </div>
    <p class="text-xs mb-1 ff greyfg" :style="{ fontWeight: 700, color: props.data.highlighted ? '#9EA5AD' : (isDarkMode ? '#9EA5AD' : '#9EA5AD') }">
      {{ props.data.range }}
    </p>
    <h1 class="text-3xl font-semibold mb-2 heading_454C52 ff" :style="{ marginTop: '16px', fontSize: '1.6rem', color: props.data.highlighted ? '#454C52' : (isDarkMode ? '#ffffff' : '#454C52') }">
      {{ props.data.stats }}
    </h1>
    <p class="text-sm flex items-center">
      <ArrowUpRight v-if="parseFloat(props.data.change) > 0" size="20" stroke="#53B483" />
      <ArrowUpRight v-else size="20" stroke="#F34141" />
      <span :class="parseFloat(props.data.change) > 0 ? 'text_53B483' : 'text_F34141'" class="ml-1 font-medium" style="font-family: 'Britti-Sans', sans-serif !important;">
        {{ Math.abs(props.data.change).toFixed(1) }}%
      </span>
      <span :class="{ 'text-gray-500 dark:text-gray-400': props.data.highlighted, 'text-white': !props.data.highlighted }" class="ml-1 text_9EA5AD ff greyfg">
        vs {{ props.data.vs }}
      </span>
    </p>
  </div>
</template>

<style scoped>
.sales-card {
  width: 100%;
  max-width: 414px;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.dark .sales-card {
  box-shadow: 0 1px 3px 0 rgba(255, 255, 255, 0.1), 0 1px 2px 0 rgba(255, 255, 255, 0.06);
}

.text_53B483 {
  color: #53B483;
}

.text_9EA5AD {
  color: #9EA5AD;
}

.text_F34141 {
  color: #F34141;
}
</style>
