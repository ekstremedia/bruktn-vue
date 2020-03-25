<template>
    <v-container>
        <v-row justify="center">
            <v-col xl="6" lg="6" sm="12" xs="12" md="10">
                    <v-alert
                        class="text-center"
                        type="error"
                        icon="mdi-account-alert"
                        border="left"
                        prominent
                    >
                        Du har ikkje gyldig tilgang til å sjå denne siden. <v-btn class="ml-4" route to="/login">Logg inn</v-btn>
                    </v-alert>
            </v-col>
        </v-row>
    </v-container>
</template>
