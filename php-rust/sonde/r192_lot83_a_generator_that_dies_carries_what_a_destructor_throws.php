<?php
class T { function __destruct() { throw new Exception('dtor'); } }
function g() { $a = new T; yield 1; yield 2; }
$g = g(); $g->current();
try { $g->throw(new Error('in')); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), ' <- ', get_class($e->getPrevious()), ':', $e->getPrevious()->getMessage(), "\n"; }
function h() { $a = new T; yield 1; throw new LogicException('body'); }
$g = h(); $g->current();
try { $g->next(); } catch (Throwable $e) { echo get_class($e), ' <- ', get_class($e->getPrevious()), "\n"; }
function q() { $a = new stdClass; yield 1; }
$g = q(); $g->current();
try { $g->throw(new Error('plain')); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), json_encode($e->getPrevious()), "\n"; }
