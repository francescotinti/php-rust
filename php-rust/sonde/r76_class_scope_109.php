<?php
class Dx { function f() { try { throw new Dx; } catch (Dx | Exception $e) { return static fn() => static::class; } } } echo "ok";
echo "Done\n";
