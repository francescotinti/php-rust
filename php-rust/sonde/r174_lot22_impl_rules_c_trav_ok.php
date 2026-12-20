<?php
interface I extends Traversable {} class B implements I, IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([]); } } class C implements IteratorAggregate, I { function getIterator(): Iterator { return new ArrayIterator([]); } } echo "x";
