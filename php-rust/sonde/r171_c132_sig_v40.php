<?php
interface I{function m(): static;} final class C implements I{function m(): self{return $this;}} final class D implements I{function m(): D{return $this;}} enum E implements I{case X; function m(): self{return $this;}} echo "ok";
