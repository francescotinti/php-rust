# S-195 — falliti del corpus Zend per famiglia di sintomo e per firma della prima divergenza

Generato con assistenza AI (Claude Fable 5.2).

Fonte: uscita del runner sul corpus Zend (5305 test: 3619 pass, 843 fail, 843 skip). Rigenerabile: `wp195-harness/s195-famiglie.py <uscita del runner> [etichette]`.
La famiglia è MECCANICA (prima riga attesa `-` / nostra `+`); dentro ogni famiglia i test sono raggruppati per firma
normalizzata (percorsi, numeri, nomi di variabile e stringhe mascherati). La colonna «causa» viene dal file di etichette:
è DEDOTTA dalla firma (ipotesi, non ancora verificata leggendo i test); vuota = non ancora analizzato.

## Famiglie (843 falliti)

| Famiglia | Test | Firme distinte | Firme con ≥2 test | Test in firme singole |
|---|---:|---:|---:|---:|
| valore/ordine diverso | 291 | 174 | 25 | 149 |
| nostro Fatal/errore dove Zend prosegue | 107 | 72 | 13 | 59 |
| uscita mancante o troncata | 75 | 57 | 7 | 50 |
| traccia dello stack diversa | 63 | 58 | 5 | 53 |
| forma del dump (id oggetto, chiavi, ricorsione) | 51 | 30 | 7 | 23 |
| nostro diagnostico in più | 49 | 28 | 6 | 22 |
| errore a run-time atteso, non lanciato | 47 | 38 | 5 | 33 |
| Warning atteso, non emesso | 38 | 29 | 6 | 23 |
| errore non catturato con testo diverso | 33 | 32 | 1 | 31 |
| Deprecated atteso, non emesso | 33 | 24 | 5 | 19 |
| Fatal di compilazione con testo diverso | 22 | 20 | 1 | 19 |
| diagnostico con testo/riga diversi | 20 | 19 | 1 | 18 |
| Fatal di compilazione atteso, non emesso | 8 | 6 | 2 | 4 |
| Notice atteso, non emesso | 6 | 4 | 2 | 2 |

## valore/ordine diverso (291)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 27 | `int(N)  ⇒  int(N)` | (firma generica: valori diversi — cause miste, da leggere test per test) | ErrorException_construct.phpt · arrow_functions/006.phpt · assert/expect_012.phpt · bug52614.phpt |
| 21 | `string(N) "…"  ⇒  string(N) "…"` | (firma generica: valori diversi — cause miste, da leggere test per test) | attributes/constants/constant_redefined_change.phpt · backtrace/bug69180-backtrace.phpt · bug76383.phpt · class_alias/bug62343.phpt |
| 16 | `bool(true)  ⇒  bool(false)` | (firma generica: valori diversi — cause miste, da leggere test per test) | closures/bug77627.phpt · closures/closure_016.phpt · closures/closure_020.phpt · constants/bug42820.phpt |
| 10 | `C::__destruct  ⇒  N` | fiber: distruzione dei fiber sospesi allo spegnimento e forma/numero dei loro oggetti | fibers/gh10340-003.phpt · fibers/gh9735-001.phpt · fibers/gh9735-002.phpt · fibers/gh9735-003.phpt |
| 8 | `  ⇒  Failures:` | matrice degli offset (`offsets/*_container_offset_behaviour`): il test conta i propri fallimenti — da leggere il primo | offsets/ArrayAccess_container_offset_behaviour.phpt · offsets/ArrayObject_container_offset_behaviour.phpt · offsets/array_container_offset_behaviour.phpt · offsets/false_container_offset_behaviour.phpt |
| 7 | `array(N) {  ⇒  array(N) {` | (firma generica: valori diversi — cause miste, da leggere test per test) | attributes/constants/constant_redefined_addition.phpt · bug73156.phpt · ctor_promotion/ctor_promotion_by_ref.phpt · enum/name-property.phpt |
| 6 | `int(N)  ⇒  string(N) "…"` | (firma generica: valori diversi — cause miste, da leggere test per test) | magic_methods/bug75420.1.phpt · magic_methods/bug75420.2.phpt · type_coercion/settype/settype_int_nan_with_error_handler3.phpt · type_declarations/typed_properties_064.phpt |
| 4 | `N  ⇒  N` | (firma generica: valori diversi — cause miste, da leggere test per test) | exit/bug60978.phpt · foreach/foreach_015.phpt · foreach/foreach_017.phpt · traits/language013.phpt |
| 4 | `bool(false)  ⇒  bool(true)` | (firma generica: valori diversi — cause miste, da leggere test per test) | bug27304.phpt · bug69315.phpt · method_exists_002.phpt · property_hooks/cpp.phpt |
| 4 | `string(N) "…"  ⇒  int(N)` | (firma generica: valori diversi — cause miste, da leggere test per test) | assign_typed_ref_result.phpt · bug70117.phpt · return_types/return_reference_separation.phpt · static_variables/static_variables_recursive.phpt |
| 3 | `Cannot indirectly modify readonly property Foo::$v  ⇒  int(N)` | enum: proprietà `name`/`value` per riferimento devono lanciare | enum/no-pass-properties-by-ref.phpt · enum/no-return-properties-by-ref.phpt · enum/no-write-properties-through-references.phpt |
| 3 | `Exit status is: N  ⇒  Exit status is: N` | stato d'uscita di `exit` nelle forme con argomenti nominati/valori | exit/exit_named_arg.phpt · exit/exit_statements.phpt · exit/exit_values.phpt |
| 3 | `array(N) {  ⇒  NULL` | (firma generica: valori diversi — cause miste, da leggere test per test) | closures/closure_const_expr/static_variable.phpt · coalesce/assign_coalesce_008.phpt · type_coercion/settype/settype_array_nan_with_error_handler.phpt |
| 3 | `int(N)  ⇒  NULL` | (firma generica: valori diversi — cause miste, da leggere test per test) | gh13178_4.phpt · try/bug72215_3.phpt · type_coercion/settype/settype_int_nan_with_error_handler.phpt |
| 3 | `string(N) "…"  ⇒  bool(false)` | (firma generica: valori diversi — cause miste, da leggere test per test) | bug46811.phpt · exceptions/exception_025.phpt · frameless_jmp_004.phpt |
| 2 | `Cannot decrement a reference held by property class@anonymous::$v of type int past its minimal value  ⇒  double` |  | type_declarations/typed_properties_062.phpt · type_declarations/typed_properties_063.phpt |
| 2 | `Cannot use temporary expression in write context  ⇒  byRef(): Argument #N ($v) could not be passed by reference` | temporaneo in contesto di scrittura per riferimento: Error (di compilazione o run-time) non modellato | gh12102_1.phpt · gh12102_3.phpt |
| 2 | `Foo::__toString(): Return value must be of type string, none returned  ⇒  var_dump() expects at least N argument, N given` |  | gh418106144.phpt · oss_fuzz_434346548.phpt |
| 2 | `N: Start destruct  ⇒  Shutdown` | fiber: distruzione dei fiber sospesi allo spegnimento e forma/numero dei loro oggetti | fibers/destructors_001.phpt · fibers/destructors_004.phpt |
| 2 | `NULL  ⇒  array(N) {` | (firma generica: valori diversi — cause miste, da leggere test per test) | bug79784.phpt · objects/objects_034.phpt |
| 2 | `Next Exception in F  ⇒  thrown in /Volumes/Extreme ProF` |  | ex_func_null_during_property_write.phpt · generators/gh14387.phpt |
| 2 | `Trait [ <user> trait DemoTrait ] {  ⇒  Class [ <internal> trait DemoTrait ] {` |  | attributes/delayed_target_validation/validator_AllowDynamicProperties.phpt · attributes/delayed_target_validation/validator_Attribute.phpt |
| 2 | `string(N) "…"  ⇒  NULL` | (firma generica: valori diversi — cause miste, da leggere test per test) | gh19280.phpt · type_coercion/settype/settype_string_nan_with_error_handler.phpt |
| 2 | `string(N) "…"  ⇒  array(N) {` | (firma generica: valori diversi — cause miste, da leggere test per test) | type_coercion/settype/settype_string_nan_with_error_handler3.phpt · type_declarations/typed_properties_083.phpt |
| 2 | `thrown in Unknown on line N  ⇒  thrown in  on line N` | file «Unknown» nel Fatal di un'eccezione lanciata allo spegnimento | exceptions/bug50005.phpt · exceptions/bug64821.3.phpt |

