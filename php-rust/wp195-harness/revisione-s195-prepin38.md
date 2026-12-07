# Revisione pre-pin S-195, trentottesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

22 sonde in `/private/tmp/claude-501/rev195an/` (`r38_*`, 983 righe sorgente, 1.118 di uscita), 2 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 22 probes, 1118 lines · equal to oracle: previous 609, candidate 635 · bites 96` (93 «was right», 3 «lost error»; s191 identico). `min/`: `sonde-gate: 2 probes, 8 lines · equal to oracle: previous 7, candidate 3 · bites 4`.
0 morsi su: o1 senza chiamate fra origine e try (`r38_o1_flow_*`), buchi nominati, chiusure di metodo, bind, `getClosure`, classe chiamata, ArrayObject/enum, spread/cufa, tipi stretti, `#[\Deprecated]`, serialize (7 file, 300 casi).

## Morsi (1 radice in o1, due facce)

1. **Una diagnostica pendente del CHIAMANTE esce dal `Nop` del try di una funzione CHIAMATA nella stessa espressione** — `min/o1_pending_delivered_in_callee_try.php`; `r38_o1_line_{none,handler,throw}.php` #1-21, #24, #25, #29; `r38_o1_state_*` #1-2 (anche il FILE sbagliato); `r38_o1_fw_*` #1, #10, #14, #18, #30.
   `echo $u . k();` (riga 6), `function k() { try {…} catch … }` (riga 3): oracle e s192 `Undefined variable $u … on line 6`; candidato `on line 3`. Sbagliati anche `$errline`, `$errfile`, `debug_backtrace` (fn=k), `ErrorException::getLine`, `error_get_last()`.
2. **Il catch di un generatore inghiotte l'eccezione del chiamante** («lost error») — `min/o1_generator_catch_swallows_caller_diag.php`; `r38_o1_line_throw.php` #10-12.
   Gestore che lancia; `max($u, $g->send(1))`, generatore fermo in `try { $x = yield 1; } catch (Throwable $e) { yield 'GEN CAUGHT'; }`: oracle e s192 `ErrorException` al chiamante; candidato nessun errore, `"GEN CAUGHT Undefined variable $u"`.

Radice: `vm/run.rs` `Op::Nop` (`flush_diags(self.cur_line(top))`) + `compile/assign.rs` `try_stmt`: la coda è globale, non per frame; il `Nop` svuota anche ciò che un frame ESTERNO ha accodato a metà espressione, con riga/file/frame del chiamato e, per il `Nop` di fine corpo di un generatore ripreso, DENTRO la regione protetta altrui. È il residuo (a), ma qui s192 == oracle.

## Azioni

1. `Op::Nop` consegni solo le diagnostiche accodate dal frame corrente (profondità di pila registrata all'accodamento).
2. In alternativa per la faccia 1: timbrare riga/file all'accodamento (`diag_line_marks`) per «Undefined variable» e «Array to string conversion».
3. Faccia 2: il `Nop` di fine corpo non svuoti ciò che era pendente alla ripresa di un generatore/fiber.

## Residui (non passi indietro)

- `self::m(...)` in un trait: «unsupported construct» (anche s192).
- Callee che chiama un builtin prima del try (`set_error_handler`, `ob_start`): la pendente del chiamante esce lì (identico su s192).
