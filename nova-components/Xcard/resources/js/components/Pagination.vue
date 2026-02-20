<template>
    <div class="flex justify-center items-center my-4 pagination" :class='{ "isSeller" : isSeller }'>
      <button
        @click="prevPage"
        :disabled="currentPage === 1"
        class="prev-btn border font-semibold disabled:opacity-50 flex items-center"
      >
        <span class="arrow">&larr;</span>
        <span class="ml-1">Previous</span>
      </button>

      <!-- Display page numbers with ellipses -->
      <div>
        <button
        v-for="page in pagesToShow"
        :key="page"
        @click="goToPage(page)"
        :class="[
          'border page-btn',
          currentPage === page ? 'current-page' : 'hover:bg-gray-100',
          page === '...' ? 'pointer-events-none' : ''
        ]"
        v-if="page !== null"
        >
            {{ page }}
        </button>
      </div>

      <button
        @click="nextPage"
        :disabled="currentPage === totalPages"
        class="next-btn border font-semibold disabled:opacity-50 flex items-center"
      >
        <span class="mr-1">Next</span>
        <span class="arrow">&rarr;</span>
      </button>
    </div>
  </template>

  <script>
  export default {
    props: {
      currentPage: {
        type: Number,
        required: true
      },
      totalPages: {
        type: Number,
        required: true
      },
      isSeller: {
        type: Boolean,
        default: false,
    }
    },
    computed: {
      pagesToShow() {
        const pages = [];
        const maxVisibleButtons = 5;

        if (this.totalPages <= maxVisibleButtons) {
          for (let i = 1; i <= this.totalPages; i++) {
            pages.push(i);
          }
        } else {
          pages.push(1);

          if (this.currentPage > 3) {
            pages.push('...');
          }

          const startPage = Math.max(2, this.currentPage - 1);
          const endPage = Math.min(this.totalPages - 1, this.currentPage + 1);

          for (let i = startPage; i <= endPage; i++) {
            pages.push(i);
          }

          if (this.currentPage < this.totalPages - 2) {
            pages.push('...');
          }

          pages.push(this.totalPages);
        }

        return pages;
      },
    },
    methods: {
      goToPage(page) {
        if (page !== '...') {
          this.$emit('update:currentPage', page);
        }
      },
      nextPage() {
        if (this.currentPage < this.totalPages) {
          this.$emit('update:currentPage', this.currentPage + 1);
        }
      },
      prevPage() {
        if (this.currentPage > 1) {
          this.$emit('update:currentPage', this.currentPage - 1);
        }
      }
    }
  };
  </script>

  <style scoped>
  .pagination button {
    padding: 10px 16px;
  }
  .current-page {
    background-color: #0C52E9; /* Blue background */
    color: #ffffff; /* White text */
  }
  .isSeller .current-page {
    background-color: #d63384; /* Pink background */

    color: #ffffff; /* White text */
  }

  @media (max-width: 480px) {
    .pagination button {
        padding: 8px 14px;
        min-width: min-content;
        height: 35px;
    }
    .arrow {
        display: none;
    }
  }
  </style>
