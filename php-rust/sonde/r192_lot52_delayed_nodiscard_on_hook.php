<?php
class C { public string $h { #[DelayedTargetValidation] #[NoDiscard] get => 'x'; #[DelayedTargetValidation] #[NoDiscard] set => $value; } #[NoDiscard] function m() { return 1; } }
foreach ([PropertyHookType::Get, PropertyHookType::Set] as $t) { $as = (new ReflectionProperty('C', 'h'))->getHook($t)->getAttributes(); try { $as[1]->newInstance(); echo "ok\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } }
var_dump(get_class((new ReflectionMethod('C', 'm'))->getAttributes()[0]->newInstance()));
