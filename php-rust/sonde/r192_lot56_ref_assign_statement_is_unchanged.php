<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $a = new D(1); $t = new D(2); $a = &$t; echo "bound "; $a = null; echo "end";
