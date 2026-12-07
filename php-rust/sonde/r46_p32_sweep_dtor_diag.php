<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().'@'.$x->getLine(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):gettype($r)),"\n"; }
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }

class DW { function __construct(public $t,public $mode=0){} function __destruct(){ echo '~',$this->t; if($this->mode==1){ $x=$undefd; } if($this->mode==2){ throw new DomainException('d'.$this->t); } if($this->mode==3){ foreach([1,2] as $q){ try { throw new LogicException('in'); } catch(LogicException $e){ echo 'c'; } } } if($this->mode==4){ trigger_error('te', E_USER_WARNING); } if($this->mode==5){ $g=(function(){ yield 1; yield 2; })(); foreach($g as $v){ echo 'y'; break; } } } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $mode=0){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; if($this->mode==1){ $x=$undefd; } if($this->mode==2){ throw new DomainException('d'.$this->t); } if($this->mode==4){ trigger_error('te', E_USER_WARNING); } } }
function thr(...$a){ throw new LogicException('l'); }
function id(...$a){ return $a[0]??null; }
set_error_handler(function($n,$s,$f,$l){ echo '[',substr($s,0,18),']'; return true; });

t(1,function(){ try { foreach([1,2] as $b){ id(new DW('t',1), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(2,function(){ try { foreach(new DI([1,2],'i',1) as $b){ thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(3,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',1) as $b){ echo 'x'; continue 2; } } echo 'a'; return 'E'; });
t(4,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',1) as $b){ echo 'x'; goto out; } } out: echo 'a'; return 'E'; });
t(5,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',1) as $b){ echo 'x'; break 2; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(6,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',1) as $b){ echo 'x'; return 'R'; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(7,function(){ try { foreach([1,2] as $b){ $l=new DW('l',1); echo $undef2; $l=null; thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(8,function(){ try { foreach([1,2] as $b){ try { id(new DW('t',1), thr()); } finally { echo 'F'; } } } catch(LogicException $x){ echo 'C'; } catch(DomainException $x){ echo 'Dm'; } echo 'a'; return 'E'; });
t(9,function(){ try { foreach([1,2] as $b){ id(new DW('t',2), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(10,function(){ try { foreach(new DI([1,2],'i',2) as $b){ thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(11,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',2) as $b){ echo 'x'; continue 2; } } echo 'a'; return 'E'; });
t(12,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',2) as $b){ echo 'x'; goto out; } } out: echo 'a'; return 'E'; });
t(13,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',2) as $b){ echo 'x'; break 2; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(14,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',2) as $b){ echo 'x'; return 'R'; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(15,function(){ try { foreach([1,2] as $b){ $l=new DW('l',2); echo $undef2; $l=null; thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(16,function(){ try { foreach([1,2] as $b){ try { id(new DW('t',2), thr()); } finally { echo 'F'; } } } catch(LogicException $x){ echo 'C'; } catch(DomainException $x){ echo 'Dm'; } echo 'a'; return 'E'; });
t(17,function(){ try { foreach([1,2] as $b){ id(new DW('t',3), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(18,function(){ try { foreach(new DI([1,2],'i',3) as $b){ thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(19,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',3) as $b){ echo 'x'; continue 2; } } echo 'a'; return 'E'; });
t(20,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',3) as $b){ echo 'x'; goto out; } } out: echo 'a'; return 'E'; });
t(21,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',3) as $b){ echo 'x'; break 2; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(22,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',3) as $b){ echo 'x'; return 'R'; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(23,function(){ try { foreach([1,2] as $b){ $l=new DW('l',3); echo $undef2; $l=null; thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(24,function(){ try { foreach([1,2] as $b){ try { id(new DW('t',3), thr()); } finally { echo 'F'; } } } catch(LogicException $x){ echo 'C'; } catch(DomainException $x){ echo 'Dm'; } echo 'a'; return 'E'; });
t(25,function(){ try { foreach([1,2] as $b){ id(new DW('t',4), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(26,function(){ try { foreach(new DI([1,2],'i',4) as $b){ thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(27,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',4) as $b){ echo 'x'; continue 2; } } echo 'a'; return 'E'; });
t(28,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',4) as $b){ echo 'x'; goto out; } } out: echo 'a'; return 'E'; });
t(29,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',4) as $b){ echo 'x'; break 2; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(30,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',4) as $b){ echo 'x'; return 'R'; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(31,function(){ try { foreach([1,2] as $b){ $l=new DW('l',4); echo $undef2; $l=null; thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(32,function(){ try { foreach([1,2] as $b){ try { id(new DW('t',4), thr()); } finally { echo 'F'; } } } catch(LogicException $x){ echo 'C'; } catch(DomainException $x){ echo 'Dm'; } echo 'a'; return 'E'; });
t(33,function(){ try { foreach([1,2] as $b){ id(new DW('t',5), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(34,function(){ try { foreach(new DI([1,2],'i',0) as $b){ thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(35,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',0) as $b){ echo 'x'; continue 2; } } echo 'a'; return 'E'; });
t(36,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i',0) as $b){ echo 'x'; goto out; } } out: echo 'a'; return 'E'; });
t(37,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',0) as $b){ echo 'x'; break 2; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(38,function(){ foreach(new DI([1],'o') as $a){ try { foreach(new DI([1,2],'i',0) as $b){ echo 'x'; return 'R'; } } finally { echo 'F'; } } echo 'a'; return 'E'; });
t(39,function(){ try { foreach([1,2] as $b){ $l=new DW('l',5); echo $undef2; $l=null; thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(40,function(){ try { foreach([1,2] as $b){ try { id(new DW('t',5), thr()); } finally { echo 'F'; } } } catch(LogicException $x){ echo 'C'; } catch(DomainException $x){ echo 'Dm'; } echo 'a'; return 'E'; });
echo "#41 end\n";
