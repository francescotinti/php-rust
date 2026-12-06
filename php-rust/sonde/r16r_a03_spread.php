<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
function f($a=0,$b=0,$c=0,...$r){return [$a,$b,$c,$r];}
class D{public static $log=[];function __destruct(){self::$log[]='d';} function m(...$r){return $r;}}
class S{function m($a=0,$b=0,$c=0,...$r){return [$a,$b,$c,$r];} static function s($a=0,$b=0,$c=0,...$r){return [$a,$b,$c,$r];}
 function __construct(public $a=0,public $b=0,public $c=0){} function w(&$out,$el,$depth=0,...$args){$out.=$el.$depth.json_encode($args);return $out;}
 function walk($args){$o='';$this->w($o,'e',1,...$args);return $o;}
 function tf($a){try{return $this->m(...$a);}finally{D::$log[]='fin';}}
 function lp($arrs){$o=[];foreach($arrs as $i=>$a){try{$o[]=$i.json_encode($this->m(...$a)).count($a);}catch(Error $e){$o[]=$i.'E';}}return $o;}
 function st(...$a){return static::s(...$a);} function se(...$a){return self::s(...$a);}}
class S2 extends S{function __construct(...$a){parent::__construct(...$a);} static function s($a=0,$b=0,$c=0,...$r){return 'S2'.json_encode(parent::s(...func_get_args()));}}
function gk($p){foreach($p as [$k,$v])yield $k=>$v;}
$o=new S;
t(fn()=>$o->m(...[1,2], c:3));
t(fn()=>$o->m(...['a'=>1], b:2));
t(fn()=>$o->m(...['b'=>1], b:2));
t(fn()=>$o->m(...['x'=>1,2], c:3));
t(fn()=>S::s(...[1], ...['c'=>3], b:2));
t(fn()=>S::s(...[1], ...['c'=>3], ...[7]));
t(fn()=>$o->lp([[1,2],['x'=>1,2],['a'=>5],['q'=>1,'r'=>2,3],[9]]));
t(fn()=>$o->tf(['x'=>1,2]));
t(fn()=>[$o->tf(['x'=>1,'a'=>2]),D::$log]);
t(fn()=>'p'.$o->m(...['c'=>1])[2].'q'.implode(',',[...['x'=>1,2]]));
t(function(){D::$log=[];try{(new D)->m(...['x'=>1,2]);}catch(Error $e){D::$log[]='c';}return D::$log;});
t(function()use($o){$a=['x'=>1,2];$r=&$a;return $o->m(...$r);});
t(function()use($o){$v=1;$a=[&$v,'b'=>2];$z=$o->m(...$a);$v=9;return [$z,$a];});
t(fn()=>$o->walk([1,2]));
t(fn()=>$o->walk(['x'=>1]));
t(fn()=>$o->walk(['x'=>1,2]));
t(fn()=>$o->walk(['depth'=>5]));
t(fn()=>$o->walk(['el'=>5]));
t(fn()=>get_object_vars(new S(...['a'=>1,5])));
t(fn()=>get_object_vars(new S(...[1],...['c'=>2])));
t(fn()=>get_object_vars(new S2(...['c'=>1,'a'=>2])));
t(fn()=>get_object_vars(new S2(...['c'=>1,2])));
t(fn()=>(new S2)->st(...['c'=>1,'a'=>2]));
t(fn()=>(new S2)->se(...['c'=>1,'a'=>2]));
t(fn()=>(new S2)->st(1,2,3,4));
t(fn()=>max(...[1,2]));
t(fn()=>str_replace(...['search'=>'a','replace'=>'b','subject'=>'aa']));
t(function(){$arr=[0];array_push($arr,...[1,2]);return $arr;});
t(fn()=>in_array(...['needle'=>1,[1]]));
t(fn()=>sprintf(...['%s-%s','a','b']));
t(fn()=>$o->m(...[1,'x'=>2]));
t(function(){$f='f';return $f(...['a'=>1,2]);});
t(function()use($o){$f=[$o,'m'];return $f(...['c'=>1,2]);});
t(fn()=>$o?->m(...['x'=>1,2]));
t(function(){$n=null;return $n?->m(...['x'=>1,2]);});
t(fn()=>$o->m(...['a'=>1,'1'=>2]));
t(fn()=>$o->m(...new ArrayIterator(['a'=>1,0=>2])));
t(fn()=>$o->m(...gk([['b',1],['a',2]])));
t(fn()=>$o->m(...gk([[0,1],[0,2],['c',3]])));
t(fn()=>$o->m(...gk([[1.5,1]])));
t(fn()=>$o->m(...5));
t(fn()=>$o->m(...null));
t(fn()=>$o->m([...['x'=>1,2]],...[1]));
t(fn()=>$o->m(...$o->m(...['c'=>1,'a'=>2])[3]));
t(fn()=>$o->m(...[...['x'=>1],...[2]]));
t(fn()=>S::s(...[],...['a'=>1],...[]));
