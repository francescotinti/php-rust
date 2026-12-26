<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } foreach ([new D(1), new D(2)] as $v) { echo "i{$v->n} "; } echo "end";
