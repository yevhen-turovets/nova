<template>
    <div class="flex items-center">
      <button
        @click="toggleDarkMode"
        class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        :class="{ 'bg-indigo-600': darkMode, 'bg-gray-300': !darkMode }"
      >
        <span class="sr-only">Toggle dark mode</span>
        <span
          aria-hidden="true"
          class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow-lg ring-0 transition duration-300 ease-in-out"
          :class="{ 'translate-x-5': darkMode, 'translate-x-0': !darkMode }"
        >

          <svg v-if="darkMode" class="h-full w-full text-indigo-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" fill="currentColor" />
          </svg>
          <svg v-else class="h-full w-full text-yellow-400" viewBox="0 0 24 24" fill="#0C52E9" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" stroke="#0C52E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </span>
      </button>
    </div>
  </template>

  <script>
  import { ref } from 'vue'

  export default {
    setup() {
      const darkMode = ref(false)

      const toggleDarkMode = () => {
        darkMode.value = !darkMode.value
        document.body.classList.toggle('dark', darkMode.value)
      }

      return {
        darkMode,
        toggleDarkMode
      }
    }
  }
  </script>
