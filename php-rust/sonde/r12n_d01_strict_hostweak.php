<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

function fi(int $a,int $b=0){return $a+$b;}
function ff(float $a){return d($a);}
function fs(string $s){return $s;}
function fu(float|string $a){return d($a);}
function named($a,$b=1){return $a.$b;}
class S{ function m(int $x){return $x;} static function st(float|string $x){return d($x);} function __invoke(int $x){return $x;} }
t(fn()=>array_map('fi',["1","2"]));
t(fn()=>array_map(function(int $x){call_user_func_array('named',['b'=>2,'a'=>1]);return $x;},["1","2","3"]));
t(fn()=>array_map(function(int $x){call_user_func_array('strtoupper',['string'=>'a']);return $x;},["1","2","3"]));
t(fn()=>array_map(function(int $x){$f='named';$f(...['b'=>2,'a'=>1]);return $x;},["1","2","3"]));
t(function(){$a=["3","1","2"];usort($a,function(int $x,int $y){call_user_func_array('named',['a'=>1]);return $x<=>$y;});return $a;});
t(fn()=>call_user_func_array('fi',['a'=>"1"]));
t(fn()=>call_user_func_array('fi',["1"]));
t(fn()=>call_user_func_array('fi',['b'=>"1",'a'=>1]));
t(fn()=>call_user_func_array('ff',['a'=>1]));
t(fn()=>call_user_func_array('fu',['a'=>1]));
t(fn()=>call_user_func_array('fs',['s'=>1]));
t(fn()=>call_user_func_array([new S,'m'],['x'=>"1"]));
t(fn()=>call_user_func_array('S::st',['x'=>1]));
t(fn()=>call_user_func_array(new S,['x'=>"1"]));
t(fn()=>call_user_func_array(new S,['x'=>1.0]));
t(fn()=>call_user_func_array('array_map',['callback'=>'fi','array'=>["1"]]));
t(fn()=>call_user_func_array('array_map',['array'=>["1"],'callback'=>'fi']));
t(fn()=>call_user_func_array('array_map',['fi',["1"]]));
t(fn()=>call_user_func_array('call_user_func_array',['callback'=>'fi','args'=>['a'=>"1"]]));
t(fn()=>call_user_func_array('call_user_func_array',['fi',['a'=>"1"]]));
t(fn()=>call_user_func_array('call_user_func',['fi',"1"]));
t(fn()=>call_user_func('call_user_func_array','fi',['a'=>"1"]));
t(fn()=>array_map('call_user_func_array',['fi'],[['a'=>"1"]]));
t(fn()=>array_map('call_user_func_array',['fi'],[["1"]]));
t(fn()=>call_user_func_array('strlen',['string'=>1]));
t(fn()=>call_user_func_array('strlen',[1]));
t(fn()=>call_user_func_array('str_repeat',['times'=>"2",'string'=>'a']));
t(fn()=>call_user_func_array('str_repeat',['string'=>'a','times'=>"2"]));
t(fn()=>call_user_func_array('round',['num'=>"1.5"]));
t(fn()=>call_user_func_array('intdiv',['num2'=>"2",'num1'=>7]));
t(function(){$f='fi';return $f(...['a'=>"1"]);});
t(function(){$f='strlen';return $f(...['string'=>1]);});
t(function(){$f=fi(...);return $f(...['a'=>"1"]);});
t(function(){$f=strlen(...);return $f(...['string'=>1]);});
t(function(){$r=call_user_func_array('named',['a'=>1]);return fi("1");});
t(function(){try{call_user_func_array('fi',['a'=>"x"]);}catch(TypeError $e){} return array_map('fi',["4"]);});
t(function(){try{call_user_func_array('fi',['zz'=>1]);}catch(Error $e){} return fi("1");});
t(function(){try{call_user_func_array('fi',['zz'=>1]);}catch(Error $e){} return array_map('fi',["4"]);});
t(function(){try{call_user_func_array('nope_fn',['zz'=>1]);}catch(Error $e){} return strlen(5);});
t(function(){call_user_func_array('strtoupper',['string'=>'a']);return strlen(5);});
t(function(){call_user_func_array('strtoupper',['string'=>'a']);return fi("5");});
t(function(){array_map(fn($x)=>call_user_func_array('strtoupper',['string'=>$x]),['a']);return fi("5");});
t(function(){$a=[1];array_walk($a,function(&$v,$k){$v=call_user_func_array('fi',['a'=>"7"]);});return $a;});
t(function(){$a=[1];array_walk($a,function(&$v,$k){try{$v=call_user_func_array('fi',['a'=>"7"]);}catch(TypeError $e){$v='TE';}});return $a;});
t(fn()=>array_map(fn(int $x)=>array_map(fn(int $y)=>$y,["1"]),["2"]));
t(fn()=>iterator_to_array(new CallbackFilterIterator(new ArrayIterator(["1","2"]),function(int $v){call_user_func_array('named',['a'=>1]);return $v>1;})));
t(fn()=>preg_replace_callback('/\d/',function(array $m):string{return call_user_func_array('named',['b'=>$m[0],'a'=>'x']);},'a1b2'));
t(function(){$r=[];set_error_handler(function(int $n,string $s) use(&$r){$r[]=call_user_func_array('named',['a'=>$n]);return true;});echo $undef;restore_error_handler();return $r;});
t(function(){$o=new ArrayObject(["2","1"]);$o->uasort(function(int $a,int $b){call_user_func_array('named',['a'=>1]);return $a<=>$b;});return $o->getArrayCopy();});
