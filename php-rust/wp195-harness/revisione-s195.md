# Revisione S-195 (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 27 sonde in `/private/tmp/claude-501/rev195/`, oracle `/opt/homebrew/opt/php/bin/php` contro pin `a560bec78a5d4f5f`; controllo `c_*.php` = stessa sonda col nome di classe al posto di `self`; «prima» = `wp194-harness/out/phpr-orm-istr-PIN` (sha `6f4be83a`).

## 1. `self` su parametri e proprietà «come l'oracle, nessuna divergenza nuova» — NON REGGE

La risoluzione di `self` è giusta (statici, interfacce, enum, promossi, readonly, ereditarietà, namespace, Reflection: identici; trait e closure: nessun rifiuto falso). Ma il controllo ora acceso eredita i buchi del controllo di classe, non dichiarati:

- **Regressione, rifiuto falso** (`r01_strict_float.php`): `declare(strict_types=1); function f(self|float $x)` con `f(5)` → oracle `ok 5.0`; pin `TypeError … A|float, int given`; prima `ok 5`. Uguale per proprietà `self|float` e default `=1`. Radice generica (anche `float|string`).
- **Proprietà non verificate**: statiche (`A::$s=new C` passa, `p04_props.php`); `unserialize`, `ReflectionProperty::setValue`, riferimento `$a->n=&$arr[0]` (`p10_clone_unser.php`).
- **Intersezione** `self&I`, `(self&I)|null`: non verificata (`q04_inter.php`).
- **Messaggi**: oracle `false given`/`true given`, pin `bool given` (`q05_ns.php`, `p08_strict.php`); via `array_map` il pin aggiunge «called in»; via Reflection esce la riga del prelude, «on line 2652» (`p05_inherit.php`); hook `set` (`p12_hooks.php`).
- **Compatibilità di firma**: `C::f(self)` su `P::f(self)` → oracle Fatal, pin `ok` (`q01_lsp1..4.php`).
- **Ritorno**: oltre al residuo dichiarato si perde la coercizione: `: self|int { return "5"; }` → oracle `5`, pin `'5'` (`q02_ret.php`); idem closure e trait (`q03_trait_closure_wrong.php`).
- Minori: Deprecated «Implicitly … nullable» assente, `const self X = new A` senza Fatal (`p01_static.php`, `p11_misc.php`).

## 2. `$closure->__invoke()` — NON REGGE (fuori da §3.40)

`i01_invoke.php`, `i02_invoke_strict.php`:
- argomenti con nome: `$c->__invoke(b:5,a:1)` → oracle `6`; pin `Call to a member function __invoke() on Closure` (anche `...['a'=>1]`);
- `$c->__invoke(...)` e `new ReflectionMethod($c,'__invoke')`: non richiamabile / inesistente;
- letterale a parametro per riferimento: oracle Error, pin `ok 6`;
- sotto `strict_types` l'oracle coerce (`__invoke("3")` → `5.0`), il pin lancia TypeError.

## Azioni

1. Curare int→float nelle unioni in modo stretto prima di ogni altro uso del pin; dente da `r01_strict_float.php`.
2. Riscrivere la frase di chiusura: «`self` risolto come il nome di classe», non «come l'oracle»; elencare i buchi sopra nel catalogo.
3. Verificare le proprietà statiche tipizzate e le vie `unserialize`/Reflection/riferimento.
4. `__invoke`: argomenti con nome e modo debole; aggiornare §3.40.
5. Nel dente `self_type.rs` aggiungere righe `strict_types`, statiche e intersezione.
