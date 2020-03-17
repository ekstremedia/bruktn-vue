/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./bootstrap");

window.Vue = require("vue");

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// const files = require.context('./', true, /\.vue$/i)
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))
import VueAxios from "vue-axios";
import axios from "axios";
import VueRouter from "vue-router";
import routes from "./routes";
import vuetify from "./plugins/vuetify";
import "@mdi/font/css/materialdesignicons.css";
import { library } from "@fortawesome/fontawesome-svg-core";
import { fas } from "@fortawesome/free-solid-svg-icons";
import { far } from "@fortawesome/free-regular-svg-icons";
import { fab } from "@fortawesome/free-brands-svg-icons";
import store from "./store";
import vueHeadful from "vue-headful";

const moment = require("moment");
require("moment/locale/nb");
Vue.use(require("vue-moment"), {
    moment
});

import CdComponent from "./components/cd/CdComponent.vue";
import Navbar from "./components/site/Navbar.vue";
import Navmenu from "./components/site/Navmenu.vue";
import Login from "./components/auth/Login.vue";
import ScanBarcodes from "./components/scan/ScanBarcodes.vue";
import VueBarcode from "@chenfengyuan/vue-barcode";

Vue.component("cdcomponent", CdComponent);
Vue.component("navbar", Navbar);
Vue.component("navmenu", Navmenu);
Vue.component("login", Login);
Vue.component("scanbarcodes", ScanBarcodes);
Vue.component("vue-headful", vueHeadful);
Vue.component(VueBarcode.name, VueBarcode);

library.add(fab, far, fas);

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
Vue.component("font-awesome-icon", FontAwesomeIcon);

axios.defaults.baseURL = "http://localhost/bruktn/public/";
require("./subscriber");

store.dispatch("auth/attempt", localStorage.getItem("token")).then(() => {
    const app = new Vue({
        el: "#app",
        router,
        vuetify,
        store
    });
});
// Vue.use(Vuetify)
Vue.use(VueRouter);
Vue.use(VueAxios, axios);

const router = new VueRouter({
    mode: "history",
    base: "/bruktn/public/",
    routes
});
