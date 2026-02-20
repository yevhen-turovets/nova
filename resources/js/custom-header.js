Nova.booting(async (Vue, router, store) => {
    const CustomHeader = (await import('../js/components/CustomHeader.vue')).default;
    console.log("CustomHeader");
    Vue.component('custom-header', CustomHeader);
});
