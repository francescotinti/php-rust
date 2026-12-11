<?php
echo iterator_apply(new ArrayIterator([]), fn() => true), iterator_apply(new ArrayIterator([1, 2, 3]), fn() => null), iterator_apply(new EmptyIterator, "strlen");
