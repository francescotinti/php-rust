<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

t(1,function(){ $a=[1,2,3]; foreach($a as &$r){ try { if($r==2) throw new LogicException('l'); $r*=10; } catch(LogicException $x){ $r=-1; } } unset($r); return implode(',',$a); });
t(2,function(){ $a=[1,2,3]; $b=[4,5]; foreach($a as &$r){ try { foreach($b as &$s){ $s+=$r; if($s>6) throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } $r=-$r; } unset($r,$s); return implode(',',$a).';'.implode(',',$b); });
t(3,function(){ $a=[1,2,3]; foreach($a as &$r){ try { continue; } finally { $r*=2; } } unset($r); return implode(',',$a); });
t(4,function(){ $a=[1,2,3]; foreach($a as &$r){ try { if($r==2) break; } finally { $r*=2; } } $r=0; return implode(',',$a); });
t(5,function(){ $a=[1,2,3]; $b=[7,8]; foreach($a as &$r){ foreach($b as &$s){ try { continue 2; } finally { $s++; $r+=100; } } } unset($r,$s); return implode(',',$a).';'.implode(',',$b); });
t(6,function(){ $a=[1,2,3]; try { foreach($a as &$r){ $r*=2; if($r==4) throw new LogicException('l'); } } catch(LogicException $x){ $r=0; } return implode(',',$a); });
t(7,function(){ $a=[1,2,3]; try { foreach($a as &$r){ $r*=2; if($r==4) throw new LogicException('l'); } } catch(LogicException $x){ } foreach($a as $r){ } return implode(',',$a); });
t(8,function(){ $a=[1,2]; foreach($a as &$r){ try { $a[]=9; if(count($a)>4) break; } finally { e(count($a)); } } unset($r); return implode(',',$a); });
t(9,function(){ $s=''; foreach([[1,[2,3]],[4,[5,6]]] as [$p,[$q,$w]]){ try { if($p==1) continue; $s.=$p.$q.$w; } finally { $s.='f'; } } return $s; });
t(10,function(){ $s=''; foreach([['a'=>1,'b'=>2],['a'=>3,'b'=>4]] as ['a'=>$p,'b'=>$q]){ try { foreach([[5,6]] as [$u,$v]){ throw new LogicException('l'); } } catch(LogicException $x){ $s.=$p.$q.$u.$v; } } return $s; });
t(11,function(){ $o=new ArrayObject([1,2,3]); $s=''; foreach($o as $k=>$v){ try { foreach($o as $w){ if($w==2) throw new LogicException('l'); } } catch(LogicException $x){ $s.=$k; } } return $s; });
t(12,function(){ $o=new stdClass; $o->a=1; $o->b=2; $s=''; foreach($o as $k=>&$v){ try { $v*=2; if($k=='a') throw new LogicException('l'); } catch(LogicException $x){ $s.='C'; } } unset($v); return $s.$o->a.$o->b; });
t(13,function(){ $o=new stdClass; $o->a=1; $o->b=2; $s=''; foreach($o as $k=>$v){ try { foreach($o as $k2=>$v2){ try { continue 2; } finally { $s.=$k.$k2; } } } finally { $s.='F'; } } return $s; });
t(14,function(){ $a=[1,2,3]; $s=''; foreach($a as $k=>$v){ try { foreach($a as $w){ try { if($w==2) break 2; } finally { $s.='i'; } } } finally { $s.='F'; } $s.='n'; } return $s; });
t(15,function(){ $a=[3,1,2]; $s=''; foreach($a as $v){ try { usort($a, function($x,$y) use(&$s){ if($x==$y) throw new LogicException('l'); return $x<=>$y; }); foreach($a as $w){ try { if($w==2) throw new LogicException('m'); } finally { $s.='i'; } } } catch(LogicException $x){ $s.='C'; } } return $s.implode($a); });
t(16,function(){ $s=''; foreach([1,2] as $v){ try { array_map(function($x) use(&$s){ foreach([1,2] as $z){ try { if($x==2) throw new LogicException('l'); } finally { $s.='m'; } } }, [1,2]); } catch(LogicException $x){ $s.='C'; } } return $s; });
t(17,function(){ $a=['x'=>[1,2],'y'=>[3]]; $s=''; foreach($a as $k=>&$sub){ foreach($sub as &$r){ try { $r++; if($r==3) continue 2; } finally { $s.=$k; } } } unset($sub,$r); return $s.json_encode($a); });
t(18,function(){ $a=[1,2,3]; $s=''; foreach($a as &$r){ try { try { if($r==2) throw new LogicException('l'); } finally { $r+=10; } } catch(LogicException $x){ $s.='C'; break; } } $r=0; return $s.implode(',',$a); });
t(19,function(){ $a=[1,2]; $f=function() use(&$a){ foreach($a as &$r){ try { return $r; } finally { $r=7; } } }; $x=$f(); return $x.implode(',',$a); });
t(20,function(){ $a=[1,2]; $f=function&() use(&$a){ foreach($a as &$r){ try { return $r; } finally { e('F'); } } }; $x=&$f(); $x=5; return implode(',',$a); });
t(21,function(){ $s=''; foreach([1,2] as $i){ foreach(new ArrayIterator([1,2]) as $k=>$v){ try { if($v==1) continue; if($i==1) continue 2; $s.=$i.$v; } catch(Exception $x){} finally { $s.='f'; } } } return $s; });
t(22,function(){ $s=''; $it=new ArrayIterator([1,2,3]); foreach($it as $v){ try { foreach(new ArrayIterator([1,2,3]) as $w){ if($w==2) throw new LogicException('l'); } } catch(LogicException $x){ $s.=$v; } } return $s; });
t(23,function(){ $s=''; foreach([1,2] as $v){ try { foreach([] as $w){ } foreach([1] as $w){ try { throw new LogicException('l'); } finally { $s.='f'; } } } catch(LogicException $x){ $s.='C'.$v; } } return $s; });
t(24,function(){ $s=''; foreach([1,2] as $v){ $s.= match(true){ $v==1 => (function() use($v){ try { foreach([1] as $w){ return 'm'; } } finally { e('F'); } })(), default => 'd' }; } return $s; });
t(25,function(){ $s=''; foreach([1,2,3] as $v){ try { $s.= match($v){ 1=>'a', 2=>throw new LogicException('l'), 3=>'c' }; } catch(LogicException $x){ $s.='C'; continue; } finally { $s.='f'; } } return $s; });
t(26,function(){ $s=''; foreach([1,2,3] as $v){ try { $s.= match($v){ 1=>'a' }; } catch(\UnhandledMatchError $x){ $s.='U'; } finally { $s.='f'; } } return $s; });
