/** Brukt'n Imports */
import CdComponent from "./components/cd/CdComponent.vue";
import Navbar from "./components/site/Navbar.vue";
import Navmenu from "./components/site/Navmenu.vue";
import Login from "./components/auth/Login.vue";
import ScanBarcodes from "./components/scan/ScanBarcodes.vue";
import NoAuth from "./components/auth/NoAuth.vue";
import AdminPanel from "./components/auth/AdminPanel.vue";

/* Other imports */
import VueBarcode from "@chenfengyuan/vue-barcode";
import vueHeadful from "vue-headful";

/* Font Awesome */
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import { fas } from "@fortawesome/free-solid-svg-icons";
import { far } from "@fortawesome/free-regular-svg-icons";
import { fab } from "@fortawesome/free-brands-svg-icons";

/** Brukt'n Components */
Vue.component("cdcomponent", CdComponent);
Vue.component("navbar", Navbar);
Vue.component("navmenu", Navmenu);
Vue.component("login", Login);
Vue.component("scanbarcodes", ScanBarcodes);
Vue.component("no-auth", NoAuth);
Vue.component("admin-panel", AdminPanel);

/** Other components */
Vue.component("vue-headful", vueHeadful);
Vue.component(VueBarcode.name, VueBarcode);
Vue.component("font-awesome-icon", FontAwesomeIcon);

library.add(fab, far, fas);
