<?php
class A extends ArrayObject {
    function __serialize(): array { return []; }
    function __unserialize(array $data): void {}
}
echo "ok\n";
