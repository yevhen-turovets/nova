<template>
    <div class="flex items-center justify-center w-full absolute bg-white dark no-data" dusk="content">
        <h1 class="font-normal text-xl md:text-xl mb-3 flex items-center mt-6">
            <span>No Seller matched the given criteria.</span>
        </h1>
    </div>
</template>

<style scoped>
.no-data{
    bottom: 0;
    z-index: 1;
    height: 222px;
}

.dark .no-data {
    background: #17181B;
}
</style>