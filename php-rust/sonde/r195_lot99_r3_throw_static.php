<?php
set_error_handler(function($_,$m){throw new Exception($m);});
class T{static function test(){try{call_user_func("static::ok");}catch(Throwable $e){do{echo get_class($e),": ",$e->getMessage(),"\n";}while($e=$e->getPrevious());}} static function ok(){echo "ran\n";}}
T::test();
