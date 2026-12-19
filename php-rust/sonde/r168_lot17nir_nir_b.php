<?php
class K { function m(): never { } static function s(): never { echo "s\n"; } } try { (new K)->m(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { K::s(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
