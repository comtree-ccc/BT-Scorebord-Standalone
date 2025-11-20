import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', name: 'home', component: () => import("../views/HomeView.vue")},
    { path: '/Scorebord', name: 'Scorebord', component: () => import("../views/ScorebordView.vue")},
    { path: '/ScorebordAdmin', name: 'ScorebordAdmin', component: () => import("../views/ScorebordAdminView.vue")},

    { path: "/producten", name: "products", component: () => import("../views/scorebordBudget/producten/index.vue")},
    { path: "/producten/create", name: "products.create", component: () => import("../views/scorebordBudget/producten/create.vue")},
    { path: "/producten/:id/edit", name: "products.edit", component: () => import("../views/scorebordBudget/producten/edit.vue")},

    { path: "/agents", name: "agents", component: () => import("../views/scorebordBudget/agents/index.vue")},
    { path: "/agents/create", name: "agents.create", component: () => import("../views/scorebordBudget/agents/create.vue")},
    { path: "/agents/:id/edit", name: "agents.edit", component: () => import("../views/scorebordBudget/agents/edit.vue")},
  ]
})

export default router
