<template>
    <v-container v-if="cd">
        <vue-headful title="Tilfeldig CD" description="" />
        <v-btn small color="primary" @click="getCd">Randomize</v-btn>
        <cdcomponent v-bind:cd="cd"></cdcomponent>
    </v-container>
</template>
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
