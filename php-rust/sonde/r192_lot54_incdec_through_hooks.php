<?php
class Q { public int $b { set(int $v) { echo "set $v\n"; $this->b = $v; } get { echo "get\n"; return $this->b; } } public $v { get => 5; set { echo "s2 $value\n"; } }
  public $g = 1 { get => $this->g * 2; } public $s = 1 { set => $value + 100; } public array $arr = [] { get => $this->arr; } function inside() { $this->b++; return $this->b; } }
$q = new Q; $q->b = 1; var_dump($q->b++, ++$q->b, $q->b--, --$q->b); $q->v++; ++$q->v; $q->v--; var_dump($q->v++);
var_dump($q->g++, $q->g); var_dump(++$q->s, $q->s); var_dump($q->inside());
try { $q->arr[] = 1; } catch (Error $e) { echo $e->getMessage(), "\n"; }
