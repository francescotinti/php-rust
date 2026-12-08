<?php
function thr($m='x'){ throw new LogicException($m); }
class IT implements Iterator { public $i=0; function __construct(public $a,public $on=''){}
 function current(): mixed { if($this->on=='current'&&$this->i==1) thr('cur'); return $this->a[$this->i]; }
 function key(): mixed { if($this->on=='key'&&$this->i==1) thr('key'); return $this->i; }
 function next(): void { if($this->on=='next'&&$this->i==0) thr('next'); $this->i++; }
 function rewind(): void { if($this->on=='rewind') thr('rew'); $this->i=0; }
 function valid(): bool { if($this->on=='valid'&&$this->i==1) thr('valid'); return $this->i<count($this->a); } }
class AG implements IteratorAggregate { function __construct(public $a,public $th=false){} function getIterator(): Iterator { if($this->th) throw new LogicException('gi'); return new ArrayIterator($this->a); } }
foreach (['current','next','valid','rewind','key'] as $on) {
  echo "$on: ";
  try { foreach (new IT([1,2], $on) as $k => $b) { echo "b$b "; } echo "done "; } catch (LogicException $e) { echo "C:", $e->getMessage(), " "; }
  echo "after\n";
}
echo "outer: ";
foreach ([7,8,9] as $v) { try { foreach (new IT([1,2], $v==8?'current':'') as $b) { echo "b$b "; } echo "v$v "; } catch (LogicException $e) { echo "C "; } }
echo "\nag: ";
foreach ([7,8,9] as $v) { try { foreach (new AG([1,2], $v==8) as $b) { echo "b$b "; } echo "v$v "; } catch (LogicException $e) { echo "C "; } }
echo "\nfn: ";
function f($v){ $o=''; try { foreach (new IT([1,2], $v==8?'next':'') as $b) { $o.="b$b"; } $o.="v$v"; } catch (LogicException $e) { $o.='C'; } return $o; }
echo f(7), f(8), f(9), "\n";
$g=(function(){ $x=@(yield 1); yield 2; })(); $g->current(); try { $g->throw(new LogicException('t')); } catch(LogicException $e){ echo 'L'; }
$g=(function(){ $x=(yield 1); yield 2; })(); $g->current(); try { $g->throw(new LogicException('t')); } catch(LogicException $e){ echo 'M'; }
function gk(){ yield print("k") => print("v"); }
foreach (gk() as $k => $v) {}
echo "\n";
