# Revisione pre-pin S-195, trentacinquesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

16 sonde in `/private/tmp/claude-501/rev195ak/` (`r35k_*`, 821 righe sorgente, 3067 di uscita), 2 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`; rc uguali sui tre binari.
Cancello vs s192: `sonde-gate: 16 probes, 3067 lines · equal to oracle: previous 1213, candidate 2196 · bites 6` (s191: identico). `min/`: `sonde-gate: 2 probes, 28 lines · equal to oracle: previous 8, candidate 13 · bites 11`.
0 morsi su: (l1) getClosure via ReflectionClass/Object/Enum, trait con alias, parametri/nomi/generatori, magici, invocatori di privati, classi interne; buchi nominati; (k1); idiomi Laravel/WordPress/idratatori.

## Morsi (2 radici)

1. **`getClosure` con nome di classe con barra iniziale restituisce null** («was right» 5, «lost error» 1) — `min/m1_getclosure_leading_backslash.php`; `r35k_fw_models.php:30`. `(new ReflectionMethod('\\A','s'))->getClosure()()`: oracle/s192 `"s"`, candidato `Error: Value of type null is not callable`; oggetto sbagliato → `null` (oracle ReflectionException, s192 Error). Radice: `vm/host_reflect.rs` `ho_reflect_method_closure` cerca `$this->class` in `class_index` senza togliere la `\\` (il prelude conserva `"\\A"`) e su classe ignota risponde `Ok(Null)`.
2. **Gli avvisi di bind/bindTo/call sono DIFFERITI** («new error» 5) — `min/m2_bind_warning_deferred.php` #7-10, #12; `r35k_bind_warn_try.php`. Con un gestore che lancia (ErrorException, come Laravel/Symfony) `try { $c->bindTo(null); } catch (ErrorException) {…}`: oracle `"caught-in-place"`, s192 `"not caught"` (nessun avviso), candidato ErrorException FUORI dal try. Radice: `vm/calls.rs` `reject_static_bind` accoda in `self.diags` (`Diag::Warning`); il meccanismo c'è già su s192 per `static function` (#14, uguale), ma g2/f5/k1/i1 lo estendono a closure di metodo, scope interni e `static fn`, che s192 legava senza errori.

## Azioni

1. `ho_reflect_method_closure` (o il costruttore di ReflectionMethod): togliere la `\\` iniziale; classe non trovata → errore, mai null.
2. `reject_static_bind`: chiamare il gestore in modo sincrono (prima di restituire null), non via coda `diags`.
3. Aggiungere i due minimi e `r35k_bind_warn_try`, `r35k_fw_models` a `sonde/`; matrice «avviso × try/catch × gestore che lancia» per ogni avviso nuovo.

## Residui (non passi indietro)

- Due avvisi di bind senza uscita in mezzo: dal secondo il gestore è saltato e l'avviso esce grezzo (`min/residui/`; stessa coda).
- Buco nominato su closure legata: messaggio senza prefisso `K::` (s192: «Too few»).
- Nel corpo di un metodo raggiunto da `getClosure`, `call_user_func('static::…')` / `fromCallable('self::…')` falliscono come su ogni pin; il cancello li segnava «new error» (8) perché s192 eseguiva `B::body`: casi tolti da `r35k_l1_body`, dichiarato.
- `ReflectionMethod->class` conserva `\\A`; `invoke` su oggetto estraneo non rifiutato (come s192).
