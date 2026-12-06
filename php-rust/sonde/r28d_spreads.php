<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

function f($a,$b=2,...$r){ return func_get_args(); }
function fr(&$a,$b=2){ $a='w'; return $b; }
class M { function m($a,$b=2,...$r){ return [$a,$b,$r]; } static function s($a,$b=2,...$r){ return [$a,$b,$r]; } function __call($n,$a){ return ['__call',$n,$a]; } static function __callStatic($n,$a){ return ['__callStatic',$n,$a]; } function __invoke($a,$b=2){ return [$a,$b]; }
  function __construct(public $x=1,public $y=2){} }
function it(){ yield 'b'=>1; yield 'a'=>2; }
function it2(){ yield 'a'=>1; yield 0=>2; }
$m=new M; $sh=[ [['a'=>1],[2]], [['b'=>1],[2,3]], [['z'=>1],[2]], [['a'=>1,'a2'=>3],['a'=>2]], [[1],['a'=>2]], [['b'=>5],['a'=>1],[7]], [[1,2,3],['k'=>4],[5]], [['a'=>1,2],[]] ];
foreach($sh as $i=>[$x,$y]){ $z=$sh[$i][2]??[];
 t("f $i", fn()=>f(...$x,...$y,...$z));
 if(!in_array($i,[1,5]))t("fv $i", function() use($x,$y,$z){ $f='f'; return $f(...$x,...$y,...$z); });
 t("m $i", fn()=>$m->m(...$x,...$y,...$z));
 t("s $i", fn()=>M::s(...$x,...$y,...$z));
 t("call $i", fn()=>$m->zz(...$x,...$y));
 t("callStatic $i", fn()=>M::zz(...$x,...$y));
 if(!in_array($i,[1,5]))t("inv $i", fn()=>$m(...$x,...$y));
 t("new $i", fn()=>(array)new M(...$x,...$y));
 if(!in_array($i,[1,5]))t("clo $i", fn()=>(fn($a,$b=2,...$r)=>[$a,$b,$r])(...$x,...$y,...$z));
 if(!in_array($i,[1,5]))t("fcc $i", fn()=>($m->m(...))(...$x,...$y,...$z));
 t("cufa $i", fn()=>call_user_func_array('f',$x+$y));
}
t('gen src', fn()=>f(...it()));
t('gen src 2', fn()=>f(...it2()));
t('gen src dyn', function(){ $f='f'; return $f(...it()); });
t('gen src m', fn()=>$m->m(...it(),...[9]));
t('ai src', fn()=>f(...new ArrayIterator(['b'=>1,'a'=>2])));
t('lit name after spread', fn()=>$m->m(...[1],b:5));
t('lit dup after spread', fn()=>$m->m(...['b'=>1,'a'=>0],b:5));
t('byref lit', function(){ $v=0; $f='fr'; $r=$f(...['a'=>&$v]); return [$r,$v]; });
t('nullsafe', fn()=>$m?->m(...['b'=>1,'a'=>3]));
t('null nullsafe', function(){ $n=null; return $n?->m(...['b'=>1]); });
