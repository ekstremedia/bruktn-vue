<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use JWTAuth;

class BruktnController extends Controller
{
    public function me() {
        // $token = auth()->tokenById(1);
        // $user = auth()->user();
        // $token = JWTAuth::getToken();

        // $user = JWTAuth::toUser(JWTAuth::getToken());
        // $user = JWTAuth::toUser("eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2JydWt0blwvcHVibGljXC9hcGlcL2F1dGhcL3NpZ25pbiIsImlhdCI6MTU4MzA4ODAwMCwiZXhwIjoyMTgzMDg3OTQwLCJuYmYiOjE1ODMwODgwMDAsImp0aSI6ImdhMjZSYWhKUXRUcldCTzIiLCJzdWIiOjEsInBydiI6Ijg3ZTBhZjFlZjlmZDE1ODEyZmRlYzk3MTUzYTE0ZTBiMDQ3NTQ2YWEifQ.JuYTZSjTNA4_NfR7y9WgKm4RWqbP9XySHuYbj3lphLY");
        // return "sfdgfds";
        // return $token;

        // $credentials = ['email' =>'terjen@gmail.com', 'password' => 'password'];
        // if (auth()->validate($credentials)) {
            // $user = auth()->user();
            // return $user;
        // }
        // $token = JWTAuth::attempt([
        //     'email'   =>'terjen@gmail.com',
        //     'password'=> 'password'
        // ]);
        // return $this->user = JWTAuth::parseToken($token)->authenticate();
        // $currentUser = Auth::user();

        // return $currentUser;
    //     if (! $user = JWTAuth::parseToken()->authenticate()) {
    //         return response()->json(['user_not_found'], 404);
    // }


    $user = JWTAuth::parseToken()->authenticate();
    $userId = $user->id;
    return $userId;
    }

    public function test() {
        $cd = $this->getCd("7045790001984");
        if (!empty($cd)) {
            return $cd;
        } else {
            echo "Ikke funnet";
        }
      }

    public function getCd($cdbarcode) {
          $barcode = $cdbarcode;
          $funnet = false;
          $cd = "";
  
          $client = \Discogs\ClientFactory::factory([
              'defaults' => [
                  'headers' => ['User-Agent' => 'bruktn/0.1 +http://www.bruktn.no'],
                  'query' => [
                      'key' => 'qrsjNwQSZUnwRWsqWceA',
                      'secret' => 'ULpUbOJHCqTgdCCMqREwbHCvoeqKCnzT',
                  ],                
              ]
          ]);
  
          $response = $client->search([
              'q' => $barcode
          ]);
        if (!empty($response['results'])) {
 
        //   dd($response);
              
          if (isset($response['results'][0])) {
              $cd = $response['results'][0];
              $funnet = true;
              $cdArray['barcode'] = $title = $barcode;
              $cdArray['title'] = $title = $cd['title'];
              if (isset($cd['style'])) { 
                  $tmpStyles = "";
                  foreach($cd['style'] as $style) {
                      $tmpStyles .= $style;
                      if(next( $cd['style'])) {
                          $tmpStyles .=  ", ";
                      }
                  }
                  $cdArray['style'] = $tmpStyles;
              }
  
              if (isset($cd['label'])) { 
                  $tmpLabel = "";
                  foreach($cd['label'] as $label) {
                      $tmpLabel .= $label;
                      if(next( $cd['label'])) {
                          $tmpLabel .=  ", ";
                      }
                  }
                  $cdArray['label'] = $tmpLabel;
              }
  
              if (isset($cd['genre'])) { 
                  $tmpGenre = "";
                  foreach($cd['genre'] as $genre) {
                      $tmpGenre .= $genre;
                      if(next( $cd['genre'])) {
                          $tmpGenre .=  ", ";
                      }
                  }
                  $cdArray['genre'] = $tmpGenre;
              }
  
  
            //   $release = $client->getRelease([
            //       'id' => $cd['id']
            //   ]);
  
            //   dd($release['lowest_price']);
  
              if(isset($cd['country'])) { $cdArray['country'] = $cd['country']; }
              @$cdArray['uri'] =  $cd['uri'];
              @$cdArray['master_url'] = $cd['master_url'];
              @$cdArray['cover_image']  = $cd['cover_image'];
              @$cdArray['thumb'] = $cd['thumb'];
              @$cdArray['year'] = $cd['year'];
              @$cdArray['lowest_price'] = $cd['lowest_price'];
              @$cdArray['resource_url'] = $cd['resource_url'];
              @$cdArray['master_id']  = $cd['master_id'];
              @$cdArray['discogs_id'] = $cd['id'];
              if (isset($cd['formats'][0]['name'])) { $cdArray['format'] = $cd['formats'][0]['name']; }
              // $cd->title = $response->results[0];

              $album = $this->findAlbum($cd['id']);

              if ($album) {
                  @$cdArray['released'] = $album['released'];
                  @$cdArray['released_formatted'] = $album['released_formatted'];
                  @$cdArray['album_title'] = $album['album_title'];
                  @$cdArray['notes'] = $album['notes'];
                  @$cdArray['uri'] = $album['album_uri'];
                  @$cdArray['resource_url'] = $album['album_resource_url'];
                  @$cdArray['series'] = $album['series'];
                  @$cdArray['artists'] = $album['artists'];
              } 


          }
          // dd($cd);
          return $cdArray;
        } else {
            return null;
        }
          
          // return $response;
      }

