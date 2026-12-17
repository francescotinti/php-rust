<?php
declare(strict_types=1); #[\Deprecated(1234)] function t() {} try { t(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\NoDiscard(1.5)] function u() { return 1; } try { u(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\Deprecated("ok", "8.1")] function v() {} v(); #[\NoDiscard("why")] function w() { return 1; } w();
