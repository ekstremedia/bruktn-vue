
<html>
    <head>
        <title>Brukt'n Vue</title>
        <link rel="stylesheet" href="{{ url('css/app.css')}}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href='https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Material+Icons' rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css" rel="stylesheet">

    </head>
    <body>
        <v-app id="app">
<!-- App.vue -->
            <navbar></navbar>
            {{-- <v-content class="mx-4 mb-4"> --}}
                <transition name="fader" mode="out-in">
                <router-view></router-view>
                </transition>
              {{-- </v-content> --}}
        </v-app>
        <script src="{{ url('js/app.js')}}"></script>
    </body>
</html>