<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } function mk() { $f = new Fiber(function () { $me = Fiber::getCurrent(); $x = new D(1); try { Fiber::suspend(); } finally { echo "fin "; } }); $f->start(); } mk(); echo "after "; gc_collect_cycles(); echo "end";
