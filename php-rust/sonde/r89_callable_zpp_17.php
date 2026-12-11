<?php
class G { function __call($n, $a) { return "Gcall:$n"; } } class P extends G { function a() { return @array_map("P::nope", [1]); } static function s() { try { return array_map("P::nope", [1]); } catch (TypeError $e) { return $e->getMessage(); } } } echo json_encode((new P)->a()), json_encode(P::s());
