<?php
foreach (['array_unique', 'str_replace', 'array_map', 'sort', 'array_multisort', 'trim', 'json_encode', 'array_keys', 'clone'] as $f) {
  $r = new ReflectionFunction($f);
  echo $f, ' ', $r->getNumberOfParameters(), '/', $r->getNumberOfRequiredParameters(), ' ', $r->hasReturnType() ? $r->getReturnType() : '-', ' ', (int) $r->isInternal(), "\n";
  foreach ($r->getParameters() as $p) {
    echo '  ', $p, ' ', (int) $p->isPassedByReference(), (int) $p->canBePassedByValue();
    if ($p->isDefaultValueAvailable()) { echo ' ', json_encode($p->getDefaultValue()), ' ', var_export($p->getDefaultValueConstantName(), true); }
    echo "\n";
  }
}
$rf = new ReflectionFunction(strlen(...)); var_dump($rf->isAnonymous(), $rf->name, $rf->getNumberOfParameters());
var_dump((new ReflectionFunction('strftime'))->isDeprecated(), (new ReflectionFunction('strlen'))->isDeprecated(), (new ReflectionParameter('ord', 0))->name);
$t = (new ReflectionFunction('str_replace'))->getParameters()[0]->getType(); echo get_class($t), ' ', $t, ' ', (int) $t->allowsNull(), "\n";
const MY_K = 1; function mine($a, $b = MY_K) {} echo new ReflectionFunction('mine') instanceof ReflectionFunction ? (new ReflectionFunction('mine'))->getParameters()[1] : '', "\n";
