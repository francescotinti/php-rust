<?php
#[DelayedTargetValidation] #[Attribute] trait T {}
#[DelayedTargetValidation] #[Attribute] interface I {}
#[DelayedTargetValidation] #[Attribute] abstract class A {}
#[DelayedTargetValidation] #[Attribute] enum E {}
#[DelayedTargetValidation] #[AllowDynamicProperties] readonly class R {}
#[DelayedTargetValidation] #[Deprecated] class D {}
#[DelayedTargetValidation] #[Deprecated] interface DI {}
#[Attribute] class Ok {}
foreach (['T','I','A','E','R','D','DI','Ok'] as $n) { $as = (new ReflectionClass($n))->getAttributes(); try { $as[count($as) - 1]->newInstance(); echo "$n ok\n"; } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
