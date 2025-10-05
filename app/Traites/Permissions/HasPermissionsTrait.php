<?php

namespace App\Traites\Permissions;

use App\Models\User;

trait HasPermissionsTrait{

  protected function hasPermission($permission){
    // $user = auth()->user();
    return (bool) $this->permissions->where('name' , $permission->name)->count();
  }


  public function hasRole(...$roles){

    // $user = auth()->user();

      foreach($roles as $role){
        if($this->roles->contains('name' , $role)){
          return true;
        }
      }
      return false;

  }

  public function hasPermissionTo($permission){
    return $this->hasPermission($permission) || $this->hasPermissionThroughRole($permission);
  }


  public function hasPermissionThroughRole($permission){
    foreach ($permission->roles as $role) {
      if($this->roles->contains($role)){
        return true;
      }
    }
    return false;
  }


}

