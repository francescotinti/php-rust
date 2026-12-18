<?php
class AI implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([1,2]); } } foreach (new AI as $v) { echo $v; } echo "\n"; try { serialize(new class {}); } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
