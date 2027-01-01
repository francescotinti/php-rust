<?php
ini_set("log_errors","0");
class A extends DateTimeImmutable {
    public static function createFromInterface(DateTimeInterface $object): int { return 1; }
}
echo "ok\n";
