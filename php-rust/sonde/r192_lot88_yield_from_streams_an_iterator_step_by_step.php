<?php
class I implements Iterator { private $i = 0; function current(): mixed { echo "current\n"; return $this->i; } function key(): mixed { echo "key\n"; if ($this->i === 1) { throw new Exception("second key"); } return $this->i; } function next(): void { echo "next\n"; $this->i++; } function rewind(): void { echo "rewind\n"; } function valid(): bool { echo "valid\n"; return $this->i < 3; } function __destruct() { echo "iterator dies\n"; } }
function g() { try { yield from new I; } catch (Exception $e) { echo "caught ", $e->getMessage(), "\n"; yield from ['a' => 7]; } }
foreach (g() as $k => $v) { echo "got $k => $v\n"; }
echo "end\n";
