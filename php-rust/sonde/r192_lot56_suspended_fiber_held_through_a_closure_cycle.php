<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } function mk() { $o = new stdClass; $o->f = new Fiber(function () use ($o) { $x = new D(1); Fiber::suspend(); echo "never "; }); $o->f->start(); } mk(); echo "after "; gc_collect_cycles(); echo "end";
