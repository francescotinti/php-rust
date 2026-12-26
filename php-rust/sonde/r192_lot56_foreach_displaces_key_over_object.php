<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $o = new stdClass; $o->a = 1; $k = new D(1); foreach ($o as $k => $v) { echo "k$k "; } echo "end";
