<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

t(fn() => (new ReflectionFunction('sleep'))->getExtensionName());
t(fn() => (new ReflectionFunction('sort'))->getExtension()->getName());
function mine() {} t(fn() => (new ReflectionFunction('mine'))->getExtension());
t(fn() => (new ReflectionFunction('mine'))->getExtensionName());
class Mine {} t(fn() => (new ReflectionClass('Mine'))->getExtensionName()); t(fn() => (new ReflectionClass('Mine'))->getExtension());
t(fn() => (new ReflectionClass('ArrayObject'))->getExtensionName());
t(fn() => (new ReflectionClass('ReflectionClass'))->getExtension()->getName());
t(fn() => (new ReflectionConstant('PHP_VERSION'))->getExtensionName());
t(fn() => (new ReflectionConstant('JSON_ERROR_NONE'))->getExtension()->getName());
const CT = 5; t(fn() => (new ReflectionConstant('CT'))->getExtensionName()); t(fn() => (new ReflectionConstant('CT'))->getExtension());
t(fn() => (new ReflectionConstant('\\CT'))->getNamespaceName()); t(fn() => (new ReflectionConstant('\\CT'))->getShortName());
t(fn() => (new ReflectionExtension('ctype'))->getClassNames() === []);
t(fn() => (new ReflectionExtension('standard'))->getFunctions()['sleep']->getName());
t(fn() => (new ReflectionExtension('reflection'))->getClasses()['ReflectionException']->getName());
t(fn() => get_class((new ReflectionExtension('reflection'))->getClasses()['PropertyHookType']));
t(fn() => in_array('ReflectionNamedType', (new ReflectionExtension('Reflection'))->getClassNames(), true));
t(fn() => implode(',', array_keys((new ReflectionExtension('pdo_sqlite'))->getDependencies())) . '=' . implode(',', (new ReflectionExtension('pdo_sqlite'))->getDependencies()));
t(fn() => (new ReflectionExtension('ctype'))->getDependencies() === []);
