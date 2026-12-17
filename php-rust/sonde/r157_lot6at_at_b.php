<?php
#[\Deprecated("m", [])] function f() {} try { f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\Deprecated(new stdClass)] function g() {} try { g(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\NoDiscard(12)] function h() { return 1; } h(); #[\NoDiscard([])] function k() { return 1; } try { k(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
