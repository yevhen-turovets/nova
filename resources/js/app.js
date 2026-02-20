import './bootstrap';
import CustomPagination from './components/CustomPagination.vue';

console.log("Loaded component");
Nova.booting((app, store) => {
    console.log("I am nova custom compoentn");
    app.component('custom-pagination', CustomPagination);
});
// console.log("checking");
// Nova.booting((Vue, store) => {
//     console.log("I am loaded");
//     Vue.component("CustomMenu", require("./components/CustomMenu").default);
//   });
