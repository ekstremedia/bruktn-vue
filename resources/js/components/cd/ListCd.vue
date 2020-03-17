<template>
    <v-container class="my-5">
        <template>
            <v-card v-if="cds">
                <v-card-title>
                    Nutrition
                    <v-spacer></v-spacer>
                    <v-text-field
                        v-model="search"
                        append-icon="mdi-magnify"
                        label="Search"
                        single-line
                        hide-details
                    ></v-text-field>
                </v-card-title>
                <v-data-table
                    :headers="headers"
                    :items="cds"
                    :search="search"
                ></v-data-table>
            </v-card>
        </template>
        <!-- <div v-if="cds">{{cds}}</div> -->
    </v-container>
</template>

<script>
export default {
    data() {
        return {
            cds: null,
            loading: true,
            search: "",
            headers: [
                {
                    text: "Tittel",
                    align: "start",
                    sortable: true,
                    value: "title"
                },
                { text: "Calories", value: "calories" },
                { text: "Fat (g)", value: "fat" },
                { text: "Carbs (g)", value: "carbs" },
                { text: "Protein (g)", value: "protein" },
                { text: "Iron (%)", value: "iron" }
            ]
        };
    },
    mounted() {
        this.getCds();
    },
    methods: {
        async getCds(barcode) {
            let response = await axios.get("getCDs");

            if (response.data) {
                this.loading = false;
                this.cds = response.data;
            }
        }
    }
};
</script>
