<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function g2($a,$b){yield $a;}
function g3(int $a,int $b){yield $a;}
function g4($a,$b=2,...$r){yield $a;}
function r3(int $a,int $b){return "r3";}
class Q{function __construct(public int $a=0,public int $b=0){} function m($a,$b){return "m";} static function s(int $a,int $b){return "s";} function __invoke($a,$b){return "i";} function gen($a,$b){yield 1;} static function sg($a,$b){yield 1;} function inner(){$g=$this->gen(a:1);return 'lazy';} function inner2(){$g=self::sg(a:1);return 'lazy';}}
class P{function __construct(public $a=1,public $b=2,public $c=3){} }
t(function(){$g=g2(a:1);return 'lazy';});
t(function(){$g=g2(b:1);return 'lazy';});
t(function(){$g=g3(a:1);return 'lazy';});
t(function(){$g=g3(a:'x');return 'lazy';});
t(function(){$g=g2(...['a'=>1]);return 'lazy';});
t(function(){$g=g2(1,...['z'=>1]);return 'lazy';});
t(function(){$g=g4(b:1);return 'lazy';});
t(function(){$g=g4(a:1,z:2);return iterator_to_array($g);});
t(function(){$g=(new Q)->gen(a:1);return 'lazy';});
t(function(){$g=Q::sg(a:1);return 'lazy';});
t(fn()=>(new Q)->inner());
t(fn()=>(new Q)->inner2());
t(function(){$r=[];try{foreach(g2(a:1) as $v){$r[]=$v;}}catch(Error $e){$r[]=get_class($e);}return $r;});
t(function(){try{$g=g2(a:1);}catch(Error $e){return 'at call';}try{$g->current();}catch(Error $e){return 'at resume';}return 'never';});
t(function(){$n=0;for($i=0;$i<3;$i++){try{$g=g2(a:$i);$n+=10;}catch(Error $e){$n++;}}return $n;});
t(fn()=>r3(a:1));
t(fn()=>r3(b:1));
t(fn()=>r3(a:"x"));
t(fn()=>(new Q)->m(a:1));
t(fn()=>(new Q)->m(b:1));
t(fn()=>Q::s(a:1));
t(fn()=>Q::s(b:1));
t(fn()=>(new Q)(...['a'=>1]));
t(fn()=>[new P(c:5),new P(b:5),new P(a:5)]==[new P(1,2,5),new P(1,5),new P(5)]);
t(fn()=>json_encode([new P(c:5),new P(b:5),new P(...['c'=>7,'a'=>0])]));
t(fn()=>json_encode(new Q(b:5)));
t(fn()=>json_encode(new Q(a:'5')));
t(fn()=>call_user_func_array(fn($a,$b)=>1,['a'=>1]));
t(fn()=>call_user_func_array(static fn(int $a,int $b)=>1,['a'=>1]));
t(fn()=>call_user_func_array([new Q,'m'],['a'=>1]));
