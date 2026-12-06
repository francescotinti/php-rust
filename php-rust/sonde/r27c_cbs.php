<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

function k2($a,$b){return "$a-$b";} function k3($a,$b,$c){return 1;} function k1o($a=1,$b){return [$a,$b];}
function kv($a,...$r){return [$a,$r];} function kr(&$a,$k){$a.= "!";} function kt(int $a,string $b=''){return [$a,$b];}
class KB{function cmp($a,$b,$c){return 0;} static function sc(int $a,$b){return $a;} function __invoke($a,$b){return $a;} function __call($n,$a){return count($a);}}
t(function(){return tr(fn()=>array_map('k2',[1,2]));});
t(function(){return tr(fn()=>array_map('k2',[1],[2],[3]));});
t(function(){return tr(fn()=>array_map('k3',[1],[2]));});
t(function(){return tr(fn()=>array_map('k1o',[1]));});
t(function(){return tr(fn()=>array_map('kv',['a'=>1,'b'=>2]));});
t(function(){return tr(fn()=>array_map('kt',['7','x']));});
t(function(){return tr(fn()=>array_filter([1,2],'k2'));});
t(function(){return tr(fn()=>array_filter([1,2],'k2',ARRAY_FILTER_USE_BOTH));});
t(function(){return tr(fn()=>array_filter(['a'=>1],'k3',ARRAY_FILTER_USE_BOTH));});
t(function(){return tr(function(){$a=[2,1];usort($a,'k3');return $a;});});
t(function(){return tr(function(){$a=[2,1];usort($a,[new KB,'cmp']);return $a;});});
t(function(){return tr(function(){$a=[2,1];usort($a,new KB);return $a;});});
t(function(){return tr(function(){$a=[2,1];usort($a,[new KB,'zz']);return $a;});});
t(function(){return tr(function(){$a=['x','y'];array_walk($a,'kr');return $a;});});
t(function(){return tr(function(){$a=['x','y'];array_walk($a,'k3');return $a;});});
t(function(){return tr(function(){$a=['x','y'];array_walk($a,'k3',9);return $a;});});
t(function(){return tr(function(){$a=['x'];array_walk($a,'kt');return $a;});});
t(function(){return tr(fn()=>array_reduce([1,2],'k3',0));});
t(function(){return tr(fn()=>array_reduce([1,2],'k2','i'));});
t(function(){return tr(fn()=>array_reduce(['a'],'KB::sc',0));});
t(function(){return tr(fn()=>preg_replace_callback('/a/','k2','banana'));});
t(function(){return tr(fn()=>preg_replace_callback('/a/','kt','banana'));});
t(function(){return tr(fn()=>call_user_func('k2',1));});
t(function(){return tr(fn()=>call_user_func('KB::sc','x',1));});
t(function(){return tr(fn()=>call_user_func_array('k3',[1,2]));});
t(function(){return tr(fn()=>iterator_apply(new ArrayIterator([1,2]),'k2',[1]));});
t(function(){return tr(fn()=>array_walk_recursive($GLOBALS['q'],'k3'));});
t(function(){return tr(function(){$a=[1,[2,3]];array_walk_recursive($a,'k3');return $a;});});
t(function(){return tr(fn()=>array_udiff([1,2],[2],'k3'));});
t(function(){return tr(fn()=>array_uintersect([1,2],[2],'k2'));});
t(function(){return tr(fn()=>array_find([1,2],'k3'));});
t(function(){return tr(fn()=>array_any([1,2],'k2'));});
t(function(){return tr(function(){$a=['b'=>1,'a'=>2];uksort($a,'k3');return $a;});});
t(function(){return tr(function(){$a=['b'=>1,'a'=>2];uasort($a,'KB::sc');return $a;});});
t(function(){return tr(fn()=>array_map(null,[1],[2]));});
t(function(){return tr(fn()=>array_map([new KB,'any'],[1],[2]));});
t(function(){return tr(fn()=>array_map('KB::sc',['1'],[2]));});
t(function(){return tr(fn()=>is_callable('k1o'));});
t(function(){return tr(fn()=>call_user_func_array('array_map',['callback'=>'k2','array'=>[1]]));});
t(function(){return tr(fn()=>call_user_func_array('array_map',['k2',[1],'arrays'=>[2]]));});
t(function(){return tr(fn()=>call_user_func_array('usort',[[2,1],'callback'=>'k2']));});
t(function(){return tr(fn()=>array_map(k2(...),[1]));});
t(function(){return tr(fn()=>array_map(Closure::fromCallable('k3'),[1],[2]));});
t(function(){return tr(function(){$g=(function(){$x=yield 1;return k2($x);})();$g->current();return $g->send(5);});});
t(function(){return tr(function(){ob_start('k3');echo "zz";ob_end_clean();return 'ob';});});
