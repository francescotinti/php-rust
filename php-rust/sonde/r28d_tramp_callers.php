<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class G { private function j($q=1){return 'G::j';} private static function s($q=1){return 'G::s';}
  function __call($n,$a){return 'c:'.bin2hex($n).':'.json_encode($a);}
  static function __callStatic($n,$a){return 'cs:'.bin2hex($n).':'.json_encode($a);} }
$g=new G;
$mk=['fc miss'=>fn()=>Closure::fromCallable([$g,'ab']), 'fc smiss'=>fn()=>Closure::fromCallable('G::ab'), 'fc hid'=>fn()=>Closure::fromCallable([$g,'j']), 'fc shid'=>fn()=>Closure::fromCallable(['G','s']),
 'fcc miss'=>fn()=>$g->ab(...), 'fcc smiss'=>fn()=>G::ab(...), 'fcc hid'=>fn()=>$g->j(...), 'fcc shid'=>fn()=>G::s(...)];
foreach($mk as $l=>$m){
 t("$l direct", fn()=>$m()(1));
 t("$l cuf", fn()=>call_user_func($m(),1));
 t("$l cufa", fn()=>call_user_func_array($m(),[1]));
 t("$l invoke", fn()=>$m()->__invoke(1));
 t("$l call", fn()=>$m()->call(new G,1));
 t("$l bindTo", fn()=>$m()->bindTo(new G)(1));
 t("$l bind", fn()=>Closure::bind($m(),new G,G::class)(1));
 t("$l array_map", fn()=>array_map($m(),[1,2]));
 t("$l array_filter", fn()=>array_filter([1],$m()));
 t("$l usort", function() use($m){$a=[2,1];usort($a,$m());return $a;});
 t("$l array_walk", function() use($m){$a=[2,1];array_walk($a,$m(),'x');return $a;});
 t("$l reduce", fn()=>array_reduce([1],$m(),'i'));
 t("$l preg", fn()=>preg_replace_callback('/a/',$m(),'a'));
 t("$l iter", fn()=>iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1]),$m())));
 t("$l refl invoke", fn()=>(new ReflectionFunction($m()))->invoke(1));
 t("$l refl invokeArgs", fn()=>(new ReflectionFunction($m()))->invokeArgs([1]));
 t("$l fcc again", fn()=>($m()(...))(1));
 t("$l fc again", fn()=>Closure::fromCallable($m())(1));
 t("$l is_callable", function() use($m){ $r=is_callable($m(),false,$n); return [$r,$n]; });
 t("$l clone", fn()=>(clone $m())(1));
 t("$l spread", fn()=>$m()(...[1,2]));
 t("$l ob", function() use($m){ ob_start($m()); echo "x"; return ob_get_clean(); });
 t("$l eq", fn()=>[$m()==$m(), $m()===$m()]);
 t("$l static var", function() use($m){ $f=$m(); return [$f(1),$f(2)]; });
 t("$l gen", function() use($m){ $f=$m(); $h=function() use($f){ yield $f(1); }; return iterator_to_array($h()); });
 t("$l fiber", function() use($m){ $f=new Fiber($m()); $f->start(1); return $f->getReturn(); });
}
