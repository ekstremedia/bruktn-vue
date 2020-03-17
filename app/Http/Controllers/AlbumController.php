<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Barcode;
use App\Album;
use App\Track;


class AlbumController extends Controller
{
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
        // $release = $client->getMaster([
        //     'id' => $discogs_id
        // ]);  
        $release = $client->getRelease([
            'id' => $discogs_id
        ]);  
        // dd($release);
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
        if (isset($release['notes'])) {  $albumArray['notes'] = $release['notes']; }
        if (isset($release['uri'])) {  $albumArray['uri'] = $release['uri']; }
        if (isset($release['lowest_price'])) {  $albumArray['lowest_price'] = $release['lowest_price']; }
        if (isset($release['resource_url'])) {  $albumArray['album_resource_url'] = $release['resource_url']; }
        if (isset($release['series'][0])) {  $albumArray['series'] = $release['series'][0]['name']; }
        if (isset($release['artists'][0])) {  $albumArray['artists'] = $release['artists'][0]['name']; }
        if (isset($release['tracklist'])) {  $albumArray['tracklist'] = $release['tracklist']; }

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

        return $albumArray;

        } else {
            return null;
        }

    }

    public function test() {
        $cd = $this->getCd("724359215624"); //  Various - Idol
        // $cd = $this->getCd("828765256025"); //  Various - Idol
        // $cd = $this->getCd("5099902893822"); // Pink Floyd - Music From The Film More
        // $cd = $this->getCd("724359215624"); // lene marlin
        if (!empty($cd)) {
            return $cd;
        } else {
            echo "Ikke funnet";
        }
      }
    public function randomCD() {
        $rand = Album::all()->random(1)->first();
        // dd($rand);
        $cd = Album::where('id', $rand->id)
        ->with('barcode')
        ->with('track')
        ->first();
        return $cd;
      }
    public function getCDid($id) {
        $cd = Album::where('id', $id)
        ->with('barcode')
        ->with('track')
        ->first();
        return $cd;
      }

    public function getCDs() {
        $cd = Album::with('barcode')
        ->with('track')
        ->get();
        return $cd;
      }

    public function saveAlbum() {
        $cd = $this->getCd("0042282449924"); //  Various - Idol
            $album = new Album();
            @$album->title = $cd['title'];
            @$album->style = $cd['style'];
            @$album->label = $cd['label'];
            @$album->genre = $cd['genre'];
            @$album->country = $cd['country'];
            @$album->uri = $cd['uri'];
            @$album->cover_image = $cd['cover_image'];
            @$album->thumb_image = $cd['thumb_image'];
            @$album->year = $cd['year'];
            @$album->lowest_price = $cd['lowest_price'];
            @$album->resource_url = $cd['resource_url'];
            @$album->master_id = $cd['master_id'];
            @$album->discogs_id = $cd['discogs_id'];
            @$album->format = $cd['format'];
            @$album->album_title = $cd['album_title'];
            @$album->notes = $cd['notes'];
            @$album->series = $cd['series'];
            @$album->various_artists = $cd['various_artists'];
            @$tracklist = $cd['tracklist'];
            // dd($album);
            $album->slug = str_slug($album->title);
            $album->save();
            if ($tracklist) {
                foreach ($tracklist as $track) {
                    $newTrack = new Track();
                    @$newTrack->title = $track['title'];
                    @$newTrack->duration = $track['duration'];
                    @$newTrack->position = $track['position'];
                    if (isset($track['artists'][0]['name']))  { 
                        $newTrack->artist = $track['artists'][0]['name']; 
                    }
                    $newTrack->save();
                    $album->track()->attach($newTrack);
                }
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
  
 
              if(isset($cd['country'])) { $cdArray['country'] = $cd['country']; }
              @$cdArray['uri'] =  $cd['uri'];
              @$cdArray['master_url'] = $cd['master_url'];
              @$cdArray['cover_image']  = $cd['cover_image'];
              @$cdArray['thumb_image'] = $cd['thumb'];
              @$cdArray['year'] = $cd['year'];
              @$cdArray['lowest_price'] = $cd['lowest_price'];
              @$cdArray['resource_url'] = $cd['resource_url'];
              @$cdArray['master_id']  = $cd['master_id'];
              @$cdArray['discogs_id'] = $cd['id'];
              if (isset($cd['formats'][0]['name'])) { $cdArray['format'] = $cd['formats'][0]['name']; }
              if (isset($cd['format'][0])) { $cdArray['format'] = $cd['format'][0]; }

              $album = $this->findAlbum($cd['id']);
            //   dd($album);
              if ($album) {
                  @$cdArray['album_title'] = $album['album_title'];
                  @$cdArray['tracklist'] = $album['tracklist'];
                  @$cdArray['notes'] = $album['notes'];
                  @$cdArray['uri'] = $album['uri'];
                  @$cdArray['resource_url'] = $album['album_resource_url'];
                  @$cdArray['lowest_price'] = $album['lowest_price'];
                  @$cdArray['series'] = $album['series'];
                  @$cdArray['artists'] = $album['artists'];
                  $various = false;
                  $trackNr = 0;
                  if ($cdArray['tracklist']) {
                    foreach ($cdArray['tracklist'] as $track) {
                        $trackNr++;
                        if (isset($track['artists'][0]['name'])) {
                            $various = true;
                        }
                    }
                  }
                  @$cdArray['track_number'] = $trackNr;
                  @$cdArray['various_artists'] = $various;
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
          $album = $this->findAlbum("7220875");
          return $album;
        //   if ($album) {
        //       echo "Found album";
        //   } else {
        //       echo "No album";
        //   }
      }

      public function test2() {
        $cd = new Album();
        $cd->title = "Denne CD'en";
        $cd->save();
        $barcode = Barcode::all()->random();
        // dd($rb);
        $cd->barcode()->attach($barcode);

        $track = new Track();
        $track->title = "The track!";
        $track->save();
        $cd->track()->attach($track);

        $cden = Album::find($cd->id)->with('barcode')->first();
        echo "La til: <br><br>";
        var_dump($cden);
        // $cden = Album::where('id',2)->with('barcode')->first();
        // $cden->delete();
    }

    public function testDel() {
        $cden = Album::where('id',1)
        ->with('barcode')
        ->with('track')
        ->first();
        $i = 0; $ti = 0;
        foreach ($cden->barcode as $barcode) {
            $tmpBarcode = Barcode::where('id', $barcode->id)->first();
            $tmpBarcode->delete();
            $i++;
        }
        foreach ($cden->track as $track) {
            $tmpTrack = Track::where('id', $track->id)->first();
            $tmpTrack->delete();
            $ti++;
        }
        $cden->delete();
        echo "Slettet: <br><br>";
        var_dump($cden);
        echo "Slettet også $i strekkoder: <br><br>";
        echo "Slettet også $ti tracks: <br><br>";
    }
}
