<?php
set_error_handler(function($_,$m){throw new Exception($m);});
class P{static function ok(){echo "ran\n";}}
class T extends P{function t(){foreach([fn()=>call_user_func("self::ok"),fn()=>call_user_func_array("parent::ok",[]),fn()=>array_map("static::ok",[1]),fn()=>is_callable("self::ok"),fn()=>$this->h("parent::ok"),fn()=>usort($a,"self::ok"),fn()=>Closure::fromCallable("self::ok")] as $i=>$f){try{var_dump($f());}catch(Throwable $e){echo $i,": ";for($x=$e;$x;$x=$x->getPrevious())echo get_class($x),"[",$x->getMessage(),"] ";echo "\n";}}} function h(callable $c){return 1;}}
(new T)->t();
