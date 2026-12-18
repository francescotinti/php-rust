<?php
echo 1; class C { public string $t { #[\DelayedTargetValidation] #[\NoDiscard] get => "a"; } } $c = new C; echo $c->t;
