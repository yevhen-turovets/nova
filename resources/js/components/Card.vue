<template>
    <div class="flex justify-between items-center bg-white p-4 shadow rounded-lg">
       <div class="card-section">
          <h2>Today Sales</h2>
          <p class="text-2xl">${{ result.todaySales }}</p>
       </div>
       <div class="card-section">
          <h2>Week Sales</h2>
          <p class="text-2xl">${{ result.weekSales }}</p>
       </div>
       <div class="card-section">
          <h2>Month Sales</h2>
          <p class="text-2xl">${{ result.monthSales }}</p>
       </div>
       <div class="card-section">
          <h2>Year Sales</h2>
          <p class="text-2xl">${{ result.yearSales }}</p>
       </div>
    </div>
 </template>

 <script>
 export default {
     props: {
         result: Object
     }
 }
 </script>
