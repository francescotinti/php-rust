<?php
class A { function m() { throw new Exception("x"); } } try { call_user_func_array([new A, "m"], []); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
