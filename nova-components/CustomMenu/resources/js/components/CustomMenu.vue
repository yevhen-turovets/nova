<template>
    <div>
        <ul>
            <li v-for="item in menuItems" :key="item.name">
                <a
                    :href="item.route"
                    class="w-full flex min-h-8 px-1 py-1 rounded text-left text-gray-500 dark:text-gray-500 focus:outline-none focus:ring focus:ring-primary-200 dark:focus:ring-gray-600 cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-800"
                >
                    <!-- Use the icon class passed through item.data.icon -->
                    <span :class="`inline-block shrink-0 w-6 h-6 ${item.data.icon}`"></span>
                    <span class="flex-1 flex items-center w-full px-3 text-sm">{{ item.name }}</span>
                    <span class="inline-block h-6 shrink-0"></span>
                </a>
            </li>
        </ul>
    </div>
</template>

<script>
export default {
    props: {
        menuItems: {
            type: Array,
            required: true,
        },
    },
};
</script>
