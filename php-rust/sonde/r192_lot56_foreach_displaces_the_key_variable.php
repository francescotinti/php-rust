<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $k = new D(1); foreach ([7 => 1] as $k => $v) { echo "k$k "; } echo "end";
