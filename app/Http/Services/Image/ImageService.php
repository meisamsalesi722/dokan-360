<?php 

namespace App\Http\Services\Image;

use Config;
use Intervention\Image\Laravel\Facades\Image;



Class ImageService extends ImageToolsService{

  public function save($image){
    //set img 
    $this->setImage($image);
    //excute provider
    $this->provider();

    //save image 
    $result = Image::read($image->getRealPath())->save(public_path($this->getImageAddress()), null, $this->getImageFormat());
    return $result ? $this->getImageAddress() : false ;
  }
  public function fitAndSave($image , $width , $height){
    //set img 
    $this->setImage($image);
    //excute provider
    $this->provider();

    //save image 
    $result = Image::read($image->getRealPath())->scale($width , $height)->save(public_path($this->getImageAddress()), null, $this->getImageFormat());
    return $result ? $this->getImageAddress() : false ;
  }


  public function createIndexAndSave($image , $size = null){
    //get data from config
    $imageSizes = Config::get('image.index-image-sizes');
    //set image 
    $this->setImage($image);
    //set directory
    $this->getImageDirectory() ?? $this->setImageDirectory(date('Y') . DIRECTORY_SEPARATOR . date('m') . DIRECTORY_SEPARATOR . date('d'));
    $this->setImageDirectory($this->getImageDirectory().DIRECTORY_SEPARATOR . time());
    //set name
    $this->getImageName() ?? $this->setImageName(time());
    $imageName = $this->getImageName();


    $indexArray = [];


    foreach($imageSizes as $sizeAlias => $imageSize){
      //create and set this size name
      $currentImageName = $imageName . '_' . $sizeAlias ;
      $this->setImageName($currentImageName);
      //execute provider
      $this->provider();
      //save image 
      $result = Image::read($image->getRealPath())->scale($imageSize['width'] , $imageSize['height'])->save(public_path($this->getImageAddress()), null, $this->getImageFormat());

      if($result){
        $indexArray[$sizeAlias] = $this->getImageAddress();
      }else{
        return false;
      }
    }

    $images['indexArray'] = $indexArray;
    $images['directory'] = $this->getFinalImageDirectory();
    if($size == null){
    $images['currentImage'] = Config::get('image.default-current-index-image');
    }else{
      $images['currentImage'] = $size;
    }

    return $images;
  }

  public function deleteImage($imagePath){
    if(!file_exists($imagePath)){
      $imagePath = public_path($imagePath);
    }

    if(is_file($imagePath)){
      unlink($imagePath);
    };
  }

  public function deleteIndex($images){
    $directory = public_path($images['directory']);
    $this->deleteDirectoryAndFiles($directory);

  }

  public function deleteDirectoryAndFiles($directory){
    if(!is_dir($directory)){
      return false;
    }

    $files = glob($directory . DIRECTORY_SEPARATOR . '*' , GLOB_MARK);
    foreach($files as $file){
      if(is_dir($file)){
        $this->deleteDirectoryAndFiles($file);
      }else{
        unlink($file);
      }
    }

    $result = rmdir($directory);

    return $result; 

  }

}