<?php 

namespace App\Http\Services\File;





Class FileService extends FileToolsService{

  public function moveToPublic($file){
    //set img 
    $this->setFile($file);
    //excute provider
    $this->provider();

    //save File 
    // dd($this->getFinalFileName());
    $result =$file->move(public_path($this->getFinalFileDirectory()), $this->getFinalFileName());
    return $result ? $this->getFileAddress() : false ;
  }
  public function moveToStorage($file){
    //set img 
    $this->setFile($file);
    //excute provider
    $this->provider();

    //save File 
    $result =$file->move(storage_path($this->getFinalFileDirectory()), $this->getFinalFileName());
    return $result ? $this->getFileAddress() : false ;
  }



  public function deleteFile($filePath , $storage){

    
    if($storage = 1){
      if(file_exists(storage_path($filePath))){
        
        unlink(storage_path($filePath));
        return true;
      }
    }
    if(file_exists(public_path($filePath))){
      if($storage = 0){
        unlink(public_path($filePath));
        return true;
      }
    }else{
      return false;
    };
  }




}