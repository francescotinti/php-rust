<?php
class H implements SessionHandlerInterface {
    function open(string $p, string $n): bool { return true; }
    function close(): bool { return true; }
    function read(string $id): string|false { return ""; }
    function write(string $id, string $d): bool { return true; }
    function destroy(string $id): bool { return true; }
    function gc(int $m): int|false { return 0; }
}
echo "ok\n";
