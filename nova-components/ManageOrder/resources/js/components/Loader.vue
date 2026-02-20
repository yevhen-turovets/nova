<template>
    <div :class="$style.wrapper" :style="{
        height: height
    }">
        <div :class="{
               [$style.whiteLoader] : isWhite,
            [$style.blueLoader] : isBlue,
            [$style.loader]: !isBlue
        }"></div>
    </div>
</template>
<script setup>
defineProps({
    height: {
        type: String,
        default: '100%'
    },
    isBlue: {
        type: Boolean,
        default: false
    },
    isWhite: {
        type: Boolean,
        default: false
    }
})
</script>

<style module>
.wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}


.loader {
    width: 40px;
    aspect-ratio: 4;
    background: no-repeat radial-gradient(circle closest-side, var(--seller-color) 90%, #0000) 0% 50%,
    no-repeat radial-gradient(circle closest-side, var(--seller-color) 90%, #0000) 50% 50%,
    no-repeat radial-gradient(circle closest-side, var(--seller-color) 90%, #0000) 100% 50%;
    background-size: calc(100% / 3) 100%;
    animation: l7 1s infinite linear;
}

.blueLoader {
    width: 40px;
    aspect-ratio: 4;
    background: no-repeat radial-gradient(circle closest-side, var(--primary-blue) 90%, #0000) 0% 50%,
    no-repeat radial-gradient(circle closest-side, var(--primary-blue) 90%, #0000) 50% 50%,
    no-repeat radial-gradient(circle closest-side, var(--primary-blue) 90%, #0000) 100% 50%;
    background-size: calc(100% / 3) 100%;
    animation: l7 1s infinite linear;
}

.whiteLoader {
    width: 40px;
    aspect-ratio: 4;
    background: no-repeat radial-gradient(circle closest-side, #ffffff 90%, #0000) 0% 50%,
    no-repeat radial-gradient(circle closest-side, #ffffff 90%, #0000) 50% 50%,
    no-repeat radial-gradient(circle closest-side, #ffffff 90%, #0000) 100% 50%;
    background-size: calc(100% / 3) 100%;
    animation: l7 1s infinite linear;
}

@keyframes l7 {
    33% {
        background-size: calc(100% / 3) 0%, calc(100% / 3) 100%, calc(100% / 3) 100%
    }
    50% {
        background-size: calc(100% / 3) 100%, calc(100% / 3) 0%, calc(100% / 3) 100%
    }
    66% {
        background-size: calc(100% / 3) 100%, calc(100% / 3) 100%, calc(100% / 3) 0%
    }
}
</style>
