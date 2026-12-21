<?php
class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; $a = ["k" => 1]; var_dump(array_key_exists((string)$r, $a), implode(",", [$r, $r]));
