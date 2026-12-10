<?php
enum E: int implements JsonSerializable { case A = 1; const X = self::A; public function jsonSerialize(): mixed { return 1; } }
echo "Done\n";
