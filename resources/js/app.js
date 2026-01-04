import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia'; // Optional
import App from './App.vue';

import router from './router';

// Create Pinia store (optional)
const pinia = createPinia();

// Create Vue app
const app = createApp(App);

// Use plugins
app.use(router);
app.use(pinia);

// Mount app
app.mount('#app');
