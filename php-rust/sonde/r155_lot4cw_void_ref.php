<?php
function &test(): void {} class V { function &m(): void {} static function &s(): void {} } $c = function &(): void {}; function &ok(): ?int { static $x; return $x; } echo "ok\n";
