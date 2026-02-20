<template>
    <div v-if="config.cardType=='card-with-no-padding-margin'" class=" justify-between items-center carder bg-white shadow rounded-lg overflow-hidden carddark">
           <!-- Dynamic component rendering -->
      <component :is="componentMap[config.component]" :data="config.data"></component>
    </div>
    <div class="flex justify-between items-center carder"
    :class="[config.cardType=='card'?'bg-white p-4 shadow rounded-lg carddark':'']"
    v-else
    >
      <!-- Dynamic component rendering -->
      <component :is="componentMap[config.component]" :data="config.data" :config="config.all"></component>
    </div>
  </template>

  <script setup>
  import { reactive, onMounted } from 'vue';
  import Overview from './OverviewCard/Overview.vue'; // Import the component
  import sellerMetrics from './SellerOverview/sellerMetrics.vue';
  import sellerOrdersHome from './SellerOverview/sellerOrdersHome.vue';
  import Messages from './Messages/Messages.vue';
  import sellerStatus from './admin/sellerStatus.vue';
  import sellerGraph from './admin/sellerGraph.vue';
  import sellerDonut from './admin/sellerDonut.vue';
  import NoDataCard from './SellerCard/NoDataCard.vue';
  import sellerCommissionHistory from './SellerOverview/sellerCommissionHistory.vue';

  // Props definition
  const props = defineProps(['card']);
  // Component mapping
  const componentMap = {
    'Overview': Overview, // Map the string "Overview" to the actual component
    'sellerMetrics':sellerMetrics,
    'sellerOrdersHome':sellerOrdersHome,
    'Messages':Messages,
    'sellerStatus':sellerStatus,
    'sellerGraph':sellerGraph,
    'sellerDonut':sellerDonut,
    'NoDataCard':NoDataCard,
    'sellerCommissionHistory': sellerCommissionHistory
  };

  // Reactive object
  const config = reactive({ component: null,cardType:"card",data:[] });

  // Lifecycle hook
  onMounted(() => {
    config.component = props.card.config.component; // Set to the correct component string
    config.cardType = props.card.config.cardType; // Set to the correct component string

    config.data = props.card.serviceData;
    config.all = props.card;
  });
  </script>
  <style scoped>
  /* Add your scoped styles here */
  .carder{
    min-height:1rem !important;
  }

  </style>
