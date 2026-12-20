<?php
class A{function m(): int{return 1;}} $o = new class extends A{function m(): string{return "";}};
