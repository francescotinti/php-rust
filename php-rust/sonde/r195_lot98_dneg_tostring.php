<?php
class A extends Exception {
    function __toString(): string { return ""; }
}
echo "ok\n";
