<?php
declare(strict_types=1); function i(int $x){} function s(string $x){} function r(): int { return true; } foreach ([fn()=>i(true), fn()=>s(false), fn()=>r()] as $f) { try { $f(); } catch (TypeError $e) { echo preg_replace('/, called.*/', '', $e->getMessage()),"\n"; } }
