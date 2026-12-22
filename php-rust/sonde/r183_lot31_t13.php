<?php
trait T {} try { $r = new ReflectionClass("T"); var_dump($r->isTrait()); $r->newInstance(); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); }
