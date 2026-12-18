<?php
namespace Foo; function c(){ throw new \Exception('x'); } try { call_user_func('Foo\\c'); } catch (\Exception $e) { echo $e->getTraceAsString(), "\n"; } function d($a){ debug_print_backtrace(); } array_map('Foo\\d', [1]);