Firme singole (149): arg_unpack/non_integer_keys.phpt · array_literal_next_element_error.phpt · array_unpack/classes.phpt · assert/bug71922.phpt · assert/disable_assert_function.phpt · asymmetric_visibility/static_props.phpt · attributes/012_ast_export.phpt · attributes/delayed_target_validation/has_runtime_errors.phpt · attributes/delayed_target_validation/validator_Deprecated.phpt · attributes/deprecated/functions/throwing_error_handler_001.phpt · backtrace/debug_backtrace_with_include_and_this.phpt · bug44660.phpt · bug68797.phpt · bug70804.phpt · bug71336.phpt · bug78182.phpt · clone/clone_with_010.phpt · closures/closure_059.phpt · closures/closure_compare.phpt · closures/closure_const_expr/attributes_ast_printing.phpt · closures/closure_instantiate.phpt · coalesce/assign_coalesce_002.phpt · coalesce/assign_coalesce_003.phpt · constants/bug51791.phpt · constants/dir-constant-eval.phpt · constants/dynamic_class_const_fetch.phpt · constexpr/new_self_parent.phpt · dynamic_call/dynamic_call_006.phpt · dynamic_call/dynamic_call_freeing.phpt · dynamic_call/dynamic_fully_qualified_call.phpt · enum/ast-dumper.phpt · enum/backed-duplicate-int.phpt · enum/backed-duplicate-string.phpt · enum/backed-mismatch.phpt · enum/no-clone.phpt · enum/no-write-properties-through-foreach-reference.phpt · enum/serialize.phpt · enum/spl-object-storage.phpt · errmsg/errmsg_020.phpt · eval_constant_resolution.phpt · exceptions/bug47771.phpt · exceptions/bug73350.phpt · exceptions/exception_026.phpt · falsetoarray_002.phpt · falsetoarray_003.phpt · fe_fetch_dtor_exception.phpt · fibers/destructors_005.phpt · fibers/destructors_006.phpt · fibers/fatal-error-with-multiple-fibers.phpt · fibers/gh10496-001.phpt · first_class_callable/constexpr/attributes_ast_printing.phpt · first_class_callable/first_class_callable_errors.phpt · foreach/foreach_reference.phpt · func_get_arg_basic.phpt · generators/bug71980.phpt · generators/bug74954.phpt · generators/dynamic_properties.phpt · generators/generator_method_by_ref.phpt · generators/get_return_and_finally.phpt · generators/get_return_errors.phpt · generators/gh11028_1.phpt · generators/gh15275-006.phpt · generators/gh15866.phpt · generators/mutli_yield_from_with_exception.phpt · generators/yield_from_force_closed.phpt · generators/yield_from_non_iterable.phpt · generators/yield_from_throw_with_throwing_exception.phpt · get_class_methods/bug64239_1.phpt · gh18736.phpt · gh19304.phpt · grammar/semi_reserved_006.phpt · grammar/semi_reserved_008.phpt · grammar/semi_reserved_009.phpt · grammar/semi_reserved_010.phpt · inheritance/bug43200.phpt · invalid_parent_const_ref_leak.phpt · lazy_objects/gh15999_001.phpt · lazy_objects/skipLazyInitialization.phpt · lsb/lsb_022.phpt · magic_methods/bug29368_3.phpt · magic_methods/bug61025.phpt · match/028.phpt · match/043.phpt · match/048.phpt · match/049.phpt · match/unmatched_enum.phpt · methods-on-non-objects-usort.phpt · multibyte/multibyte_encoding_002.phpt · multibyte/multibyte_encoding_003.phpt · named_params/cannot_pass_by_ref.phpt · named_params/gh17216.phpt · named_params/references.phpt · numeric_strings/invalid_numeric_strings_must_generate_warning.phpt · offsets/array_offset_002.phpt · operator_unsupported_types.phpt · pipe_operator/call_by_ref.phpt · pipe_operator/call_prefer_by_ref.phpt · pipe_operator/oss_fuzz_427814452.phpt · property_exists_basic.phpt · property_hooks/cache.phpt · property_hooks/final_prop_promoted_ast.phpt · property_hooks/get_type_check.phpt · property_hooks/gh17101.phpt · property_hooks/gh17376.phpt · property_hooks/gh18000.phpt · property_hooks/gh20270.phpt · property_hooks/parent_get_in_class_with_no_parent.phpt · property_hooks/parent_wrong_property_info.phpt · property_hooks/private_override.phpt · property_hooks/set.phpt · property_hooks/traits.phpt · readonly_props/readonly_modification.phpt · str_offset_006.phpt · string_offset_as_object.phpt · string_to_number_comparison.phpt · temporary_cleaning/temporary_cleaning_013.phpt · this-reserved/this_in_extract.phpt · traits/gh14009_001.phpt · traits/gh14009_005.phpt · try/catch_novar_2.phpt · try/try_finally_023.phpt · type_coercion/float_to_int/non-rep-float-as-int-extra3.phpt · type_coercion/settype/settype_array_nan_with_error_handler3.phpt · type_coercion/settype/settype_bool_nan_with_error_handler.phpt · type_coercion/settype/settype_bool_nan_with_error_handler3.phpt · type_coercion/settype/settype_null_nan_with_error_handler.phpt · type_coercion/settype/settype_null_nan_with_error_handler3.phpt · type_coercion/settype/settype_resource.phpt · type_declarations/dnf_types/gh9516.phpt · type_declarations/intersection_types/implicit_nullable_intersection_type_error.phpt · type_declarations/literal_types/false_no_coercion.phpt · type_declarations/literal_types/false_no_coercion_on_overload.phpt · type_declarations/literal_types/true_no_coercion.phpt · type_declarations/literal_types/true_no_coercion_on_overload.phpt · type_declarations/scalar_constant_defaults.phpt · type_declarations/scalar_strict_basic.phpt · type_declarations/typed_class_constants_ast_print.phpt · type_declarations/typed_class_constants_type_error11.phpt · type_declarations/typed_class_constants_type_error2.phpt · type_declarations/typed_properties_019.phpt · type_declarations/typed_properties_058.phpt · type_declarations/typed_properties_065.phpt · type_declarations/typed_properties_074.phpt · type_declarations/typed_properties_108.phpt · type_declarations/union_types/legal_default_values.phpt · type_declarations/union_types/type_checking_strict.phpt · type_declarations/union_types/type_checking_weak.phpt · undefined_multidimensional_array.phpt · weakrefs/weakmap_error_conditions.phpt

