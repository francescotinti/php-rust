<?php
class A {
    function count() { return 1; }
}
class B extends A {
    function count() { return 2; }
}
echo "ok\n";
