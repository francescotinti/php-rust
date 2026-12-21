<?php
class K { #[\Deprecated("why")] public function __toString(): string { return "k"; } } $r = new K; echo "[$r]\n";
