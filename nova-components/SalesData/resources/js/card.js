import Card from "./components/Card.vue"

console.log('SalesData card.js is being executed');

Nova.booting((app, store) => {
  console.log('Nova booting callback for SalesData is being executed');
  app.component('sales-data', Card);
  console.log('SalesData component registered');
})

console.log('SalesData card.js execution completed');
