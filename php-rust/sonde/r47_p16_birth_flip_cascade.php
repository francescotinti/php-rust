<?php
$O=''; function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
class G { function __construct(public $t){} function __destruct(){ e('!'.$this->t); } }
class C { function __construct(public $g=null, public $h=null){} }
class P { function __construct(public $c=null, public $g2=null, public $x=null){} function __destruct(){ e('P'); } }
class Q { public $c; public $g2; function __destruct(){ e('Q'); } }
function thr(...$a){ throw new LogicException('l'); }
function mkp(){ return new P(new C(new G('1')), new G('2')); }
t(1,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ [$p = new P(new C(new G('1')), new G('2')), thr()]; } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(2,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = new P(new C(new G('1')), new G('2')); thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(3,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = mkp(); thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(4,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = new P(new C(new G('1'), new C(new G('3'))), new G('2')); thr($p); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(5,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = new P([new C(new G('1')), new G('4')], new G('2')); thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(6,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = new Q; $p->c = new C(new G('1')); $p->g2 = new G('2'); thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(7,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = new C(new C(new G('1')), new G('2')); thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(8,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = [new C(new G('1')), new G('2')]; thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(9,function(){ $p=null; foreach([1] as $v){ try { foreach([1] as $w){ $p = new P(new C(new G('1')), new G('2'), new C(new C(new G('3')))); $k = $p->x; thr(); } } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'it'; });
t(10,function(){ $p=null; foreach([1] as $v){ try { [$p = new P(new C(new G('1')), new G('2')), thr()]; } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(11,function(){ $p=null; foreach([1] as $v){ try { $p = new P(new C(new G('1')), new G('2')); thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(12,function(){ $p=null; foreach([1] as $v){ try { $p = mkp(); thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(13,function(){ $p=null; foreach([1] as $v){ try { $p = new P(new C(new G('1'), new C(new G('3'))), new G('2')); thr($p); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(14,function(){ $p=null; foreach([1] as $v){ try { $p = new P([new C(new G('1')), new G('4')], new G('2')); thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(15,function(){ $p=null; foreach([1] as $v){ try { $p = new Q; $p->c = new C(new G('1')); $p->g2 = new G('2'); thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(16,function(){ $p=null; foreach([1] as $v){ try { $p = new C(new C(new G('1')), new G('2')); thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(17,function(){ $p=null; foreach([1] as $v){ try { $p = [new C(new G('1')), new G('2')]; thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(18,function(){ $p=null; foreach([1] as $v){ try { $p = new P(new C(new G('1')), new G('2'), new C(new C(new G('3')))); $k = $p->x; thr(); } catch(LogicException $e){ e('C'); } } e('a'); $p=null; e('s'); $k=null; return 'noit'; });
t(19,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ [$p = new P(new C(new G('1')), new G('2')), thr()]; } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(20,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = new P(new C(new G('1')), new G('2')); thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(21,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = mkp(); thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(22,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = new P(new C(new G('1'), new C(new G('3'))), new G('2')); thr($p); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(23,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = new P([new C(new G('1')), new G('4')], new G('2')); thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(24,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = new Q; $p->c = new C(new G('1')); $p->g2 = new G('2'); thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(25,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = new C(new C(new G('1')), new G('2')); thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(26,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = [new C(new G('1')), new G('2')]; thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(27,function(){ $p=null; try { foreach([1,2] as $v){ foreach(new ArrayIterator([1]) as $w){ $p = new P(new C(new G('1')), new G('2'), new C(new C(new G('3')))); $k = $p->x; thr(); } } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'it2'; });
t(28,function(){ $p=null; try { try { foreach([1] as $w){ [$p = new P(new C(new G('1')), new G('2')), thr()]; } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(29,function(){ $p=null; try { try { foreach([1] as $w){ $p = new P(new C(new G('1')), new G('2')); thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(30,function(){ $p=null; try { try { foreach([1] as $w){ $p = mkp(); thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(31,function(){ $p=null; try { try { foreach([1] as $w){ $p = new P(new C(new G('1'), new C(new G('3'))), new G('2')); thr($p); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(32,function(){ $p=null; try { try { foreach([1] as $w){ $p = new P([new C(new G('1')), new G('4')], new G('2')); thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(33,function(){ $p=null; try { try { foreach([1] as $w){ $p = new Q; $p->c = new C(new G('1')); $p->g2 = new G('2'); thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(34,function(){ $p=null; try { try { foreach([1] as $w){ $p = new C(new C(new G('1')), new G('2')); thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(35,function(){ $p=null; try { try { foreach([1] as $w){ $p = [new C(new G('1')), new G('2')]; thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
t(36,function(){ $p=null; try { try { foreach([1] as $w){ $p = new P(new C(new G('1')), new G('2'), new C(new C(new G('3')))); $k = $p->x; thr(); } } finally { e('F'); } } catch(LogicException $e){ e('C'); } e('a'); $p=null; e('s'); $k=null; return 'fin'; });
echo "#37 end\n";
