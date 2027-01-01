<?php
class A extends ArrayObject {
    function mine() { return 1; }
}
echo (new A)->mine(), "\n";
