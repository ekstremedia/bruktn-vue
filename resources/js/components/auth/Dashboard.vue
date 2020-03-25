<template>
    <v-container>
        User dashboard
        {{ user }}
        <v-btn v-if="user.role > 1" route to="/auth/panel">Admin-panel</v-btn>
        <no-auth></no-auth>
    </v-container>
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
    methods: {}
};
</script>
