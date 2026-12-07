<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function m(...$a){ return $this; } }
class DS extends D { function __toString(){ return 'ds'; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; } }
function id(...$a){ return $a[0]??null; }
#[\Deprecated('old')] function dep(){ return 1; }
function gw(){ yield $gu; yield 2; }
function mayw(){ return $mw1 . 'x'; }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x); } unset($x); $f=null; echo '|',is_object($r)?'obj':(is_array($r)?'arr':var_export($r,true)),"\n"; }
set_error_handler(function($n,$s){ echo '{f}'; return false; }); ini_set('display_errors','0');
t(1,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { array_sum([new D('t')]); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(2,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { implode(',', [new DS('t'), [1]]); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(3,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { array_flip([new D('t')]); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(4,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { id(new D('t'), hex2bin('abc')); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(5,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=[new D('t')][5]; echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(6,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { id(new D('t'), $undef); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(7,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { id(new D('t'))->nope; echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(8,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=(new D('t'))->t + '5 apples'; echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(9,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), 'abc' * 1); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(10,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { array_map(fn($o)=>$o->nope, [new D('t')]); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(11,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=(string)[new D('t')]; echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(12,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), unserialize('x:bad')); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(13,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), dep()); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(14,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=(new D('t'))->m(...[$undef2]); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(15,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), str_repeat('a', $undef3 ?? $undef4)); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(16,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), iterator_to_array(gw())); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(17,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), array_combine(['a'], [$a1['k']])); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(18,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), (int)'12abc' + $nu); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(19,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=new D('t') . mayw(); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(20,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), mayw(), new D('u')); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(21,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { usort($ua, fn($x,$y)=>id(new D('t'), $nv) <=> 1); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(22,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), json_decode('{', flags: $nf ?? 0), $nw); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(23,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), htmlspecialchars_decode($nx)); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(24,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), trigger_error('usr', E_USER_NOTICE)); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
t(25,function(){ $ua=[2,1]; foreach(new DI([1,2],'i') as $b){ try { $r=id(new D('t'), @$ny, $nz); echo 'i'; } catch(Throwable $x){ echo 'C'; } finally { echo 'F'; } } echo 'a'; $r=null; echo 'b'; return 'E'; });
echo "#26 end\n";
