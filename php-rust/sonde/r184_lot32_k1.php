<?php
class T implements Iterator { public $n=0; function valid(): bool { return $this->n<3; } function current(): mixed { return $this->n; } function next(): void { $this->n++; } function key(): mixed { echo "key "; return "k".$this->n; } function rewind(): void { $this->n=0; } } foreach (new T as $v) echo "$v\n"; foreach (new T as $k => $v) echo "$k=$v\n";
