<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
function L($s,$v=null){global $LOG;$LOG[]=$s;return $v;}
function lg(){global $LOG;$l=$LOG;$LOG=[];return $l;}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} static function r($a=1,&$b=2){$b.='!';return [$a,$b];} static function rv($a=1,&...$r){foreach($r as &$x)$x.='!';return [$a,$r];} static function sv($a=1,...$r){return [$a,$r,func_get_args()];}
 static function t(int $a=1,int $b=2){return [$a,$b];}}
class R{public $p; function __construct($a=1,&$b=2){$b.='!';$this->p=[$a,$b];}}
$o=new C;$cc='C';

t(fn()=>$o->m(...[5],b: 6));
t(fn()=>[C::s(...[L('s1',5)],b: L('n1',6)),lg()]);
t(fn()=>[C::s(...L('s1',[5]),b: L('n1',6)),lg()]);
t(fn()=>[C::s(L('p0',1),...L('s1',[]),b: L('n1',6)),lg()]);
t(fn()=>[C::s(...L('s1',['b'=>1]),b: L('n1',6)),lg()]);
t(function(){try{return C::s(...L('s1',['b'=>1]),b: L('n1',6));}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{return C::s(...L('s1',['zz'=>1]),b: L('n1',6));}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{return C::s(...L('s1',['a'=>1,5]),b: L('n1',6));}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{return (new C(...L('s1',['a'=>1,5]),b: L('n1',6)))->p;}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){$v='x';$r=C::r(...[5],b: $v);return [$r,$v];});
t(function(){$v='x';$r=C::r(...[],b: $v);return [$r,$v];});
t(function(){$r=C::r(...[5],b: $undef);return [$r,$undef];});
t(function(){$a=[];$r=C::r(...[5],b: $a['k']);return [$r,$a];});
t(function(){$o=new stdClass;$r=C::r(...[5],b: $o->q);return [$r,$o];});
t(function(){$v='x';$r=C::r(...['a'=>5],b: $v);return [$r,$v];});
t(function(){$v='x';$w='y';$r=C::rv(...[5],k: $v,j: $w);return [$r,$v,$w];});
t(function(){$v='x';$r=new R(...[5],b: $v);return [$r->p,$v];});
t(function(){$v='x';$c='R';$r=new $c(...[5],b: $v);return [$r->p,$v];});
t(function(){$v='x';$c='C';$r=$c::r(...[5],b: $v);return [$r,$v];});
t(function(){$v='x';$r=C::r(...[5],b: $v);$v.='z';return [$r,$v];});
t(function(){$r=C::r(...[5],b: 'lit');return $r;});
t(function(){$r=C::r(...[5],b: f());return $r;});
t(fn()=>C::s(...[5],b: $undef2));
t(fn()=>C::t(...['5'],b: '6'));
t(fn()=>C::t(...[5],b: 'x'));
t(fn()=>C::t(...['a'=>'q'],b: 'x'));
t(fn()=>C::sv(...[5],k: 1,j: 2));
t(fn()=>C::sv(...[5],k: 1,k: 2));
t(fn()=>C::sv(...['k'=>5],j: 1,k: 2));
t(fn()=>C::sv(...[5,6],...[7],j: 1));
t(fn()=>C::s(...[5],b: [1,2]));
t(fn()=>C::s(...[5],b: null));
t(fn()=>C::s(...new ArrayIterator(['b'=>1]),b: 6));
t(fn()=>C::s(...new ArrayIterator([5]),b: 6));
t(fn()=>C::s(...(function(){yield 5;})(),b: 6));
t(fn()=>C::s(...(function(){yield 'b'=>5;})(),a: 6));
t(fn()=>C::s(...(function(){yield 'b'=>5;})(),b: 6));
t(function(){$g=(function(){L('g1');yield 5;L('g2');})();$r=C::s(...$g,b: L('n',6));return [$r,lg()];});
t(function(){$v=1;return C::s(...[$v++],b: $v++);});
t(function(){$v=1;return C::s(...[],a: $v, b: $v=9);});
t(function(){$i=0;return C::sv(...[$i++],k: $i++,j: $i++);});
