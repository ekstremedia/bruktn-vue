<template>
  <div>
    <template>
      <form @submit.prevent="submit">
        <v-card class="mx-auto" max-width="400">
          <v-img class="white--text align-end" height="200px" src="img/bruktn-400-o.jpg">
            <v-card-title class="white--text">Logg inn</v-card-title>
          </v-img>

          <v-row class="mt-4" justify="center" no-gutters v-if="errorLogin">
            <v-col md="10">
              <v-alert :type="alert">Eposten eller passordet er feil.</v-alert>
            </v-col>
          </v-row>
          <v-row class="mt-2" justify="center" no-gutters>
            <v-col md="10">
              <v-text-field
                v-model="form.email"
                label="Epost"
                :rules="form.emailRules"
                filled
                required
                browserAutocomplete="new-password"
                autocomplete="new-password"
              ></v-text-field>
            </v-col>
          </v-row>

          <v-row class justify="center" no-gutters>
            <v-col md="10">
              <v-text-field
                v-model="form.password"
                :append-icon="form.passwordShow ? 'mdi-eye' : 'mdi-eye-off'"
                :rules="[form.passwordRules.required, form.passwordRules.min]"
                :type="form.passwordShow ? 'text' : 'password'"
                name="input-10-2"
                label="Passord"
                filled
                hint="At least 8 characters"
                value="wqfasds"
                class="input-group--focused"
                autocomplete="new-password"
                browserAutocomplete="new-password"
                @click:append="form.passwordShow = !form.passwordShow"
              ></v-text-field>
            </v-col>
          </v-row>

          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn type="submit" color="primary">Logg inn</v-btn>
          </v-card-actions>
        </v-card>
      </form>
    </template>
  </div>
</template>


</div>
</template>

<script>  
import { mapActions } from 'vuex'

export default {
  data: () => ({
    alert: "error",
    errorLogin: false,
    form: {
      email: "terjen@gmail.com",
      password: "",
      passwordRules: {
        required: value => !!value || "Required.",
        min: v => v.length >= 8 || "Min 8 characters",
        emailMatch: () => "The email and password you entered don't match"
      },
      passwordShow: false,
      emailRules: [
        v => !!v || "Epost-feltet kreves",
        v => /.+@.+/.test(v) || "Eposten må være gyldig"
      ]
    }
  }),
  methods: {
    ...mapActions({
      signIn: 'auth/signIn'
    }),
    submit() {
      console.log("Log in btn clicked ")
      this.errorLogin = false;
      this.signIn(this.form).then(() => {
        this.$router.replace({
          name: 'welcome'
        })
      }).catch(() => {
        this.errorLogin = true;
      })
    }
  }
};
</script>