## nostro Fatal/errore dove Zend prosegue (107)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 9 | `Fatal error: Uncaught Error: Class "…" not found in /Volumes/Extreme ProF` | classe non trovata dove Zend la risolve (autoload/ordine di dichiarazione) — gruppo eterogeneo, da leggere | bug21478.phpt · bug41026.phpt · bug72767.phpt · bug78406.phpt |
| 7 | `Fatal error: Uncaught AssertionError: assert(false) in /Volumes/Extreme ProF` | `assert()` con `zend.assertions`/`assert.exception` da INI del test non rispettati | assert/expect_008.phpt · assert/expect_013.phpt · assert/expect_014.phpt · assert/expect_016.phpt |
| 6 | `Fatal error: Uncaught Error: Closure::fromCallable(): Argument #N ($v) is not callable in /Volumes/Extreme Pro` | callable di prima classe in espressioni costanti / su metodi non ancora risolvibili | attributes/deprecated/functions/gh17866.phpt · closures/bug78689.phpt · first_class_callable/constexpr/autoload.phpt · first_class_callable/constexpr/error_static_call_trait_method_001.phpt |
| 6 | `Fatal error: Uncaught Error: Undefined constant "…" in /Volumes/Extreme ProF` | costante non definita dove Zend la risolve — da leggere | assert/gh16293_001.phpt · assert/gh16293_002.phpt · constants/bug46304.phpt · namespaces/bug47593.phpt |
| 4 | `Fatal error: Uncaught ValueError: settype(): Argument #N ($v) must be a valid type in /Volumes/Extreme ProF` | settype()/coercizioni di NAN: avviso «unexpected NAN value was coerced to T» non modellato e settype("object") rifiutato | type_coercion/settype/settype_object.phpt · type_coercion/settype/settype_object_nan_with_error_handler.phpt · type_coercion/settype/settype_object_nan_with_error_handler2.phpt · type_coercion/settype/settype_object_nan_with_error_handler3.phpt |
| 2 | `Fatal error: Cannot use [] for reading in /Volumes/Extreme ProF` | `$a[]` in lettura dentro un argomento: rifiuto in compilazione dove Zend decide a run-time | ArrayAccess/ArrayAccess_indirect_append.phpt · func_arg_fetch_optimization.phpt |
| 2 | `Fatal error: The "…" expression can only be used inside a function in /Volumes/Extreme ProF` | `yield` dentro un hook di proprietà rifiutato | property_hooks/generator_hook.phpt · property_hooks/generator_hook_002.phpt |
| 2 | `Fatal error: Uncaught Error: Call to a member function getAttributes() on null in /Volumes/Extreme ProF` | Reflection: metodi/forme mancanti | attributes/delayed_target_validation/validator_NoDiscard.phpt · property_hooks/attributes.phpt |
| 2 | `Fatal error: Uncaught Error: Cannot access protected property CN::$v in /Volumes/Extreme ProF` |  | gh19044.phpt · property_hooks/gh19044-8.phpt |
| 2 | `Fatal error: Uncaught Error: Cannot use a scalar value as an array in /Volumes/Extreme ProF` |  | bug78598.phpt · list/list_reference_008.phpt |
| 2 | `Fatal error: Uncaught Error: Interface "…" not found in /Volumes/Extreme ProF` |  | namespaces/ns_054.phpt · namespaces/ns_056.phpt |
| 2 | `Fatal error: Uncaught Error: Object of class ReflectionAttribute could not be converted to string in /Volumes/` | Reflection: metodi/forme mancanti | closures/closure_const_expr/attributes_ast_printing_runtime.phpt · first_class_callable/constexpr/attributes_ast_printing_runtime.phpt |
| 2 | `Fatal error: Uncaught TypeError: Cannot access offset of type resource on array in /Volumes/Extreme ProF` |  | const_array_with_resource_key.phpt · resource_key.phpt |

