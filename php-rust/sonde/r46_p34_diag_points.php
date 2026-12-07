<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().'@'.$x->getLine(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):gettype($r)),"\n"; }
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }

set_error_handler(function($n,$s,$f,$l){ echo '[',substr($s,0,24),'@',$l,']'; return true; });
function thr(){ throw new LogicException('l'); }
function w(){ return $nope1 . 'w'; }
function tw(int $a){ try { return $a + $nope2; } finally { echo 'F'; } }
function gy(){ try { yield $u1; yield $u2 => $u3; $x = yield $u4; return $u5; } finally { echo 'GF'; } }
function rv(){ try { return $u6; } catch(Throwable $e){ echo 'no'; } }
#[\Deprecated('old')] function dep($a=null){ return 'd'; }
class Z { function __toString(){ return $this->nope; } function __get($n){ echo "{g}"; return $u7; } }
t(1,fn()=>w().tw('5'));
t(2,fn()=>tw($u8));
t(3,function(){ $r=[]; foreach(gy() as $k=>$v){ $r[]=[$k,$v]; } return $r; });
t(4,function(){ $g=gy(); $g->current(); $g->next(); $g->next(); $g->send(1); return $g->getReturn(); });
t(5,fn()=>rv());
t(6,fn()=>dep($u9).dep());
t(7,fn()=>(string)new Z);
t(8,fn()=>@w().w());
t(9,function(){ try { foreach([1,2] as $i){ echo $ua; thr(); } } catch(LogicException $x){ echo 'C'; } echo $ub; return 1; });
t(10,function(){ try { foreach([1,2] as $i){ $z=[$uc, thr()]; } } catch(LogicException $x){ echo 'C'; } return 1; });
t(11,function(){ try { foreach([1,2] as $i){ $z=@$ud[thr()]; } } catch(LogicException $x){ echo 'C'; } echo $ue; return 1; });
t(12,function(){ foreach([1,2] as $i){ try { $z=$uf+1; continue; } finally { echo 'F'; } } return 1; });
t(13,function(){ $f=function(){ foreach([1,2] as $i){ try { return $ug; } finally { echo 'F'; } } }; return $f(); });
t(14,function(){ $s=static function(){ return 1; }; $r=[$uh, $s->bindTo(new D('b')), $ui]; return count($r); });
t(15,function(){ $s=static function(){ return 1; }; try { foreach([1,2] as $i){ $r=[$uj, $s->bindTo(new D('b'.$i)), thr()]; } } catch(LogicException $x){ echo 'C'; } return 1; });
t(16,function(){ $a=['k'=>1]; return $a['x'] . $a['y'] . tw(1); });
t(17,function(){ $g=(function(){ foreach([1,2] as $i){ try { yield $uk; } finally { echo 'f'; } } })(); foreach($g as $v){ echo 'v'; break; } $g=null; echo 'n'; return 1; });
t(18,function(){ $o=new stdClass; return $o->np . tw('7') . $o->np2; });
t(19,function(){ return "a{$ul}b" . dep() . "c$um"; });
t(20,function(){ try { return intdiv($un ?? 1, 0); } catch(DivisionByZeroError $e){ return $uo; } finally { echo $up; } });
restore_error_handler(); set_error_handler(function($n,$s,$f,$l){ throw new ErrorException(substr($s,0,20),0,$n,$f,$l); });
t(21,fn()=>w().tw('5'));
t(22,function(){ $r=[]; try { foreach(gy() as $k=>$v){ $r[]=1; } } catch(ErrorException $e){ echo 'C'; } return count($r); });
t(23,fn()=>rv());
t(24,function(){ try { foreach([1,2] as $i){ $d=new D('d'.$i); echo $uq; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(25,function(){ try { foreach([1,2] as $i){ (new D('t'.$i))->t . $ur; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(26,function(){ foreach([1,2] as $i){ try { $z=[new D('z'.$i), $us]; } catch(ErrorException $e){ echo 'C'; } finally { echo 'F'; } } echo 'a'; return 1; });
t(27,fn()=>dep($ut));
t(28,function(){ $g=(function(){ try { foreach([1,2] as $i){ $l=new D('gl'.$i); yield $uu; } } finally { echo 'f'; } })(); try { foreach($g as $v){ echo 'v'; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; $g=null; echo 'n'; return 1; });
echo "#29 end\n";
