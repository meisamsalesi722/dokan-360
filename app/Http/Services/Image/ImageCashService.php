<?php 

// namespace App\Http\Services\Image;

// use Config;
// use Intervention\Image\Laravel\Facades\Image;
// use Illuminate\Support\Facades\Cache;


// class ImageCashService {



//   public function cache($imagePath , $size = ''){
//     $imageSize = Config::get('image.cache-image-sizes');

//     if(!isset($imageSize[$size])){

//       $size = Config::get('image.default-current-cache-image');

//     }

//     $width = $imageSize[$size]['width'];
//     $height = $imageSize[$size]['height'];



//     if(file_exists($imagePath)){


//       $secondes = Config::get('image.default-cache-life-time');

//       $img = Cache::put( $imagePath .'.'. $width .'.'. $height , $imagePath , now()->addSecond($secondes));


//       // $img = Image::(function($image) use($width , $height,$imagePath){

//       //   return $image->read($imagePath)->scale($width , $height);

//       // }, Config::get('.image.default-cache-life-time'), true);

//       return $img;

//     }
//     else{
//       $img = Image::create($width , $height)->fill('#cdcdcd')->text('image not found - 404' , $width / 2 , $height / 2 , function($font){
//         $font->color('#333333');
//         $font->align('center');
//         $font->valign('center');
//       });

//       return true;
      
      
//     }



//   }

// }