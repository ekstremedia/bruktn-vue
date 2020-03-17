<template>
    <div v-if="authenticated">
        <vue-headful
            title="Scan strekkoder"
            description="Skan strekkodene du finner"
        />
        <v-layout row wrap class="justify-center" align="center">
            <v-flex xs10 md8 lg6>
                <span class="headline text-center">Scan strekkoder:</span>
            </v-flex>
        </v-layout>
        <v-layout row wrap class="pa-3 justify-center" align="center">
            <v-flex xs10 md8 lg6>
                <form @submit="onSubmit">
                    <v-text-field
                        prepend-icon="mdi-barcode"
                        v-model="form.barcode"
                        label="Strekkode"
                        class=""
                        ref="bc"
                    ></v-text-field>
                </form>
            </v-flex>
        </v-layout>
        <v-layout row wrap class="px-3 justify-center" align="center">
            <v-flex xs10 md8 lg6>
                <v-btn small color="primary" @click="seAlle()"
                    >Se alle ugjennomgåtte scans</v-btn
                >
                <v-btn small color="primary">Søk etter CD'er</v-btn>
                <v-btn small color="primary">Søk etter bøker</v-btn>
                <v-btn small color="error">Fjern scans</v-btn>
            </v-flex>
        </v-layout>

        <v-container class="my-5" v-if="scans">
            <v-layout row wrap class="px-3">
                <v-flex xs12 md12 class="text-center">
                    <h3>Siste {{ scans.length }} scans</h3>
                    <hr />
                </v-flex>
            </v-layout>
            <v-layout row wrap class="pa-3">
                <v-flex xs6 md3 lg3 xl2>
                    <div class="caption grey--text">Verdi</div>
                </v-flex>
                <v-flex xs6 md4 lg3 xl3>
                    <div class="caption grey--text">Strekkode</div>
                </v-flex>
                <v-flex xs6 md1 lg2 xl3>
                    <div class="caption grey--text">Av</div>
                </v-flex>
                <v-flex xs6 md3 lg3 xl3>
                    <div class="caption grey--text">Dato</div>
                </v-flex>
            </v-layout>

            <transition-group name="slide-up" appear>
                <v-layout
                    row
                    wrap
                    class="pa-3 scan"
                    v-for="scan in scans"
                    :key="scan.id"
                >
                    <v-flex xs6 md3 lg3 xl2>
                        <div class>
                            <router-link
                                :to="{
                                    name: 'barcode',
                                    params: { id: scan.barcode }
                                }"
                                >{{ scan.barcode }}</router-link
                            >
                        </div>
                    </v-flex>
                    <v-flex xs6 md4 lg3 xl3>
                        <div class>
                            <barcode
                                :value="scan.barcode"
                                :options="bcOptions"
                            ></barcode>
                        </div>
                    </v-flex>
                    <v-flex xs6 md1 lg2 xl3>
                        <div class>{{ scan.scanned_by }}</div>
                    </v-flex>
                    <v-flex xs6 md3 lg3 xl3>
                        <div class="caption">
                            {{ scan.created_at | moment("dddd D. MMMM YYYY") }}
                            <i class="far fa-clock fa-fw"></i>
                            {{ scan.created_at | moment("HH:mm:ss") }}
                        </div>
                    </v-flex>
                    <v-flex xs12 md12 lg12 xl12>
                        <v-divider></v-divider>
                    </v-flex>
                </v-layout>
            </transition-group>
        </v-container>
    </div>
</template>

<script>
import axios from "axios";
import { mapGetters, mapActions } from "vuex";
import EventService from "../../services/EventService.js";
import gsap from "gsap";

export default {
    computed: {
        ...mapGetters({
            authenticated: "auth/authenticated",
            user: "auth/user"
        })
    },
    data() {
        return {
            base: app.baseURI,
            bcOptions: {
                height: 20,
                displayValue: false,
                tag: "svg",
                width: 1
            },
            loading: true,
            error: null,
            scans: null,
            inputIsVisible: false,
            form: {
                barcode: ""
            }
        };
    },
    created() {
        this.showInput();
        this.fetchData();
    },
    mounted() {
        // gsap.from(".scan", {
        //     duration: 0.5,
        //     opacity: 0,
        //     scale: 0,
        //     y: 200,
        //     ease: "power1",
        //     stagger: 0.1
        // });
    },
    methods: {
        onSubmit(evt) {
            // alert(form.barcode)
            evt.preventDefault();
            if (this.form.barcode) {
                this.sendAndFetch(this.form.barcode);
            }
        },
        showInput() {
            // Show the input component
            this.inputIsVisible = true;

            // Focus the component, but we have to wait
            // so that it will be showing first.
            this.$nextTick(() => {
                this.focusInput();
            });
        },
        focusInput() {
            //   console.log(this.$refs.bc)
            this.$refs.bc.focus();
        },
        onReset(evt) {
            evt.preventDefault();
            // Reset our form values
            this.form.barcode = "";
            // Trick to reset/clear native browser form validation state
        },
        async seAlle() {
            let retscans = await EventService.fetchAllScans();
            this.scans = retscans.data;
        },
        async fetchData() {
            this.error = this.scans = null;
            this.loading = "true";
            // replace `getPost` with your data fetching util / API wrapper
            // fetch(app.baseURI + "api/fetchScans")
            //     .then(res => res.json())
            //     .then(res => {
            //         this.loading = false;
            //         this.scans = res;
            //     });

            let retscans = await EventService.fetchScans();
            this.scans = retscans.data;

            // console.log(data);
        },
        async sendAndFetch(barcode) {
            let response = await axios.post("api/sendBarcode", {
                user: this.user,
                barcode: barcode
            });
            //   console.log(response.data);
            if (response.data.ok) {
                this.loading = false;
                this.scans = response.data.ok;
                this.form.barcode = null;
            }
            //     this.error = null;
            //   // replace `getPost` with your data fetching util / API wrapper
            //   fetch(app.baseURI+"sendAndFetchScan/"+barcode)
            //     .then(res => res.json())
            //     .then(res => {
            //     console.log(res)
            //       this.form.barcode = null;
            //     if (res.ok) {
            //       this.loading = false;
            //       this.scans = res.ok;
            //     }
            //     if (res.error) {
            //         this.error = res.error
            //     }
            this.focusInput();
        }
    }
};
</script>

<style scoped>
.slide-up-enter {
    /* transform: translateY(-10px); */
    opacity: 0;
}
.slide-up-leave {
}
.slide-up-leave-to {
    transform: translateY(100px);
    opacity: 0;
}
.slide-up-leave {
    transition: all 10s ease-out;
}
.slide-up-enter-active {
    transition: all 1s ease-out;
}

.slide-up-move {
    transition: all 0.2s ease;
}
</style>