      public function album() {
          $album = $this->findAlbum("101650");
          return $album;
        //   if ($album) {
        //       echo "Found album";
        //   } else {
        //       echo "No album";
        //   }
      }
      public function findAlbum($discogs_id) {
        $caught = false;
        @$client = \Discogs\ClientFactory::factory([
            'defaults' => [
                'headers' => ['User-Agent' => 'bruktn/0.1 +http://www.bruktn.no'],
                'query' => [
                    'key' => 'qrsjNwQSZUnwRWsqWceA',
                    'secret' => 'ULpUbOJHCqTgdCCMqREwbHCvoeqKCnzT',
                ],                
            ]
        ]);
        $albumArray = [];

        try {
        $release = $client->getRelease([
            'id' => $discogs_id
        ]);  
        } catch (\GuzzleHttp\Command\Exception\CommandClientException $e) {
            $albumArray['found'] = "false";
            $caught = true;
        } finally {
    }
    if ($caught == true) { $albumArray['found'] = "false"; } else {
        $albumArray['found'] = "true";
    }

    if ( $albumArray['found'] == "true") {
        if (isset($release['title'])) {  $albumArray['album_title'] = $release['title']; }
        if (isset($release['released_formatted'])) {  $albumArray['released_formatted'] = $release['released_formatted']; }
        if (isset($release['released'])) {  $albumArray['released'] = $release['released']; }
        if (isset($release['notes'])) {  $albumArray['notes'] = $release['notes']; }
        if (isset($release['uri'])) {  $albumArray['uri'] = $release['uri']; }
        if (isset($release['resource_url'])) {  $albumArray['resource_url'] = $release['resource_url']; }
        if (isset($release['series'][0])) {  $albumArray['series'] = $release['series'][0]['name']; }
        if (isset($release['artists'][0])) {  $albumArray['artists'] = $release['artists'][0]['name']; }

        // foreach($release['images'] as $image) {
        //     $albumImage = new Albumimage;
        //     // $this->imageToAlbum($album, $image);
        //     if (isset($image['uri'])) {  $albumImage->uri = $image['uri']; }
        //     if (isset($image['height'])) {  $albumImage->height = $image['height']; }
        //     if (isset($image['width'])) {  $albumImage->width = $image['width']; }
        //     if (isset($image['type'])) {  $albumImage->type = $image['type']; }
        //     $albumImage->save();
        //     $albumArray['albumimage()->attach($albumImage);
        // }

        // foreach($release['tracklist'] as $track) {
        //         $tmpTrack = new Track();    
        //         if (isset($track['position'])) {  $tmpTrack->position = $track['position']; }
        //         if (isset($track['title'])) {  $tmpTrack->title = $track['title']; }
        //         if (isset($track['duration'])) {  $tmpTrack->duration = $track['duration']; }
        //         if (isset($track['type_'])) {  $tmpTrack->type = $track['type_']; }
        //         $tmpTrack->save();
        //         $albumArray['track()->attach($tmpTrack);
        //         // echo $artist;
        // }

        return $albumArray;

    } else {
        return null;
    }

    }


      

}