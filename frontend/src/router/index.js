import { createRouter, createWebHistory } from "vue-router";
import Dashboard from '../page/Home.vue';

const routes = [
    {
        path: '/',
        name: 'dashboard',
        component: Dashboard
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

const isLoggedIn = () => {
    return !!localStorage.getItem('token');
}

router.beforeEach((to, from, next) => {
    
})

export default router;