<script setup>
import { ref, defineProps } from 'vue';

const props = defineProps({
    isSeller: Boolean,
});

const isOpen = defineModel();

const isDragging = ref(false);
const offsetY = ref(0);
const buttonPosition = ref({ top: '70%', left: '0' });
let mouseDownTime = 0;

const startDrag = (event) => {
    mouseDownTime = Date.now();
    isDragging.value = true;
    offsetY.value = event.touches ? event.touches[0].clientY - event.currentTarget.getBoundingClientRect().top : event.clientY - event.currentTarget.getBoundingClientRect().top;

    document.addEventListener('mousemove', drag);
    document.addEventListener('mouseup', stopDrag);
    document.addEventListener('touchmove', drag, { passive: false });
    document.addEventListener('touchend', stopDrag);
};

const drag = (event) => {
    event.preventDefault();
    if (isDragging.value) {
        const clientY = event.touches ? event.touches[0].clientY : event.clientY;
        const newY = clientY - offsetY.value;
        const maxY = window.innerHeight - 56;
        if (newY >= 0 && newY <= maxY) {
            buttonPosition.value.top = `${newY}px`;
        }
    }
};

const stopDrag = () => {
    isDragging.value = false;
    document.removeEventListener('mousemove', drag);
    document.removeEventListener('mouseup', stopDrag);
    document.removeEventListener('touchmove', drag);
    document.removeEventListener('touchend', stopDrag);
};

const handleOpen = (event) => {
    const clickDuration = Date.now() - mouseDownTime;
    if (clickDuration > 200) {
        event.preventDefault();
        event.stopPropagation();
        return;
    }

    if (event.type === 'touchend') {
        event.preventDefault();
    }

    isOpen.value = true;
};
</script>

<template>
    <div class="fixed-btn-container lg:hidden" :class="{ 'isSeller': isSeller }">
        <button @click="handleOpen"
                class="open-btn"
                @mousedown="startDrag"
                @touchstart="startDrag"
                :style="{ top: buttonPosition.top, left: buttonPosition.left }"
                ref="draggableBtn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                <g fill="none" fill-rule="evenodd">
                    <path d="M24 0v24H0V0zM12.594 23.258l-.012.002l-.071.035l-.02.004l-.014-.004l-.071-.036q-.016-.004-.024.006l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.016-.018m.264-.113l-.014.002l-.184.093l-.01.01l-.003.011l.018.43l.005.012l.008.008l.201.092q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.003-.011l.018-.43l-.003-.012l-.01-.01z"/>
                    <path fill="currentColor" d="M6.293 6.293a1 1 0 0 1 1.414 0l5 5a1 1 0 0 1 0 1.414l-5 5a1 1 0 0 1-1.414-1.414L10.586 12L6.293 7.707a1 1 0 0 1 0-1.414m6 0a1 1 0 0 1 1.414 0l5 5a1 1 0 0 1 0 1.414l-5 5a1 1 0 0 1-1.414-1.414L16.586 12l-4.293-4.293a1 1 0 0 1 0-1.414"/>
                </g>
            </svg>
        </button>
    </div>
</template>

<style scoped>
.fixed-btn-container {
    position: fixed;
    top: 80%;
}
.open-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 56px;
    height: 56px;
    background-color: #0C52E9;
    color: #fff;
    border-radius: 0 8px 8px 0;
    box-shadow: 0 0 4px 4px rgba(12, 12, 13, 0.04);
    position: fixed;
}

.isSeller .open-btn {
    background-color: #D41F79;
}
</style>
