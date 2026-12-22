<?php
class T implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator(["a"=>1,"b"=>2]); } } foreach (new T as $v) echo $v; foreach (new T as $k=>$v) echo $k,$v; foreach (new ArrayIterator([3,4]) as $v) echo $v;
