<template>
    <div
        class="carder">
        <div class="flex gap-3 items-center" :class="isSeller ? 'justify-between' : ''">
            <button v-if="showBackButton" @click="redirectToIndexResource">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M11.0303 3.96967C11.3232 4.26256 11.3232 4.73744 11.0303 5.03033L4.81066 11.25H21C21.4142 11.25 21.75 11.5858 21.75 12C21.75 12.4142 21.4142 12.75 21 12.75H4.81066L11.0303 18.9697C11.3232 19.2626 11.3232 19.7374 11.0303 20.0303C10.7374 20.3232 10.2626 20.3232 9.96967 20.0303L2.46967 12.5303C2.17678 12.2374 2.17678 11.7626 2.46967 11.4697L9.96967 3.96967C10.2626 3.67678 10.7374 3.67678 11.0303 3.96967Z"
                          :fill="isTeamMember ? '#D41F79' : '#0C52E9'"/>
                </svg>
            </button>
            <h1 class="custom-title">{{ title }}</h1>
            <div v-if="isSeller" class="flex item-center gap-2">
                <a href="/payout-settings" class="payout-settings">Payout Settings</a>
                <a href="/admin/resources/seller-transactions/new?type=payout " class="new-payout">New Payout</a>
            </div>
        </div>
        <h1 class="custom-subtitle mt-3">{{ subtitle }}</h1>
    </div>
</template>


<script setup>

const props = defineProps({
    card: {
        type: Object
    },
    title: {
        type: String,
        default: 'Title'
    },
    subtitle: {
        type: String,
        default: 'Subtitle'
    }
});

const showBackButton = props.card.data.showBackButton ?? false
const title = props.card.data.title ?? props.title
const subtitle = props.card.data.subtitle ?? props.subtitle
const isSeller = props.card.data.title === 'Seller Balance'
const isTeamMember = props.card.data.title === 'Team Member'

function redirectToIndexResource() {
    const currentUrl = window.location.pathname;

    const baseRoute = currentUrl.replace(/\/\d+\/(edit|new)$/, '')
        .replace(/\/\d+$/, '')
        .replace(/\/new$/, '').replace("/admin", "");

    Nova.visit(baseRoute)

}
</script>

<style scoped>
.dark .custom-title {
    color: white;
}

.dark .custom-subtitle {
    color: white;
}
</style>
