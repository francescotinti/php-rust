--TEST--
unsupported construct -> skip
--FILE--
<?php $x = (void) 1; echo 1;
--EXPECT--
1
