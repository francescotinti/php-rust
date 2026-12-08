<?php
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~'.$this->t; } }
function t($n,$f){ echo "#$n "; try { $f(); } catch(Throwable $e){ echo '|E'; } unset($e); echo "\n"; }
t(1, function(){ $n=0; L2: foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) goto L2; throw new Exception('x'); }  } });
t(2, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) break 2; throw new Exception('x'); }  } });
t(3, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) continue 2; throw new Exception('x'); }  } });
t(4, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) return 1; throw new Exception('x'); }  } });
t(5, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) break; throw new Exception('x'); }  } });
t(6, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) goto L9; throw new Exception('x'); }  }  L9: });
t(7, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) goto L8; }  L8: });
t(8, function(){ $n=0; L2: foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) goto L2; } });
t(9, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) break; } });
t(10, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) return 1; } });
t(11, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ foreach(new DI([1,2],'4') as $c){ if($n) break 3; throw new Exception('x'); } } } });
t(12, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ foreach(new DI([1,2],'4') as $c){ if($n) break 2; throw new Exception('x'); } } } });
t(13, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) break 2; foreach(new DI([1,2],'4') as $c){ throw new Exception('x'); } } } });
t(14, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ foreach(new DI([1,2],'4') as $c){ throw new Exception('x'); } if($n) break 2; } } });
t(15, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ throw new Exception('x'); if($n) break 2; } } });
t(16, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ switch(new DI([],'s')){ default: foreach(new DI([1,2],'3') as $b){ if($n) break 3; throw new Exception('x'); } } } });
t(17, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ try { if($n) break 2; throw new Exception('x'); } finally { echo 'F'; } } } });
$n=0;
function gl(){ return $GLOBALS['argc'] > 0; }
switch(++$n % 3){ default: switch(++$n % 3){ case 2: switch(++$n % 3){ case 0: echo 'z'; } } }
switch(7){ default: switch(8){ default: var_dump(gl()); switch(9){ default: $GLOBALS['dyn1'] = 'd1'; $GLOBALS['dyn2'] = 'd2'; echo $GLOBALS['dyn1'], $dyn2, match(++$n){ 4 => 'four', default => 'other' }, "\n"; } case 99: echo "end\n"; } }
switch('a'){ case 'a': switch('b'){ case 'b': $GLOBALS['dyn3'] = 'd3'; case 'zz': echo "fall\n"; break; default: echo "WRONG\n"; } break; default: echo "WRONG2\n"; }
echo $dyn3, isset($GLOBALS['']) ? 'LEAK' : 'ok', "\n";
