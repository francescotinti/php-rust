<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $v = new D(1); foreach ([1, 2] as $v) { echo "i$v "; } echo "end";
