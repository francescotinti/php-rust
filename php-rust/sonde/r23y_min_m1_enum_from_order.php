<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
enum Z:int{case Zero=0;case One=1; static function viaSelf(...$x){return self::from(...$x);}}
enum S:string{case Emp='';case A='a';}
$z='Z';$from='from';
t(fn()=>Z::from(...['k'=>1,5]));
t(fn()=>S::from(...['k'=>1,'q']));
t(fn()=>Z::from(...['k'=>1,'x']));
t(fn()=>Z::tryFrom(...['k'=>1,[]]));
t(fn()=>S::tryFrom(...['k'=>1,new stdClass]));
t(fn()=>Z::from(...['value'=>1,7]));
t(fn()=>Z::tryFrom(...['value'=>1,[]]));
t(fn()=>Z::from(...['k'=>1],...[5]));
t(fn()=>$z::from(...['k'=>1,5]));
t(fn()=>Z::$from(...['k'=>1,5]));
t(fn()=>Z::viaSelf(...['k'=>1,5]));
