<template>
    <v-card flat height="80px" tile>
        <v-toolbar dense color="blue lighten-4">
            <router-link to="/">
                <v-toolbar-title class="mr-4">Brukt'n</v-toolbar-title>
            </router-link>
            <v-btn route to="/" class="mr-2" text color="blue darken-3"
                >Heim</v-btn
            >
            <v-btn color="blue darken-3" to="/cd" class="mr-2" text>
                <font-awesome-icon
                    size="lg"
                    icon="compact-disc"
                    to="/"
                    class="mr-2"
                />CD'er
            </v-btn>
            <v-btn color="blue darken-3" to="/randomcd" class="mr-2" text>
                <font-awesome-icon
                    size="lg"
                    icon="compact-disc"
                    to="/"
                    class="mr-2"
                />
                Random CD
            </v-btn>
            <v-btn
                to="/user/dashboard"
                class="mr-2"
                v-if="authenticated"
                text
                color="blue darken-3"
                >Dashboard</v-btn
            >
            <v-btn
                to="/scan/barcodes"
                class="mr-2"
                v-if="authenticated"
                text
                color="blue darken-3"
                ><font-awesome-icon
                    size="lg"
                    icon="barcode"
                    to="/"
                    class="mr-2"
                />
                Scan</v-btn
            >
            <v-spacer></v-spacer>
            <v-btn to="/login" v-if="!authenticated" text>Logg inn</v-btn>
            <v-btn
                to="/logout"
                v-if="authenticated"
                @click.prevent="signOut"
                text
                >Logg ut, {{ user.name }}
            </v-btn>
            <v-btn icon>
                <v-icon>mdi-magnify</v-icon>
            </v-btn>

            <v-btn icon>
                <v-icon>mdi-heart</v-icon>
            </v-btn>
            <navmenu></navmenu>
        </v-toolbar>
    </v-card>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    computed: {
        ...mapGetters({
            authenticated: "auth/authenticated",
            user: "auth/user"
        })
    },
    methods: {
        ...mapActions({
            signOutAction: "auth/signOut"
        }),
        signOut() {
            this.signOutAction().then(() => {
                this.$router.replace({
                    name: "welcome"
                });
            });
        }
    }
};
</script>