Firme singole (59): assign_dim_obj_null_return.phpt · attributes/011_inheritance.phpt · attributes/013_class_scope.phpt · attributes/020_userland_attribute_validation.phpt · bug26229.phpt · bug34064.phpt · bug39944.phpt · bug71266.phpt · bug72038.phpt · bug75218.phpt · by_ref_optimization.phpt · call_user_functions/bug32290.phpt · call_user_functions/bug66719.phpt · call_user_functions/call_user_func_001.phpt · call_user_functions/call_user_func_009.phpt · callable_self_parent_static_deprecation.phpt · clone/ast.phpt · closures/bug69802_2.phpt · closures/closure_get_current.phpt · constants/dynamic_class_const_fetch_cache_slot.phpt · constants/gh18850.phpt · constants/halt_compiler/halt_compiler2.phpt · constexpr/gh10014.phpt · declare/gh18033_1.phpt · dynamic_call/bug48770.phpt · dynamic_call/bug48770_2.phpt · dynamic_call/bug48770_3.phpt · dynamic_call/dynamic_call_007.phpt · enum/backed-tryFrom-casing.phpt · enum/empty-from.phpt · enum/value-property-type.phpt · exceptions/bug73338.phpt · exceptions/exception_during_by_reference_magic_get.phpt · exceptions/gh10695_5.phpt · exceptions/gh16188.phpt · generators/errors/serialize_unserialize_error.phpt · generators/yield_from_deep_recursion.phpt · gh12102_2.phpt · gh8548.phpt · iap_on_object_deprecated.phpt · in-de-crement/oss_fuzz_63802.phpt · indirect_reference_this.phpt · lazy_objects/gh20657-002.phpt · list/bug73663.phpt · magic_methods/overloaded_prop_assign_op_refs.phpt · named_params/basic.phpt · nullsafe_operator/001.phpt · nullsafe_operator/027.phpt · offset_assign.phpt · property_hooks/array_access.phpt · property_hooks/ast_printing.phpt · register_shutdown_function_refcount.phpt · str_offset_007.phpt · traits/bug63911.phpt · traits/bug76773.phpt · traits/constant_020.phpt · traits/constant_021.phpt · try/bug73337.phpt · try/try_finally_022.phpt

## uscita mancante o troncata (75)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 7 | `int(N)` | (firma generica: valori diversi — cause miste, da leggere test per test) | array_splice_empty_ht_iter_removal.phpt · bug76901.phpt · generators/gh8289.phpt · gh13178_1.phpt |
| 6 | `string(N) "…"` | (firma generica: valori diversi — cause miste, da leggere test per test) | bug70089.phpt · constants/gh10709.phpt · foreach/foreach_018.phpt · gh10634.phpt |
| 4 | `` | (firma generica: valori diversi — cause miste, da leggere test per test) | closures/closure_034.phpt · closures/closure_035.phpt · foreach/foreach_016.phpt · lazy_objects/gh20873.phpt |
| 2 | `Fiber stack size is too small, it needs to be at least N bytes` | fiber: distruzione dei fiber sospesi allo spegnimento e forma/numero dei loro oggetti | fibers/gh10249.phpt · fibers/gh20483.phpt |
| 2 | `The float N.NE+N is not representable as an int, cast occurred` | avviso «float non rappresentabile come int, cast occurred» non emesso | type_coercion/float_to_int/non-rep-float-as-int-extra2.phpt · type_coercion/float_to_int/non-rep-float-as-int-extra4.phpt |
| 2 | `foo(): Return value must be of type mixed, none returned` | `return;` in funzione `: mixed`: errore non emesso | type_declarations/mixed/validation/mixed_return_strict_error.phpt · type_declarations/mixed/validation/mixed_return_weak_error.phpt |
| 2 | `object(X)#N (N) {` | varianza con autoload: ordine di caricamento delle classi durante il controllo di ereditarietà | type_declarations/variance/class_order_autoload3.phpt · type_declarations/variance/class_order_autoload5.phpt |

