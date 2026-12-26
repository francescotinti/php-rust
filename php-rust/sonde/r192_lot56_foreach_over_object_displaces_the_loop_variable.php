<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $o = new stdClass; $o->a = 1; $o->b = 2; $v = new D(1); foreach ($o as $v) { echo "i$v "; } echo "end";
