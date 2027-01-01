<?php
class R extends RecursiveArrayIterator {
    function getChildren(): ?RecursiveArrayIterator { return null; }
    function hasChildren(): bool { return false; }
}
echo "ok\n";
