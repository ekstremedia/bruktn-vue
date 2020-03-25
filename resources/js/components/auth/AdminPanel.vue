<template>
    <div>
        <div v-if="user.role < 2">
            <no-auth></no-auth>
        </div>
        <div v-else>
            <v-container>
                <v-row>
                    <span class="display-1">
                        <v-icon class="" color="red">mdi-lock</v-icon>
                        Admin-panel
                    </span>
                </v-row>
                <v-divider />
                <v-row cols="12" xl="10" lg="10">
                    <v-tabs v-model="tab" background-color="red darken-3"  dark>
                        <v-tab>
                            <v-icon class="mr-4">mdi-account-multiple</v-icon>
                            Brukere
                        </v-tab>
                        <v-tab>
                            <v-icon class="mr-4">mdi-settings</v-icon>
                            Annet
                        </v-tab>
                    </v-tabs>

                    <v-tabs-items v-model="tab" v-if="users">
                        <v-tab-item>
                            <v-card flat>
                                <v-card-text>
                                    <v-btn color="primary">
                                        <v-icon left dark
                                            >mdi-account-plus</v-icon
                                        >
                                        Legg til ny bruker
                                    </v-btn>
                                    <v-divider class="mt-2"></v-divider>
                                    <v-simple-table justify="center">
                                        <template v-slot:default>
                                            <thead>
                                                <tr>
                                                    <th class="text-left">
                                                        ID
                                                    </th>
                                                    <th class="text-left">
                                                        Namn
                                                    </th>
                                                    <th class="text-left">
                                                        Epost
                                                    </th>
                                                    <th class="text-left">
                                                        Rolle
                                                    </th>
                                                    <th class="text-left">
                                                        Verktøy
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="user in users"
                                                    :key="user.id"
                                                >
                                                    <td>{{ user.id }}</td>
                                                    <td>{{ user.name }}</td>
                                                    <td>{{ user.email }}</td>
                                                    <td>{{ user.role }}</td>
                                                    <td>
                                                        <v-btn color="primary">
                                                            <v-icon left dark
                                                                >mdi-account-star</v-icon
                                                            >
                                                            Rediger
                                                        </v-btn>
                                                        <v-btn color="error">
                                                            <v-icon left dark
                                                                >mdi-account-minus</v-icon
                                                            >
                                                            Slett
                                                        </v-btn>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </template>
                                    </v-simple-table>
                                </v-card-text>
                            </v-card>
                        </v-tab-item>
                        <v-tab-item>
                            <v-card flat>
                                <v-card-text>
                                    Annet
                                </v-card-text>
                            </v-card>
                        </v-tab-item>
                    </v-tabs-items>
                </v-row>
            </v-container>
        </div>
    </div>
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
    data() {
        return {
            tab: null,
            users: null
        };
    },
    mounted() {
        this.getUsers();
    },
    methods: {
        async getUsers() {
            let response = await axios.get("api/getUsers");
            if (response.data) {
                this.users = response.data;
            }
        }
    }
};
</script>