Firme singole (50): ArrayAccess/bug71731.phpt · array_merge_recursive_next_key_overflow.phpt · array_unpack/non_integer_keys.phpt · bug61767.phpt · bug75252.phpt · dynamic_call/bug54910.phpt · dynamic_call/dynamic_call_008.phpt · dynamic_call/dynamic_call_non_static.phpt · dynamic_prop_deprecation_002.phpt · exceptions/exception_during_variance_autoload.phpt · exceptions/gh10695_6.phpt · generators/bug69740.phpt · generators/exception_during_shutdown.phpt · generators/finally/run_on_dtor.phpt · gh10169.phpt · gh19053.phpt · gh19613.phpt · illegal_offset_unset_isset_empty.phpt · lazy_objects/oss_fuzz_71407.phpt · magic_methods/bug26166.phpt · magic_methods/bug71359.phpt · new_args_without_ctor.phpt · nullsafe_operator/016.phpt · nullsafe_operator/026.phpt · prop_const_expr/non_enums_rhs.phpt · property_hooks/gh16185_002.phpt · property_hooks/gh20479.phpt · property_hooks/set_value_parameter_type_variance_004.phpt · readonly_classes/readonly_class_unserialize_error.phpt · readonly_props/by_ref_foreach.phpt · readonly_props/gh7942.phpt · recursive_array_comparison.phpt · return_types/never_disallowed5.phpt · throw/leaks.phpt · traits/bug65419.phpt · try/bug71604_2.phpt · type_declarations/dnf_types/dnf_2_intersection.phpt · type_declarations/intersection_types/assigning_intersection_types.phpt · type_declarations/intersection_types/typed_reference.phpt · type_declarations/scalar_basic.phpt · type_declarations/typed_class_constants_diamond_error1.phpt · type_declarations/typed_properties_110.phpt · type_declarations/typed_properties_111.phpt · type_declarations/typed_properties_112.phpt · type_declarations/typed_properties_magic_set.phpt · type_declarations/union_types/anonymous_class.phpt · type_declarations/union_types/incdec_prop.phpt · type_declarations/variance/class_order_autoload2.phpt · type_declarations/variance/class_order_autoload4.phpt · type_declarations/variance/class_order_autoload6.phpt

## traccia dello stack diversa (63)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 2 | `#N F: Closure->{closure:F}()  ⇒  #N /Volumes/Extreme ProF: B->{closure:A::getIncrementor():N}()` |  | closures/closure_038.phpt · closures/closure_039.phpt |
| 2 | `#N F: bar->test()  ⇒  #N /Volumes/Extreme ProF: bar::__callstatic('y', Array)` |  | gh_21699.phpt · gh_21699_static.phpt |
| 2 | `#N F: function_declared_in_weak_mode(N.N)  ⇒  #N /Volumes/Extreme ProF: function_declared_in_weak_mode(N)` | traccia: l'argomento mostrato è quello già convertito (Zend mostra l'originale) | type_declarations/strict_call_weak.phpt · type_declarations/strict_call_weak_explicit.phpt |
| 2 | `#N F: takes_int(N.N)  ⇒  #N /Volumes/Extreme ProF: takes_int(N)` | traccia: l'argomento mostrato è quello già convertito (Zend mostra l'originale) | type_declarations/explicit_weak_include_strict.phpt · type_declarations/weak_include_strict.phpt |
| 2 | `#N Fexpect_N.php(N): One->__construct()  ⇒  #N /Volumes/Extreme ProF: Two->__construct()` |  | assert/expect_010.phpt · assert/expect_011.phpt |

Firme singole (53): access_modifiers/access_modifiers_010.phpt · attributes/031_backtrace.phpt · attributes/deprecated/type_validation_002.phpt · attributes/deprecated/type_validation_003.phpt · attributes/deprecated/type_validation_004.phpt · attributes/nodiscard/type_validation_002.phpt · attributes/nodiscard/type_validation_003.phpt · attributes/nodiscard/type_validation_004.phpt · backtrace/debug_backtrace_options.phpt · backtrace/debug_print_backtrace_limit.phpt · bug60909_1.phpt · bug72101.phpt · bug74164.phpt · closures/closure_064.phpt · enum/enum_in_stack_trace.phpt · enum/update-class-constant-failure.phpt · exception_ignore_args.phpt · exceptions/bug31102.phpt · exceptions/bug53511.phpt · exceptions/bug61362.phpt · exceptions/exception_018.phpt · exceptions/exception_020.phpt · exceptions/exception_021.phpt · exceptions/exception_023.phpt · exceptions/exception_024.phpt · fibers/oss-fuzz-471533782-001.phpt · fibers/oss-fuzz-471533782-002.phpt · fibers/suspend-in-force-close-fiber-after-shutdown.phpt · fibers/suspend-in-force-close-fiber.phpt · fibers/suspend-outside-fiber.phpt · fibers/throw-during-fiber-destruct.phpt · first_class_callable/constexpr/property_initializer_scope_002.phpt · function_arguments/sensitive_parameter_eval_call.phpt · function_arguments/sensitive_parameter_value_serialize.phpt · generators/backtrace_multi_yield_from.phpt · gh16799.phpt · gh20183_002.phpt · gh_21699_parent.phpt · inheritance/bug29674.phpt · line_numbers/gh8810_1.phpt · line_numbers/gh8810_2.phpt · line_numbers/gh8810_4.phpt · line_numbers/gh8810_6.phpt · line_numbers/gh8810_7.phpt · magic_methods/bug38461.phpt · magic_methods/bug78973.phpt · serialize/bug69761.phpt · temporary_cleaning/temporary_cleaning_017.phpt · type_declarations/static_type_trait.phpt · type_declarations/typed_properties_022.phpt · use_unlinked_class.phpt · weakrefs/gh17442_1.phpt · weakrefs/gh17442_2.phpt

