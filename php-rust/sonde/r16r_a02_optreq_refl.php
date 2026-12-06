<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
function o1($a=1,$b){return [$a,$b];}
function o3(int $a=null,$b,$c=5,...$r){}
class Q{function __construct(public int $a=1,public string $s,protected $z=3){} function m(array $a=[],&$b=null,$c){} }
function rp($rf){$o=[];foreach($rf->getParameters() as $p){$d='-';try{$d=json_encode($p->getDefaultValue());}catch(Throwable $e){$d=get_class($e);}
 $o[]=$p->getName().':'.(int)$p->isOptional().(int)$p->isDefaultValueAvailable().(int)$p->allowsNull().(int)$p->isPassedByReference().':'.$d;}
 return [$rf->getNumberOfParameters(),$rf->getNumberOfRequiredParameters(),$o];}
t(fn()=>rp(new ReflectionFunction('o1')));
t(fn()=>rp(new ReflectionFunction('o3')));
t(fn()=>rp(new ReflectionMethod('Q','__construct')));
t(fn()=>rp(new ReflectionMethod('Q','m')));
t(fn()=>rp(new ReflectionFunction(function($a=1,$b){})));
t(fn()=>rp(new ReflectionFunction(fn($a,$b=2,$c,$d=4)=>1)));
t(fn()=>(string)(new ReflectionFunction('o1'))->getParameters()[0]);
t(fn()=>(string)(new ReflectionFunction('o1'))->getParameters()[1]);
t(fn()=>(string)(new ReflectionFunction('o3'))->getParameters()[0]);
t(fn()=>(string)(new ReflectionFunction('o3'))->getParameters()[2]);
t(fn()=>(new ReflectionFunction('o1'))->invoke(1));
t(fn()=>(new ReflectionFunction('o1'))->invoke(1,2));
t(fn()=>(new ReflectionFunction('o1'))->invokeArgs([1]));
t(fn()=>(new ReflectionClass('Q'))->newInstance(1));
t(fn()=>get_object_vars((new ReflectionClass('Q'))->newInstance(1,'s')));
t(fn()=>(new ReflectionClass('Q'))->newInstanceArgs([1]));
t(function(){ob_start();var_dump(function($a=1,$b){});return preg_replace('/\s+/',' ',preg_replace('/#\d+/','#N',ob_get_clean()));});
t(function(){ob_start();var_dump(fn($a,$b=2,$c,$d=4,...$e)=>1);return preg_replace('/\s+/',' ',preg_replace('/#\d+/','#N',ob_get_clean()));});
t(function(){ob_start();var_dump(o1(...));return preg_replace('/\s+/',' ',preg_replace('/#\d+/','#N',ob_get_clean()));});
t(function(){ob_start();var_dump((new Q(1,'s'))->m(...));return preg_replace('/\s+/',' ',preg_replace('/#\d+/','#N',ob_get_clean()));});
t(fn()=>(new ReflectionFunction('o1'))->getParameters()[0]->getPosition());
t(fn()=>(new ReflectionFunction('o1'))->getParameters()[0]->isDefaultValueConstant());
t(fn()=>(new ReflectionMethod('Q','__construct'))->getParameters()[0]->isPromoted());
t(fn()=>is_callable('o1'));
t(fn()=>(new ReflectionFunction('array_map'))->getNumberOfRequiredParameters());
t(fn()=>(new ReflectionFunction('str_replace'))->getNumberOfRequiredParameters());
t(fn()=>(new ReflectionMethod('ArrayObject','__construct'))->getNumberOfRequiredParameters());
t(fn()=>(new ReflectionMethod('Q','m'))->invoke(new Q(1,'s'),[1]));
t(fn()=>Closure::fromCallable('o1')(1));
