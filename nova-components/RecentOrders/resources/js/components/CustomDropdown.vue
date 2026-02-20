<script setup>
  import { ref, computed, onMounted, onUnmounted } from "vue";

  const selectedPeriod = defineModel();

  const isOpen = ref(false);
  const dropdownRef = ref(null);

  const options = {
    today: "Today",
    this_month: "This month",
    this_year: "This year",
    all_time: "All time",
  };

  const selectedLabel = computed(() => options[selectedPeriod.value] || "Select");

  const selectOption = (key) => {
    selectedPeriod.value = key;
    isOpen.value = false;
  };

  const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
      isOpen.value = false;
    }
  };

  onMounted(() => {
    document.addEventListener("click", handleClickOutside);
  });

  onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside);
  });
</script>

<template>
    <div class="relative inline-block" ref="dropdownRef">
      <button
        @click="isOpen = !isOpen"
        class="form-select font-semibold rounded px-2 py-1 text-sm bg-F6F7F9 heading_454C52"
      >
        {{ selectedLabel }}
      </button>

        <transition name="fade-dropdown">
            <div
                v-if="isOpen"
                class="dropdowm-menu absolute mt-3 w-full bg-white rounded-lg shadow-lg z-10000"
            >
                <div
                v-for="(option, key) in options"
                :key="key"
                @click="selectOption(key)"
                class="dropdowm-item font-semibold cursor-pointer px-4 py-2"
                :class="{'selected-item' : option === selectedLabel}"
                >
                {{ option }}
                </div>
            </div>
        </transition>
    </div>
  </template>

<style scoped>
.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23454c52' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding: 8px 36px 8px 12px;
    border-radius: 8px;
    width: 120px;
    text-align: left;
}

.dropdowm-item {
  transition: background-color 0.2s ease-in;
}

.dropdowm-item:hover {
    background-color: #F6F7F9;
    transition: background-color 0.1s ease-out;
}

.dark .form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23FAFAFA' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
}

.dropdowm-menu {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.selected-item {
    color: #0C52E9 !important;
}

.dark .form-select,
.dark .dropdowm-menu,
.dark .dropdowm-item {
    background-color: #383F45;
    color: #FAFAFA;
}

.dark .dropdowm-item:hover {
    background-color: #383F45;
}


/* #region Dropdown animation */
.fade-dropdown-enter-active, .fade-dropdown-leave-active {
  transition: opacity 0.2s ease, transform 0.1s ease;
}

.fade-dropdown-enter-from, .fade-dropdown-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

.fade-dropdown-enter-to, .fade-dropdown-leave-from {
  opacity: 1;
  transform: translateY(0);
}
/* #endregion */
</style>