## forma del dump (id oggetto, chiavi, ricorsione) (51)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 8 | `NULL  ⇒  object(Test)#N (N) {` | gh10168: il valore assegnato deve morire durante l'assegnazione (distruttore che riscrive la destinazione) | gh10168/assign_prop_ref.phpt · gh10168/assign_prop_ref_with_prop_ref.phpt · gh10168/assign_ref.phpt · gh10168/assign_ref_with_prop_ref.phpt |
| 5 | `object(Fiber)#N (N) {  ⇒  object(Fiber)#N (N) {` | fiber: distruzione dei fiber sospesi allo spegnimento e forma/numero dei loro oggetti | fibers/fiber-get-current.phpt · generators/gh15330-003.phpt · generators/gh15330-004.phpt · generators/gh15330-005.phpt |
| 4 | `object(X)#N (N) {  ⇒  object(B)#N (N) {` | varianza con autoload: ordine di caricamento delle classi durante il controllo di ereditarietà | type_declarations/variance/class_order_autoload_error4.phpt · type_declarations/variance/class_order_autoload_error5.phpt · type_declarations/variance/class_order_autoload_error6.phpt · type_declarations/variance/class_order_autoload_error8.phpt |
| 4 | `object(stdClass)#N (N) {  ⇒  object(stdClass)#N (N) {` | (firma generica: valori diversi — cause miste, da leggere test per test) | bug78644.phpt · static_variables/static_variable_in_private_trait_method.phpt · weakrefs/weakmap_iteration.phpt · weakrefs/weakmap_weakness.phpt |
| 3 | `["…":"…":private]=>  ⇒  ["…":"…":private]=>` | (firma generica: valori diversi — cause miste, da leggere test per test) | bug73816.phpt · return_types/inheritance009.phpt · throwing_overloaded_compound_assign_op.phpt |
| 2 | `Cannot assign stdClass to class constant A::CONSTN of type stdClass&Stringable  ⇒  object(stdClass)#N (N) {` |  | type_declarations/typed_class_constants_type_error7.phpt · type_declarations/typed_class_constants_type_error8.phpt |
| 2 | `object(B)#N (N) {  ⇒  object(B)#N (N) {` | (firma generica: valori diversi — cause miste, da leggere test per test) | constants/gh10709_2.phpt · constants/gh10709_3.phpt |

Firme singole (23): constexpr/constant_expressions_cast.phpt · constexpr/new.phpt · debug_info/debug_info.phpt · disable_classes_warning.phpt · dynamic_call/bug77877.phpt · dynamic_call/dynamic_call_005.phpt · enum/gh8176.phpt · generators/generator_closure_collection.phpt · list/list_reference_006.phpt · list/list_reference_007.phpt · magic_methods/bug75420.5.phpt · readonly_props/readonly_containing_object.phpt · type_declarations/dnf_types/dnf_intersection_and_null.phpt · type_declarations/dnf_types/dnf_intersection_and_single.phpt · type_declarations/intersection_types/missing_interface_intersection_type.phpt · type_declarations/intersection_types/parameter.phpt · type_declarations/iterable/iterable_001.phpt · type_declarations/typed_class_constants_type_error3.phpt · type_declarations/typed_class_constants_type_error9.phpt · type_declarations/typed_properties_107.phpt · type_declarations/variance/class_order_autoload_error9.phpt · unset/unset_prop_recursion.phpt · zend_operators.phpt

## nostro diagnostico in più (49)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 11 | `Warning: Undefined variable $v in /Volumes/Extreme ProF` | avviso «Undefined variable» in più — gruppo eterogeneo (by-ref opzionali, arrow fn, residuo (s) di `$$n`) | add_optional_by_ref_arg.phpt · arrow_functions/005.phpt · assign_dim_ref_free.phpt · bug71300.phpt |
| 5 | `Notice: Only variable references should be returned by reference in /Volumes/Extreme ProF` | Notice in più sul ritorno per riferimento (`return f();` / espressione da funzione `&`): Zend non avvisa in queste forme | bug75573.phpt · dereference/dereference_012.phpt · gc/bug65372.phpt · generators/get_return.phpt |
| 5 | `Warning: Undefined array key N in /Volumes/Extreme ProF` | attributi: `getAttributes()[N]` vuoto (attributi non riportati in queste posizioni) | attributes/017_closure_scope.phpt · autoload/bug78868.phpt · enum/case-attributes.phpt · list/list_keyed_evaluation_order_3.phpt |
| 2 | `Warning: Object of class test could not be converted to string in /Volumes/Extreme ProF` | conversione a stringa di oggetto: Warning nostro dove Zend lancia Error | bug60825.phpt · type_coercion/settype/settype_string.phpt |
| 2 | `Warning: Undefined property: B::$v in /Volumes/Extreme ProF` | hook di proprietà: valore di default/ereditato non inizializzato | property_hooks/no_default_value_untyped_002.phpt · property_hooks/override_plain_set.phpt |
| 2 | `Warning: Undefined property: C::$v in /Volumes/Extreme ProF` | hook di proprietà: valore di default/ereditato non inizializzato | property_hooks/default_value_inheritance.phpt · property_hooks/parent_get_plain_untyped_uninitialized.phpt |

Firme singole (22): assign_ref_error_var_handling.phpt · bug39542.phpt · bug70083.phpt · enum/unserialize.phpt · exception_stream_wrapper.phpt · exceptions/exception_during_include_stat.phpt · exceptions/exception_from_toString.phpt · exceptions/gh10695_7.phpt · generators/yield_ref_function_call_by_reference.phpt · get_defined_vars.phpt · gh17162.phpt · gh8548_2.phpt · list/list_keyed_non_literals.phpt · magic_methods/bug30889.phpt · magic_methods/bug36214.phpt · magic_methods/bug39449.phpt · magic_methods/bug50394.phpt · magic_methods/bug70223.phpt · offset_string.phpt · traits/bug76773-deprecated.phpt · traits/get_declared_traits_004.phpt · weakrefs/weakmap_basic_map_behavior.phpt

## errore a run-time atteso, non lanciato (47)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 4 | `Fatal error: Uncaught Error: Cannot access property starting with "…" in F` | nome di proprietà che inizia con NUL: Error non lanciato | bug29015.phpt · magic_methods/bug52484.phpt · magic_methods/bug52484_2.phpt · magic_methods/bug52484_3.phpt |
| 4 | `Fatal error: Uncaught Error: Fetching properties on non-enums in constant expressions is not allowed in F` | espressioni costanti: `->` su non-enum deve lanciare | prop_const_expr/non_enums.phpt · prop_const_expr/non_enums_catchable.phpt · prop_const_expr/non_enums_cost.phpt · prop_const_expr/non_enums_nullsafe.phpt |
| 2 | `Fatal error: Uncaught Error: Cannot use temporary expression in write context in F` | temporaneo in contesto di scrittura per riferimento: Error (di compilazione o run-time) non modellato | varSyntax/tempDimFetchByRefError.phpt · varSyntax/tempPropFetchByRefError.phpt |
| 2 | `Fatal error: Uncaught Error: Class "…" not found in FghN_N_definition.inc:N` |  | constexpr/gh7771_1.phpt · constexpr/gh7771_2.phpt |
| 2 | `Fatal error: Uncaught Error: Object of class B could not be converted to string in F` | espressioni costanti: `->` su non-enum deve lanciare | prop_const_expr/rhs_object.phpt · prop_const_expr/rhs_object_nullsafe.phpt |

