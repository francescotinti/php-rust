<?php
class Stop extends Exception {}
$O=''; $T=0;
function e($s){ global $O; $O.=$s; }
function tick(){ global $T; if(++$T>250) throw new Stop('LOOP'); }
function t($n,$f){ global $T,$O; $T=0; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo $O,'|',$r,"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }

t(4,function(){ $n=0;
foreach(new ArrayIterator([4,5]) as $v1){ tick(); e('('); foreach(new DI([1,2,3],'2') as $v2){ tick(); e('('); e('d');
foreach(new DI([1,2,3],'3') as $v3){ tick(); e('('); try { e('d');
try { return 'R9';
e('d');
if(++$n % 2 == 0) throw new RuntimeException('x');
} finally { e('F'); if(++$n % 4 == 1) return 'R7';
} L3:
} catch(LogicException $e){ e('C'); if(++$n % 3 == 0) throw new LogicException('x');
foreach(new DI([1,2],'4') as $v4){ tick(); e('('); return 'R9';
throw new LogicException('x');
throw new RuntimeException('x');
 e(')'); }
} catch(RuntimeException $e){ e('Q'); } finally { e('F'); if(++$n % 2 == 0) throw new LogicException('x');
}
foreach(g([5,6]) as $v5){ tick(); e('('); for($i6=0;$i6<2;$i6++){ tick(); e('('); e('c');
e('y');
 e(')'); }
return 'R2';
$a7=[1,2,3]; foreach($a7 as &$v7){ tick(); e('('); e('z');
if(++$n % 3 == 1) throw new RuntimeException('x');
 e(')'); } L5:
 e(')'); } L4:
 e(')'); }
e('b');
 e(')'); } L2:
if(++$n % 3 == 0) continue;
try { try { if(++$n % 2 == 1) goto L1;
for($i8=0;$i8<2;$i8++){ tick(); e('('); foreach([[1,2],[3,4]] as [$p9,$q9]){ tick(); e('('); e('a');
 e(')'); }
goto L1;
$w10=0; do { tick(); e('('); if(++$n % 5 == 3) throw new LogicException('x');
if(++$n % 2 == 0) continue 1;
if(++$n % 2 == 0) return 'R8';
 e(')'); } while($w10++<1); L6:
 e(')'); }
} catch(LogicException $e){ e('C'); 
}
} catch(LogicException $e){ e('C'); try { continue 1;
if(++$n % 3 == 1) continue;
foreach(g([5,6]) as $v11){ tick(); e('('); switch(++$n % 3){ case 0: if(++$n % 4 == 1) goto L1;
break; case 1: if(++$n % 2 == 0) break;
 default: e('y');
} L8:
try { if(++$n % 2 == 1) break;
} finally { e('F'); 
}
$a12=[1,2,3]; foreach($a12 as &$v12){ tick(); e('('); e('b');
 e(')'); } L9:
 e(')'); } L7:
} finally { e('F'); try { e('x');
} finally { e('F'); foreach(new ArrayIterator([4,5]) as $k13 => $v13){ tick(); e('('); e('b');
continue 1;
continue;
 e(')'); } L10:
}
}
try { try { try { if(++$n % 5 == 2) throw new LogicException('x');
if(++$n % 5 == 4) throw new LogicException('x');
if(++$n % 2 == 1) continue;
} catch(LogicException $e){ e('C'); 
} finally { e('F'); e('c');
if(++$n % 2 == 0) return 'R2';
} L12:
e('z');
} finally { e('F'); foreach(new DI([1,2,3],'14') as $v14){ tick(); e('('); e('c');
if(++$n % 3 == 1) break 1;
 e(')'); }
}
try { e('z');
if(++$n % 3 == 2) return 'R9';
if(++$n % 3 == 2) return 'R1';
} catch(LogicException $e){ e('C'); if(++$n % 3 == 2) return 'R4';
} catch(RuntimeException $e){ e('Q'); }
} catch(LogicException $e){ e('C'); 
} finally { e('F'); throw new LogicException('x');
try { e('z');
try { e('c');
goto L13;
} catch(LogicException $e){ e('C'); 
} finally { e('F'); 
}
} catch(LogicException $e){ e('C'); e('c');
} L13:
} L11:
}
 e(')'); } L1:
e('y');
 return 'E'; });
