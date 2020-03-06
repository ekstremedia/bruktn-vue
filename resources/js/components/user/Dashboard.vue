<template>
    <div>

        User dashboard

        {{ user }}

    </div>
</template>

<script>
import { mapGetters, mapActions } from 'vuex'
export default {
    computed: {
      ...mapGetters({
        authenticated: 'auth/authenticated' ,
        user: 'auth/user' 
      })
    },
    methods: {

    }
}
</script>