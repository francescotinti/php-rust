<?php
class A{function m(): iterable{}} class B extends A{function m(): array{}} class C extends A{function m(): Traversable{}} class D extends A{function m(): ArrayIterator{}} class E extends A{function m(): Generator{yield 1;}} echo "ok";
