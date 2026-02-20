<!-- nova-components/CustomPaginationTool/resources/js/components/Tool.vue -->
<template>
    <div class="flex justify-center mt-6">
        <ul class="flex list-none">
            <li v-if="pagination.current_page > 1">
                <button @click="changePage(pagination.current_page - 1)">Previous</button>
            </li>
            <li v-for="page in pages" :key="page">
                <button
                    :class="{ 'font-bold': pagination.current_page === page }"
                    @click="changePage(page)"
                >
                    {{ page }}
                </button>
            </li>
            <li v-if="pagination.current_page < pagination.last_page">
                <button @click="changePage(pagination.current_page + 1)">Next</button>
            </li>
        </ul>
    </div>
</template>

<script>
export default {
    props: {
        pagination: {
            type: Object,
            required: true
        }
    },
    computed: {
        pages() {
            const pages = [];
            for (let i = 1; i <= this.pagination.last_page; i++) {
                pages.push(i);
            }
            return pages;
        }
    },
    methods: {
        changePage(page) {
            // Emit an event to parent or handle page change logic here
            this.$emit('changePage', page);
        }
    }
};
</script>
