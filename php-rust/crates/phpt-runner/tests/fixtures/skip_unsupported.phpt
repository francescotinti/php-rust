--TEST--
unsupported construct -> skip
--FILE--
<?php echo 1; exit(status: 0);
--EXPECT--
1
