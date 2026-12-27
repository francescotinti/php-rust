<?php
class A { const X = self::Y; const W = self::V; const V = self::U; }
try { echo A::X; } catch (Error $e) { echo $e->getLine(), "\n", $e->getTraceAsString(), "\n"; }
try { echo A::W; } catch (Error $e) { echo $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
function f() { return A::X; }
try { f(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }
