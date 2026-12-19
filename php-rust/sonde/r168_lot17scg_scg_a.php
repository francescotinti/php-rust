<?php
try { serialize(function () {}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { serialize([1, (function () { yield 1; })()]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
