<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
function o1($a=1,$b){return [$a,$b];}
function o2(?int $a=null,$b){return [$a,$b];}
function o4($a=[],$b=2,$c){return func_get_args();}
function o5(&$a=null,$b){$a='set';return $b;}
function o6($a=1,$b,...$r){return [$a,$b,$r];}
function o7($a,$b=2,$c,$d=4){return [$a,$b,$c,$d];}
function o8($a=UNDEF_K,$b){return [$a,$b];}
function g1($a=1,$b){yield $a;yield $b;}
class P{function __construct(public int $a=1,public ?P $p=null,public string $s){}
  function m($a=1,$b){return [$a,$b];} static function s($a=1,$b){return [$a,$b];}
  function __call($n,$a){return ['__call',$n,$a];} static function __callStatic($n,$a){return ['__cs',$n,$a];}
  private function pm($a=1,$b){return [$a,$b];} function ipm(...$x){return $this->pm(...$x);}}
t(fn()=>o1(1,2));
t(fn()=>o1(b:2,a:1));
t(fn()=>o2(null,1));
t(fn()=>o2(b:1));
t(fn()=>o2(7));
t(fn()=>o4(1,2));
t(fn()=>o4(1,2,3));
t(fn()=>o4(c:3));
t(function(){$x=0;$r=o5($x,1);return [$x,$r];});
t(function(){$x=0;$r=o5($x);return [$x,$r];});
t(fn()=>o5(b:1));
t(fn()=>o6(1));
t(fn()=>o6(1,2,3,4));
t(fn()=>o6(b:2));
t(fn()=>o6());
t(fn()=>o7(1));
t(fn()=>o7(1,2));
t(fn()=>o7(1,2,3));
t(fn()=>o7(1,c:3));
t(fn()=>o7(a:1,c:3));
t(fn()=>o7(c:3,a:1,b:9));
t(fn()=>o8(b:1));
t(fn()=>o8(1));
t(fn()=>o8(1,2));
t(fn()=>array_map('o1',[1]));
t(fn()=>array_map('o1',[1],[2]));
t(function(){$a=[3,1,2];usort($a,fn($x=1,$y)=>$x<=>$y);return $a;});
t(function(){$a=[3,1,2];return array_filter($a,fn($x=1,$y)=>$x);});
t(fn()=>call_user_func('o1',1));
t(fn()=>call_user_func_array('o1',[1]));
t(fn()=>(new P)->pm(1));
t(fn()=>(new P(1,null,'q'))->pm(1));
t(fn()=>(new P(1,null,'q'))->ipm(1));
t(fn()=>(new P(1,null,'q'))->ipm(1,2));
t(fn()=>P::pm(1));
t(fn()=>new P(s:'x'));
t(fn()=>new P(1));
t(fn()=>(function($a=1,$b){return [$a,$b];})(1));
t(fn()=>(fn($a=1,$b)=>[$a,$b])(1));
t(fn()=>(fn($a=1,$b)=>[$a,$b])(1,2));
t(fn()=>o1(...)(1));
t(fn()=>iterator_to_array(g1(1,2)));
t(fn()=>g1(1));
t(fn()=>g1(b:2));
t(fn()=>P::s(1));
