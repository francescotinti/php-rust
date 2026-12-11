<?php
class A implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([1, 2]); } } var_dump(iterator_apply(new A, fn() => 1), iterator_apply(new A, fn() => true), function_exists("iterator_apply"));
