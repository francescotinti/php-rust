<?php declare(strict_types=1);
set_error_handler(function($no,$s){echo "[E$no]";return true;});
spl_autoload_register(function($c){echo "[load $c]";});
class S2{public $n=0; function __toString(){ $this->n++; return 'ArrayIterator';}}
class AI2 extends ArrayIterator{}
$arrs=['[]'=>fn()=>[], "'str'"=>fn()=>'str', '5'=>fn()=>5, 'null'=>fn()=>null, 'true'=>fn()=>true, '1.5'=>fn()=>1.5, 'obj'=>fn()=>new stdClass, '[1,2]'=>fn()=>[1,2]];
$fls=['0'=>fn()=>0, "'5'"=>fn()=>'5', "' 5'"=>fn()=>' 5', "'5 '"=>fn()=>'5 ', "'1e2'"=>fn()=>'1e2', "'5 apples'"=>fn()=>'5 apples', "'x'"=>fn()=>'x', "''"=>fn()=>'', '[]'=>fn()=>[], 'null'=>fn()=>null, 'true'=>fn()=>true, '1.5'=>fn()=>1.5, 'obj'=>fn()=>new stdClass, 'S2'=>fn()=>new S2, "'.5'"=>fn()=>'.5', "'-1'"=>fn()=>'-1', "'0x1A'"=>fn()=>'0x1A'];
$ics=['AI'=>fn()=>'ArrayIterator', 'S2'=>fn()=>new S2, 'Lazy'=>fn()=>'LazyX', '0'=>fn()=>0, 'std'=>fn()=>'stdClass', 'AI2'=>fn()=>'AI2', 'ai'=>fn()=>'arrayiterator', 'bs'=>fn()=>'\\ArrayIterator'];
foreach($arrs as $an=>$af) foreach($fls as $fn=>$ff) foreach($ics as $in=>$if){
  $a=$af();$f=$ff();$i=$if(); echo "$an|$fn|$in: ";
  try{ $o=new ArrayObject($a,$f,$i); echo "ok ",count($o); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(); }
  echo ($i instanceof S2)?" n=".$i->n:"", ($f instanceof S2)?" fn=".$f->n:"", "\n";
}