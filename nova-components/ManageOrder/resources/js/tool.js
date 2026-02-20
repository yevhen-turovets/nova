import ManageOrder from './pages/ManageOrder.vue'

Nova.booting((app, store) => {
  Nova.inertia('ManageOrder', ManageOrder)
})
