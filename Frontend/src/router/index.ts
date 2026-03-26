import { createRouter, createWebHistory } from 'vue-router'
import DashboardView from '../views/DashboardView.vue'
import LoginView from '../views/LoginView.vue'
import ListTicketView from '@/views/ListTicketView.vue'
import DetailTicketView from '@/views/DetailTicketView.vue'
import CreateTicketView from '@/views/createTicketView.vue'
import UpdateUserView from '@/views/UpdateUserView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      redirect: '/login',
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: DashboardView,
    },
    {
      path: '/ticket',
      name: 'ticket',
      component: ListTicketView,
    },
    {
      path: '/ticketDetail/:code',
      name: 'ticketDetail',
      component: DetailTicketView,
    },
    {
      path: '/createTicket',
      name: 'createTicket',
      component: CreateTicketView,
    },
    {
      path: '/updateUser',
      name: 'updateUser',
      component: UpdateUserView,
    },
  ],
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('auth_token')
  if(to.name !== 'login' && !token) {
    alert('silahkan login terlebih dahulu')
    next({name: 'login'})
  } else if (to.name === 'login' && token) {
    next({name: 'dashboard'})
  } else {
    next()
  }
})

export default router
