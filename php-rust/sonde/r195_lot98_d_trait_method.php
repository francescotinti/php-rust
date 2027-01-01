<?php
trait T {
    function count() { return 1; }
}
class A implements Countable {
    use T;
}
echo "ok\n";
