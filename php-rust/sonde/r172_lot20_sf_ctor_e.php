<?php
class K { function m() { echo "m\n"; } static function s() { echo "s\n"; } function __invoke() { echo "inv\n"; } } (new Fiber([new K, "m"]))->start(); (new Fiber("K::s"))->start(); (new Fiber(new K))->start(); (new Fiber(["K", "s"]))->start(); $f = new Fiber(fn() => 3); $f->start(); var_dump($f->getReturn());