Firme singole (33): array_multisort_exception.phpt · array_unpack/gh9769.phpt · array_unpack/undef_var.phpt · attributes/deprecated/functions/deprecated_handler_002.phpt · attributes/deprecated/traits/throwing_error_handler.phpt · bug47572.phpt · bug71221.phpt · bug79790.phpt · closures/closure_019.phpt · constexpr/gh10356.phpt · enum/offsetGet-in-const-expr.phpt · fibers/get-return-after-throwing.phpt · fibers/gh9916-009.phpt · first_class_callable/constexpr/error_magic_callStatic.phpt · generators/gh11028_2.phpt · generators/yield_from_aborted_generator_with_children.phpt · inheritance/bug78344.phpt · inheritance/gh15907.phpt · line_numbers/gh8821.phpt · magic_methods/bug38624.phpt · magic_methods/bug48248.phpt · magic_methods/call_static_006.phpt · match/027.phpt · objects/objects_025.phpt · oss_fuzz_438780145.phpt · return_types/010.phpt · return_types/never_disallowed3.phpt · serialize/bug70121.phpt · type_declarations/typed_properties_030.phpt · type_declarations/typed_properties_040.phpt · type_declarations/variance/loading_exception1.phpt · type_declarations/variance/loading_exception2.phpt · unset/bug24773.phpt

## Warning atteso, non emesso (38)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 4 | `Warning: Unsupported encoding [N] in Fdeclare_N.php on line N` | `declare(encoding=…)`: avviso non emesso | declare/declare_001.phpt · declare/declare_002.phpt · declare/declare_003.phpt · declare/declare_004.phpt |
| 3 | `Warning: Resource ID#N used as offset, casting to integer (N) in F` | risorsa come chiave d'array: avviso + cast a intero (noi TypeError o silenzio) | list/list_keyed_conversions.phpt · offset_array.phpt · strict_001.phpt |
| 2 | `Warning: Constant __COMPILER_HALT_OFFSET__ already defined, this will be an error in PHP N in F` | `__halt_compiler`: costante `__COMPILER_HALT_OFFSET__` non modellata | constants/halt_compiler/bug53305.phpt · constants/halt_compiler/halt_compiler3.phpt |
| 2 | `Warning: Undefined variable $v in F` |  | magic_methods/bug76667.phpt · unset/unset_non_array.phpt |
| 2 | `Warning: ref(): Argument #N ($v) must be passed by reference, value given in F` | callback con parametro per riferimento chiamata per valore: avviso non emesso | bug72598.phpt · bug72598_2.phpt |
| 2 | `Warning: unexpected NAN value was coerced to string in F` | settype()/coercizioni di NAN: avviso «unexpected NAN value was coerced to T» non modellato e settype("object") rifiutato | type_coercion/float_to_int/union_int_string_type_arg.phpt · type_coercion/nan_to_other.phpt |

Firme singole (23): attributes/nodiscard/002.phpt · attributes/nodiscard/005.phpt · bug67856.phpt · bug79792.phpt · bug79979.phpt · class_properties_const.phpt · declare/bug69092.2.phpt · enum/unserialize-missing-colon.phpt · enum/unserialize-non-enum.phpt · exceptions/bug63762.phpt · exit/disabling_die.phpt · exit/disabling_exit.phpt · fibers/negative_stack_size.phpt · foreach/bug73792.phpt · frameless_bug_001.phpt · generators/errors/resume_running_generator_error_003.phpt · heredoc_nowdoc/warning_during_heredoc_scan_ahead.phpt · multibyte/multibyte_encoding_007.phpt · oct_overflow_char.phpt · offsets/array_offset.phpt · property_hooks/unserialize.phpt · traits/gh12854.phpt · type_declarations/confusable_type_warning.phpt

## errore non catturato con testo diverso (33)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 2 | `Fatal error: Uncaught Error: Cannot call abstract method Foo::bar() in F  ⇒  Fatal error: Uncaught Error: Call to undefined method Foo::bar() in /Volumes/Extreme ProF` | chiamata statica a metodo astratto: testo «Cannot call abstract method» | gh_17718_001.phpt · gh_17718_002.phpt |

Firme singole (31): assign_ref_to_overloaded_prop.phpt · attributes/030_strict_types.phpt · bug51827.phpt · bug75241.phpt · bug76534.phpt · bug80781.phpt · class_name/parent_class_name_without_parent.phpt · closures/closure_static_property_error.phpt · constants/bug41633_2.phpt · constants/bug41633_3.phpt · constants/bug74657.phpt · constexpr/constant_expressions_self_referencing_array.phpt · dynamic_call/bug63173.phpt · exception_with_by_ref_message.phpt · exceptions/exception_008.phpt · exceptions/exception_009.phpt · exceptions/exception_delayed_message.phpt · fibers/call-to-ctor-of-terminated-fiber.phpt · fibers/destructors_008.phpt · fibers/multiple-calls-to-ctor.phpt · fibers/start-arguments.phpt · fibers/throw-in-multiple-destroyed-fibers-after-shutdown.phpt · first_class_callable/constexpr/error_unknown_class.phpt · generators/errors/generator_instantiate_error.phpt · inheritance/bug70873.phpt · lazy_objects/gh20085.phpt · traits/bug60173.phpt · traits/constant_004.phpt · traits/constant_018.phpt · traits/error_007.phpt · type_declarations/scalar_constant_defaults_error.phpt

