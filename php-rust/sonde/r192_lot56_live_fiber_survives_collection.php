<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $f = new Fiber(function () { $x = new D(1); $me = Fiber::getCurrent(); Fiber::suspend(); echo "back {$x->n} "; }); $f->start(); gc_collect_cycles(); gc_collect_cycles(); $f->resume(); echo "end";
