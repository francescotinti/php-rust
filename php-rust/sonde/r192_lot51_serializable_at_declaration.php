<?php
interface I extends Serializable {} abstract class A implements Serializable {} class C extends A implements I { public function serialize(): string { return ''; } public function unserialize(string $d) {} } echo "ok\n";
