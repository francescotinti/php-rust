<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
class D{public static $log=[];function __construct(public $n='d'){} function __destruct(){self::$log[]=$this->n;} function m(...$r){return $r;} function h($a,$b,$c=0){return 1;}}
function h($a,$b,$c=0){return 1;} function hr(&$a,$b,$c){return 1;} function th(){throw new Exception('x');}
function o1($a=1,$b){return 1;}
function lg($f){D::$log=[];$e=null;try{$f();}catch(Throwable $e){D::$log[]='c:'.get_class($e);} $e=null; D::$log[]='end'; return D::$log;}
t(fn()=>lg(fn()=>h(b:new D)));
t(fn()=>lg(fn()=>h(c:new D('c'),b:new D('b'))));
t(fn()=>lg(fn()=>call_user_func_array('h',['b'=>new D])));
t(fn()=>lg(function(){$f='h';$f(...['b'=>new D]);}));
t(fn()=>lg(fn()=>(new D('recv'))->h(b:new D('arg'))));
t(fn()=>lg(fn()=>call_user_func_array([new D('recv'),'h'],['b'=>new D('arg')])));
t(fn()=>lg(fn()=>call_user_func_array('hr',['a'=>new D('a'),'b'=>new D('b')])));
t(fn()=>lg(fn()=>call_user_func_array('hr',['a'=>new D('a')])));
t(fn()=>lg(fn()=>o1(new D)));
t(fn()=>lg(fn()=>o1(a:new D)));
t(fn()=>lg(fn()=>o1(b:new D)));
t(fn()=>lg(fn()=>(new D('recv'))->m(...['x'=>new D('x'),new D('p')])));
t(fn()=>lg(fn()=>(new D('recv'))->m(th())));
t(fn()=>lg(fn()=>(new D('recv'))->m(new D('a1'),...th())));
t(fn()=>lg(fn()=>D::nope(...['x'=>new D('x'),new D('p')])));
t(fn()=>lg(fn()=>new D(...['x'=>new D('x'),new D('p')])));
t(fn()=>lg(function(){try{h(b:new D);}finally{D::$log[]='fin';}}));
t(fn()=>lg(function(){try{call_user_func_array('hr',['a'=>new D('a')]);}finally{D::$log[]='fin';}}));
t(function(){$e=null;try{h(b:new D('keep'));}catch(Throwable $e){} $a=$e->getTrace()[0]['args']??[];return [count($a),isset($a[0])?gettype($a[0]):'-',isset($a[1])?get_class($a[1]):'-'];});
t(function(){$e=null;try{call_user_func_array('h',['b'=>new D('keep')]);}catch(Throwable $e){} $a=$e->getTrace()[0]['args']??[];return [$e->getTrace()[0]['function'],count($a)];});
t(function(){$e=null;try{o1(b:5);}catch(Throwable $e){} $a=$e->getTrace()[0]['args']??[];return [$e->getTrace()[0]['function'],$a];});
t(function(){$e=null;try{o1(5);}catch(Throwable $e){} $a=$e->getTrace()[0]['args']??[];return [$e->getTrace()[0]['function'],$a];});
t(function(){$e=null;try{h(c:7,b:5);}catch(Throwable $e){} $a=$e->getTrace()[0]['args']??[];return [$e->getTrace()[0]['function'],$a,$e->getLine()];});
t(function(){$e=null;try{h(c:7);}catch(Throwable $e){} $a=$e->getTrace()[0]['args']??[];return [$e->getTrace()[0]['function'],$a,$e->getLine()];});
