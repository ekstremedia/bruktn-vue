<template>
    <div v-if="cd">
        <v-row>
            <v-col lg="5" xl="4" md="4" sm="12" xs="12">
                <v-tooltip top>
                    <template v-slot:activator="{ on }">
                        <v-img
                            :src="cd.cover_image"
                            class="rounded"
                            v-on="on"
                        />
                    </template>
                    <span>{{ cd.title }}</span>
                </v-tooltip>
            </v-col>

            <v-col lg="7" xl="8" md="8" sm="12" xs="12">
                <span class="display-1 text-center">
                    <v-tooltip top v-if="cd.format == 'CD'">
                        <template v-slot:activator="{ on }">
                            <font-awesome-icon
                                v-on="on"
                                size="lg"
                                icon="compact-disc"
                                to="/"
                                class="mr-2"
                            />
                        </template>
                        <span>CD-plate</span>
                    </v-tooltip>

                    <v-tooltip top v-if="cd.format == 'Vinyl'">
                        <template v-slot:activator="{ on }">
                            <font-awesome-icon
                                v-on="on"
                                size="lg"
                                icon="record-vinyl"
                                to="/"
                                class="mr-2"
                            />
                        </template>
                        <span>Vinyl</span>
                    </v-tooltip>

                    {{ cd.title }}
                </span>

                <v-divider class="mt-2"></v-divider>

                <v-chip
                    class="ma-2"
                    color="orange"
                    label
                    text-color="white"
                    v-if="cd.status == 'PENDING'"
                >
                    <v-icon left>mdi-access-point-network-off</v-icon>
                    Ikkje offentlig
                </v-chip>
                <v-chip
                    class="ma-2"
                    color="green"
                    label
                    text-color="white"
                    v-if="cd.status == 'PUBLISHED'"
                >
                    <v-icon left>mdi-access-point-network</v-icon>
                    Offentlig
                </v-chip>

                <v-simple-table>
                    <template v-slot:default>
                        <tbody>
                            <tr v-if="cd.label">
                                <td class="font-italic font-weight-bold">
                                    Label
                                </td>
                                <td>{{ cd.label }}</td>
                            </tr>
                            <tr v-if="cd.style">
                                <td class="font-italic font-weight-bold">
                                    Stil
                                </td>
                                <td>{{ cd.style }}</td>
                            </tr>
                            <tr v-if="cd.genre">
                                <td class="font-italic font-weight-bold">
                                    Genre
                                </td>
                                <td>{{ cd.genre }}</td>
                            </tr>
                            <tr v-if="cd.year">
                                <td class="font-italic font-weight-bold">År</td>
                                <td>{{ cd.year }}</td>
                            </tr>
                            <tr v-if="cd.country">
                                <td class="font-italic font-weight-bold">
                                    Land
                                </td>
                                <td>{{ cd.country }}</td>
                            </tr>
                            <tr v-if="cd.series">
                                <td class="font-italic font-weight-bold">
                                    Serie
                                </td>
                                <td>{{ cd.series }}</td>
                            </tr>
                            <tr v-if="cd.uri">
                                <td class="font-italic font-weight-bold">
                                    Utvidet info
                                </td>
                                <td>
                                    <a :href="cd.uri" target="_blank">
                                        {{ cd.uri }}
                                    </a>
                                </td>
                            </tr>
                            <tr v-if="cd.notes">
                                <td
                                    colspan="2"
                                    class="pa-3 subtitle-2"
                                    v-html="cd.notes"
                                ></td>
                            </tr>
                        </tbody>
                    </template>
                </v-simple-table>
            </v-col>
        </v-row>
        <v-divider class="pa-3 mt-2"></v-divider>
        <v-row class="justify-center" v-if="cd.track && cd.track.length > 0">
            <v-col lg="8" xl="8" md="12" sm="12" xs="12">
                <p class="headline text-center">Lydspor</p>
                <v-simple-table :dense="true">
                    <template v-slot:default>
                        <thead>
                            <tr>
                                <th class="text-left">Spor</th>
                                <th class="text-left" v-if="cd.various_artists">
                                    Artist
                                </th>
                                <th class="text-left">Tittel</th>
                                <th class="text-left">Lengde</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="track in cd.track" :key="track.id">
                                <td>{{ track.position }}</td>
                                <td
                                    v-if="cd.various_artists"
                                    v-html="track.artist"
                                ></td>
                                <td v-html="track.title"></td>
                                <td>{{ track.duration }}</td>
                            </tr>
                        </tbody>
                    </template>
                </v-simple-table>
            </v-col>
        </v-row>
    </div>
</template>
<script>
export default {
  props: ["cd"]
};
</script>