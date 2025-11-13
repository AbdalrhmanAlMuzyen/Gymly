<?php

namespace App;

trait ReturnTrait
{
    public function successReturn($success=true,$message,$data=null,$code=200)
    {
        return[
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "code"=>$code
        ];
    }

    public function errorReturn($success=false,$message,$data=null,$code=500)
    {
        return[
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "code"=>$code
        ];
    }
}
