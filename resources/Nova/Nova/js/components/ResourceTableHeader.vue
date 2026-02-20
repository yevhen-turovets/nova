<template>
  <thead class="bg-gray-50 dark:bg-gray-800">
    <tr>
      <!-- Select Checkbox -->
      <th class="w-[1%] white-space-nowrap text-xxs text-gray-500 tracking-wide pl-5 pr-2 py-3" :class="{
        'pr-5': finalShouldShowCheckboxes,
        'pr-2': !finalShouldShowCheckboxes,
        'border-r border-gray-200 dark:border-gray-600':
          shouldShowColumnBorders,
      }" v-if="finalShouldShowCheckboxes">
        <input type="checkbox" @change="toggleSelectAll" v-model="selectAll"
          class="relative h-4 w-4 items-center justify-center product-all" style="
            display: flex;
            align-items: center;
            justify-content: center;
        "/>
        <span class="sr-only">{{ __('Selected Resources') }}</span>
      </th>

      <!-- Field Names -->
      <th v-for="(field, index) in fields"
        v-show="!(resourceName === 'categories' || resourceName === 'email-templates') ||
        (field.attribute !== 'parent_id' && field.attribute !== 'depth' &&
         field.name !== 'subcategories' && field.name !== 'main_parent_id')"
        :key="field.uniqueKey" :class="{
          'border-r border-gray-200 dark:border-gray-600':
            shouldShowColumnBorders,
          'px-6': index == 0 && !finalShouldShowCheckboxes,
          'px-2': index != 0 || finalShouldShowCheckboxes,
          'whitespace-nowrap': !field.wrapping,
        }" class="text-gray-500 text-xxs tracking-wide py-3 text-left">
        <SortableIcon @sort="requestOrderByChange(field)" @reset="resetOrderBy(field)" :resource-name="resourceName"
          :uri-key="field.sortableUriKey" v-if="sortable && field.sortable">
          {{ field.indexName }}
        </SortableIcon>

        <span v-else>{{ field.indexName }}</span>
      </th>

      <!-- View, Edit, and Delete -->
      <th class="text-xxs tracking-wide px-2 py-2">
        <span class="sr-only">{{ __('Controls') }}</span>
      </th>
    </tr>
  </thead>
</template>

<script>
export default {
  name: 'ResourceTableHeader',

  emits: ['order', 'reset-order-by'],

  props: {
    resourceName: String,
    shouldShowColumnBorders: Boolean,
    shouldShowCheckboxes: Boolean,
    fields: {
      type: [Object, Array],
    },
    sortable: Boolean,
  },

  data() {
    return {
      selectAll: false,
      selectedRows: [],
    };
  },

  computed: {
    finalShouldShowCheckboxes() {
      return this.resourceName === 'products' ? true : false;
    },
  },

  methods: {
    /**
     * Broadcast that the ordering should be updated.
     */
    requestOrderByChange(field) {
      this.$emit('order', field)
    },

    /**
     * Broadcast that the ordering should be reset.
     */
    resetOrderBy(field) {
      this.$emit('reset-order-by', field)
    },

    toggleSelectAll() {
      const selectAllBtn = document.querySelector('[dusk="select-all-dropdown-trigger"]');

      if (!selectAllBtn) {
        return;
      }

      selectAllBtn.click();

      setTimeout(() => {
        const selectMatchingBtn = document.querySelector('[dusk="select-all-matching-button"]');
        const deselectAllBtn = document.querySelector('[dusk="deselect-all-button"]');
        const anySelected = document.querySelectorAll('[data-state="checked"]').length > 0;

        if (!anySelected && selectMatchingBtn && !selectMatchingBtn.disabled) {
          selectMatchingBtn.click();
        } else if (anySelected && deselectAllBtn && !deselectAllBtn.disabled) {
          deselectAllBtn.click();
        } else {
          console.warn('Select All or Deselect All buttons were not found');
        }
      }, 200);
    }
  },
}
</script>
