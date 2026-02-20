<template>
    <div v-if="show" @click.self="closeModal" :class="isSeller ? 'isSeller' : ''"
        class="fixed inset-0 flex items-center justify-center bg-black-opacity">
        <div class="flex flex-col gap-6 bg-white p-6 shadow-lg rounded-lg order-issue-modal">
            <h2 class="font-semibold text-xl md:text-xl text-gray-700 title-h1 dark:text-white">Describe the issue with this order</h2>

            <textarea v-model="issueMessage" placeholder="Describe the issue..."
                class="input-field text-issue rounded-lg"></textarea>

            <div class="mt-4 flex justify-center gap-2">
                <button @click="closeModal" class="w-1/2 px-4 py-2 bg-white cancel-btn">Cancel</button>
                <button @click="confirm" class="w-1/2 px-4 py-2 confirm-btn">Confirm</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, defineEmits } from "vue";
import axios from "axios";

const props = defineProps({
    show: Boolean,
    orderId: Number,
    isSeller: Boolean
});

const emit = defineEmits(['update:show', 'claim']);

const issueMessage = ref("");

const closeModal = () => {
    issueMessage.value = "";
    emit('update:show', false);
};

const confirm = async () => {
    if (!issueMessage.value.trim()) {
        alert("Please enter a description of the issue.");
        return;
    }

    try {
        await axios.post(`/api/order-issue/${props.orderId}`, {
            message: issueMessage.value,
        });

        Nova.success("Your report has been submitted.");
        closeModal();
    } catch (error) {
        console.error("Error submitting report:", error);
    }
    closeModal();
};
</script>

<style scoped>
.bg-black-opacity {
    background-color: rgb(0 0 0 / 48%);
    z-index: 1;
}

.dark .order-issue-modal {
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
    transition: background-color 0.2s ease-in-out;
}

.confirm-btn {
    color: #fff;
    border-radius: 8px;
    background-color: #0C52E9;
    transition: background-color 0.2s ease-in-out;
}

.isSeller .confirm-btn:hover {
    background-color: #c5126b;
}

.confirm-btn:hover {
    background-color: #1D4ED8;
}

.cancel-btn:hover {
    background-color: rgba(var(--colors-gray-700), .05);
}

.dark .cancel-btn:hover {
    background-color: rgba(var(--colors-gray-100), 0.9);
}

.text-issue {
    min-height: 200px;
    min-width: 100%;
    padding: 12px;
    color: #24292E;
    box-shadow: 0 1px 4px 0 rgba(0, 0, 0, 0.1);
    outline: none;
}

.text-issue::placeholder {
    color: #9EA5AD;
}

.dark .text-issue {
    background-color: #24292E;
    color: #fff;
    border: 1px solid rgba(241, 245, 249, 0.1);
    box-shadow: none;

}
</style>
