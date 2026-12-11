<?php
class A { private function gp() { return "A.gp"; } function run($o) { return array_map([$o, "gp"], [1]); } } class B extends A { private function gp() { return "B.gp"; } } echo json_encode((new A)->run(new B)), json_encode(call_user_func_array([new A, "run"], [new B]));
