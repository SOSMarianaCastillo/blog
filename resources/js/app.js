import './bootstrap';
import Vue from 'vue';

// Components globales
Vue.component('app-shell', require('./components/AppShell.vue').default);
Vue.component('dashboard-component', require('./components/DashboardComponent.vue').default);
Vue.component('welcome-component', require('./components/WelcomeComponent.vue').default);
Vue.component('navigation-component', require('./components/NavigationComponent.vue').default);

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('vue-root');
    if (root) {
        new Vue({ el: '#vue-root' });
    }
    
    // Montar componentes individuales
    const dashboardApp = document.getElementById('dashboard-app');
    if (dashboardApp) {
        new Vue({ el: '#dashboard-app' });
    }
    
    const welcomeApp = document.getElementById('welcome-app');
    if (welcomeApp) {
        new Vue({ el: '#welcome-app' });
    }
    
    const navApp = document.getElementById('navigation-dropdown-app');
    if (navApp) {
        new Vue({ el: '#navigation-dropdown-app' });
    }
});
