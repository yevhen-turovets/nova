import Tool from './pages/Tool'
import ChatComponent from './components/ChatComponent.vue';
import Settings from './components/Settings.vue';

Nova.booting((app, store) => {
  Nova.inertia('ChatComponent', ChatComponent);
  Nova.inertia('Settings', Settings)

})
