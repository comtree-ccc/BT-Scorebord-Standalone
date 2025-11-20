import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

import "bootstrap/dist/css/bootstrap.min.css"
import "bootstrap"
import "@popperjs/core"

import axios from "axios";
window.axios = axios;

import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

import { FontAwesomeIcon } from "./plugins/fontawesome";

const app = createApp(App)

app.use(router)
app.use(VueSweetalert2);

app.component("fa", FontAwesomeIcon);

app.mount('#app')
