<?php
class P {} class C extends P {} $i = 0; $a = new C($i++, $i++); var_dump($i); abstract class Ab {} try { new Ab(print("ab\n")); } catch (Error $e) { echo $e->getMessage(), "\n"; } enum E { case A; } try { new E(print("en\n")); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(new class(print("anon\n")) {});
