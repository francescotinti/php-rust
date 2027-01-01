<?php
$a = new ArrayObject([1, 2]);
$it = new LimitIterator(new ArrayIterator([1, 2, 3]), 1);
foreach ($it as $v) echo $v;
echo count($a), "\n";
$h = new SplMinHeap; $h->insert(2); echo $h->top(), "\n";
