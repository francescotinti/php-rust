<?php
abstract class A implements Countable {}
class B extends A {
    function count() { return 1; }
}
echo "ok\n";
