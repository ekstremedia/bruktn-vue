<template>
    <transition name="fade">
        <v-container v-if="cd">
            <vue-headful title="Tilfeldig CD" description="" />
            <v-btn small color="primary" @click="getCd">Randomize</v-btn>
            <cdcomponent v-bind:cd="cd"></cdcomponent>
        </v-container>
    </transition>
</template>
<style scoped>
.fade-leave-active {
    transition: none;
}
.fade-enter-active {
    transition: opacity 0.5s;
}
.fade-enter, .fade-leave-to /* .fade-leave-active below version 2.1.8 */ {
    opacity: 0;
}
</style>
<script>
export default {
    data() {
        return {
            cd: null,
            loading: true
        };
    },
    mounted() {
        this.getCd();
    },
    methods: {
        async getCd(barcode) {
            let response = await axios.get("randomCD", {
                user: this.user,
                barcode: barcode
            });

            if (response.data) {
                this.loading = false;
                this.cd = response.data;
            }
        }
    }
};
</script>
