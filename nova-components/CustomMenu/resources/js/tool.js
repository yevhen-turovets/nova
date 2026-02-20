import CustomMenu from './components/CustomMenu.vue'
import Tool from './pages/Tool'

Nova.booting((app, store) => {
    Nova.inertia('CustomMenu', Tool)
    app.component('custom-menu', CustomMenu)
})
