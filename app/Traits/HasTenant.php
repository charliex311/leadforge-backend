<?php
namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

trait HasTenant {
    public static function setAdminTenant(Model &$model){
        if(Auth::user()){
            $model->admin_id = Auth::user()->admin_id;
        }
    }

    public static function setUserTenant(Model &$model){
        if(Auth::user()){
            $model->user_id = Auth::user()->id;
        }
    }
}
