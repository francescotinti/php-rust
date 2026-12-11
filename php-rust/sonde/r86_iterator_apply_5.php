<?php
echo iterator_apply(callback: fn() => true, iterator: new ArrayIterator([1]));
