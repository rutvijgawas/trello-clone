import { createRouter, createWebHistory } from 'vue-router'

import Login from '../pages/auth/Login.vue'
import Register from '../pages/auth/Register.vue'
import Dashboard from '../pages/Dashboard.vue'
import Boards from '../pages/Boards.vue'
import BoardShow from '../pages/BoardShow.vue'

const routes = [
    {
        path: '/',
        redirect: '/dashboard',
    },
    {
        path: '/',
        redirect: '/login',
    },

    {
        path: '/login',
        component: Login,
    },

    {
        path: '/register',
        component: Register,
    },
    {
        path: '/dashboard',
        component: Dashboard,
        meta: { requiresAuth: true },
    },
    {
        path: '/boards',
        component: Boards,
        meta: { requiresAuth: true },
    },
    {
        path: '/boards/:id',
        component: BoardShow,
        meta: { requiresAuth: true },
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach((to, from, next) => {

    const token = localStorage.getItem('token')

    if (to.meta.requiresAuth && !token) {
        return next('/login')
    }

    if (to.meta.guest && token) {
        return next('/dashboard')
    }

    next()
})

export default router