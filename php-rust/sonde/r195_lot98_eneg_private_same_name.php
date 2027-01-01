<?php
class A extends ArrayObject {
    private function mine(int $a) {}
}
class B extends A {
    function mine() { return 1; }
}
echo (new B)->mine(), "\n";
