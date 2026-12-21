<?php
class K { #[\Deprecated] public function __toString(): string { return "k"; } } class L extends K {} $r = new L; echo "$r\n";
