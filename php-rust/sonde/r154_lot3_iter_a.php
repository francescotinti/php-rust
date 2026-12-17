<?php
class DI implements Iterator { private $i = 0; function current(): mixed { return $this->i; } function key(): mixed { return $this->i; } function next(): void { $this->i++; } function rewind(): void { $this->i = 0; } function valid(): bool { return $this->i < 2; } } class A {} foreach (new DI as $v) { $o = new A; var_dump($o); unset($o); } var_dump(new A);