## Deprecated atteso, non emesso (33)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 4 | `Deprecated: Automatic conversion of false to array is deprecated in F` | Deprecated «Automatic conversion of false to array» non emesso su append/fetch annidati | indexing_001.phpt · offsets/appending_containers.phpt · offsets/appending_containers_in_fetch.phpt · offsets/reference_containers_appended.phpt |
| 3 | `Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, ` | Deprecated di ArrayIterator su oggetto come array (legato al residuo (w) della cura 123) | type_declarations/typed_properties_113.phpt · type_declarations/typed_properties_114.phpt · type_declarations/typed_properties_115.phpt |
| 3 | `Deprecated: Trait DemoTraitA used by DemoClass is deprecated in F` | `#[\Deprecated]` su trait: avviso all'uso non emesso | attributes/deprecated/traits/insteadof_unused_warnings.phpt · attributes/deprecated/traits/multiple_traits.phpt · attributes/deprecated/traits/with_conflicts.phpt |
| 2 | `Deprecated: Implicit conversion from float -N.N to int loses precision in F` | Deprecated «Implicit conversion from float» non emesso su offset di stringa/array in isset/empty | empty_str_offset.phpt · isset/isset_str_offset.phpt |
| 2 | `Deprecated: Implicit conversion from float N.N to int loses precision in F` | Deprecated «Implicit conversion from float» non emesso su offset di stringa/array in isset/empty | bug72347.phpt · isset/isset_array.phpt |

Firme singole (19): attributes/delayed_target_validation/with_Deprecated.phpt · attributes/delayed_target_validation/with_ReturnTypeWillChange.phpt · attributes/deprecated/functions/001.phpt · attributes/deprecated/functions/magic_call.phpt · attributes/deprecated/traits/basic.phpt · attributes/deprecated/traits/inheritance.phpt · attributes/deprecated/traits/trait_using_trait.phpt · bug48899-deprecated.phpt · gh15976/class-names.phpt · gh15976/enum-names.phpt · gh15976/interface-names.phpt · gh15976/trait-names.phpt · nullsafe_operator/013.phpt · tentative_type_early_binding.phpt · type_declarations/callable/callable_002.phpt · type_declarations/iterable/iterable_002.phpt · type_declarations/typed_properties_043.phpt · type_declarations/variance/internal_parent/incompatible_return_type.phpt · type_declarations/variance/internal_parent/missing_return_type.phpt

## Fatal di compilazione con testo diverso (22)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 3 | `Fatal error: Cannot redeclare class Foo (F) in F : eval()'d code on line N  ⇒  Fatal error: Cannot redeclare class Foo (previously declared in eval()'d code:N) in eval()'d code on line N` | testo di «Cannot redeclare class» dentro eval (forma del «previously declared») | backtrace/fatal_error_backtraces_001.phpt · backtrace/fatal_error_backtraces_002.phpt · backtrace/fatal_error_backtraces_003.phpt |

Firme singole (19): bug38779_1.phpt · bug69640.phpt · class_name/class_on_constant_evaluated_expression.phpt · first_class_callable/constexpr/error_dynamic_005.phpt · generators/errors/generator_extend_error.phpt · namespaces/ns_029.phpt · namespaces/ns_030.phpt · namespaces/ns_084.phpt · new_without_parentheses/new_without_ctor_arguments_parentheses_constant.phpt · oss_fuzz_59764.phpt · property_hooks/bug003.phpt · traits/bug61052.phpt · traits/bug62069.phpt · traits/error_008.phpt · traits/error_009.phpt · traits/error_010.phpt · traits/inheritance003.phpt · type_declarations/variance/infinite_recursion.phpt · typehints/bug62441.phpt

## diagnostico con testo/riga diversi (20)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 2 | `Warning: Undefined variable $v in F  ⇒  Warning: Undefined variable $v in /Volumes/Extreme ProF` | avviso «Undefined variable» in più — gruppo eterogeneo (by-ref opzionali, arrow fn, residuo (s) di `$$n`) | assign_dim_op_undef.phpt · gh10251.phpt |

Firme singole (18): attributes/deprecated/functions/deprecated_handler_001.phpt · bug30820.phpt · bug69732.phpt · bug76860.phpt · bug76860_2.phpt · dynamic_prop_deprecation.phpt · enum/unserialize-const.phpt · enum/unserialize-non-existent-case.phpt · gc/bug64960.phpt · gc/gc_043.phpt · lazy_objects/gh20875.phpt · objects/objects_001.phpt · output_started_at_eval.phpt · require_parse_exception.phpt · serialize/bug70253.phpt · strict_002.phpt · type_coercion/float_to_int/warning_float_does_not_fit_zend_long_arrays.phpt · undefined_variables_operations.phpt

## Fatal di compilazione atteso, non emesso (8)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 2 | `Fatal error: THelloN and THelloN define the same property ($v) in the composition of TraitsTest. However, the ` | trait: conflitto di costanti/proprietà nella composizione non diagnosticato in compilazione | traits/property003.phpt · traits/property004.phpt |
| 2 | `Fatal error: TraitsTest and THelloN define the same property ($v) in the composition of TraitsTest. However, t` | trait: conflitto di costanti/proprietà nella composizione non diagnosticato in compilazione | traits/bug60536_002.phpt · traits/property005.phpt |

Firme singole (4): gh15976/alias-names.phpt · inheritance/bug71428.3.phpt · lazy_objects/init_fatal.phpt · magic_methods/magic_methods_008.phpt

## Notice atteso, non emesso (6)

| Test | Firma | Causa | Esempi |
|---:|---|---|---|
| 2 | `Notice: Attempting to set reference to non referenceable value in F` | `[&$a] = …` su valore non referenziabile: Notice non emesso | list/list_reference_003.phpt · list/list_reference_005.phpt |
| 2 | `Notice: Only variable references should be returned by reference in F` |  | gh16515.phpt · return_by_ref_from_void_function.phpt |

Firme singole (2): inheritance/bug79862.phpt · magic_methods/bug32660.phpt
