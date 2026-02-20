<template>
    <div v-if="show" @click.self="closeModal" :class="isSeller ? 'isSeller' : ''" class="fixed inset-0 flex items-center justify-center bg-black-opacity">
      <div class="bg-white p-6 shadow-lg rounded-lg order-claim-modal">
        <h2 class="font-semibold text-xl md:text-xl mb-6 text-gray-700 title-h1 dark:text-white">Who will fulfill this order?</h2>
  
        <label for="subSellerSelect" class="block text-sm font-medium text-gray-700 mb-2 dark:text-white">
          Select a seller
        </label>
        <select id="subSellerSelect" v-model="selectedSeller" class="w-full p-2 border rounded-lg mb-6 select-member">
          <option v-for="member in memberOptions" :key="member.value" :value="member.value">
            {{ member.text }}
          </option>
        </select>
  
        <div class="mt-4 flex justify-center gap-2">
          <button @click="closeModal" class="w-1/2 px-4 py-2 bg-white cancel-btn">Cancel</button>
          <button @click="confirmClaim" class="w-1/2 px-4 py-2 confirm-btn">Confirm</button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { defineEmits, computed, ref } from 'vue';
  
  const props = defineProps({
    show: Boolean,
    teamMembers: Array,
    currentSellerId: Number,
    isSeller: Boolean
  });
  
  const emit = defineEmits(['update:show', 'claim']);
  
  const selectedSeller = ref(props.currentSellerId || null);
  
  const memberOptions = computed(() => [
    ...props.teamMembers.map(member => ({ value: member.id, text: `${member.first_name} ${member.last_name}` + (member.is_main_seller ? " (Me)" : "") }))
  ]);

  
  const closeModal = () => {
    emit('update:show', false);
  };
  
  const confirmClaim = () => {
    emit('claim', selectedSeller.value);
    closeModal();
  };
  </script>
  
  <style scoped>
    .bg-black-opacity {
        background-color: rgb(0 0 0 / 48%);
        z-index: 1;
    }

    .dark .order-claim-modal {
        background-color: #24292E;
    }

    .isSeller .cancel-btn {
      color: #D41F79;
    }

    .isSeller .confirm-btn {
      background-color: #D41F79;
    }

    .cancel-btn {
        background-color: #fff;
        color: #0C52E9;
        border-radius: 8px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    .confirm-btn {
        color: #fff;
        border-radius: 8px;
        background-color: #0C52E9;
    }

    .isSeller .confirm-btn:hover {
        background-color: #c5126b;
    }

    .confirm-btn:hover {
        background-color: #1D4ED8;
    }

    .cancel-btn:hover {
        background-color: rgba(var(--colors-gray-700),.05);
    }

    .dark .cancel-btn:hover {
        background-color: rgba(var(--colors-gray-100),0.9);
    }

    .isSeller .select-member:focus-visible {
        outline: 2px solid #D41F79;
    }

    .select-member:focus-visible {
        outline: 2px solid #0C52E9;
    }

    .dark .select-member {
        background-color: #383F45;
        border: #383F45;
    }
  </style>