<?php
class C { function __invoke(...$args) { echo (new Exception)->getTraceAsString(), "\n"; } function m(...$r) { throw new Exception("e"); } } $c = new C; $c(bar: "bar"); $c(1, k: 2); try { $c->m(z: 9.5, o: $c, n: null, b: true, s: str_repeat("a", 30)); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump(array_keys($e->getTrace()[0]["args"])); }
