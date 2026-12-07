<?php
class Stop extends Exception {}
function tick(){ global $T; if(++$T>200) throw new Stop('LOOP'); }
function t($n,$f){ global $T; $T=0; echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function thr($m='x'){ throw new LogicException($m); }
function g($a,$th=null){ foreach($a as $x){ if($x===$th) throw new LogicException("g$x"); yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a,public $th=false){} function getIterator(): Iterator { if($this->th) throw new LogicException('gi'); return new ArrayIterator($this->a); } }
class IT implements Iterator { public $i=0; function __construct(public $a,public $on=''){} 
 function current(): mixed { if($this->on=='current'&&$this->i==1) thr('cur'); return $this->a[$this->i]; }
 function key(): mixed { if($this->on=='key'&&$this->i==1) thr('key'); return $this->i; }
 function next(): void { if($this->on=='next'&&$this->i==0) thr('next'); $this->i++; }
 function rewind(): void { if($this->on=='rewind') thr('rew'); $this->i=0; }
 function valid(): bool { if($this->on=='valid'&&$this->i==1) thr('valid'); return $this->i<count($this->a); } }
t(1,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(2,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(3,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(4,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(5,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } foreach([5,6] as $z){ tick(); try { $o.='t'; } finally { $o.='F'; } } return $o; });
t(6,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } foreach([5,6] as $z){ tick(); try { $o.='t'; } finally { $o.='F'; } } return $o; });
t(7,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } $o.='n'; return $o; });
t(8,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { continue; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } $o.='n'; return $o; });
t(9,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(10,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(11,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(12,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(13,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } foreach([5,6] as $z){ tick(); try { $o.='t'; } finally { $o.='F'; } } return $o; });
t(14,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } foreach([5,6] as $z){ tick(); try { $o.='t'; } finally { $o.='F'; } } return $o; });
t(15,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } $o.='n'; return $o; });
t(16,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { break; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } $o.='n'; return $o; });
t(17,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(18,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(19,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(20,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(21,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } foreach([5,6] as $z){ tick(); try { $o.='t'; } finally { $o.='F'; } } return $o; });
t(22,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } foreach([5,6] as $z){ tick(); try { $o.='t'; } finally { $o.='F'; } } return $o; });
t(23,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } $o.='n'; return $o; });
t(24,function(){ $o=''; try { foreach([1,2] as $v){ tick(); $o.='('; try { return $o."R"; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } $o.='n'; return $o; });
