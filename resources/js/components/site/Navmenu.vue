<template>
  <v-menu bottom left :offset-y="offsetY" :open-on-hover="openOnHover" transition="slide-y-transition" :close-on-click='closeOnClick'>
    <template v-slot:activator="{ on }">
      <v-btn dark icon v-on="on">
        <v-icon>mdi-dots-vertical</v-icon>
      </v-btn>
    </template>

    <v-list>
      <v-list-item  to="/login">
        <v-list-item-title>
            Logg inn
            </v-list-item-title>
      </v-list-item>
    </v-list>
  </v-menu>
</template>
<script>
export default {
  data: () => ({
    offsetY: true,
    openOnHover: true,
    closeOnClick: false
  })
};
</script>