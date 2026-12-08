//! S-151 (concilio, sintesi §RATIFICA-A4 + team-struttura §Spec-dente-A4):
//! dente anti-ricrescita sulle RIGHE dei sorgenti .rs. Sede = BATTERIA (la CI
//! locale è specchio tardivo). Misura = `lines().count()` (≡ wc -l), MAI
//! pattern testuali componibili (lezione auto-morso bea7ea3). Regole:
//! - file NUOVO (fuori allowlist): ≤ 2.000 righe;
//! - allowlist (path, cap, motivo) a cap ESATTI odierni (plenaria S-151 §4;
//!   minoritaria Hejlsberg +50 a registro): mai crescere oltre il cap;
//! - anti-slack (KS-E): cap − n ≤ 200, chi snellisce abbassa il cap nello
//!   STESSO commit; cap solo in discesa, salita = diff dichiarato a verbale.

use std::path::{Path, PathBuf};

fn rs_files(dir: &Path, out: &mut Vec<PathBuf>) {
    let Ok(rd) = std::fs::read_dir(dir) else { return };
    for e in rd.flatten() {
        let p = e.path();
        if p.is_dir() {
            rs_files(&p, out);
        } else if p.extension().is_some_and(|x| x == "rs") {
            out.push(p);
        }
    }
}

#[test]
fn nessun_sorgente_rs_oltre_cap() {
    const CAP_NUOVI: usize = 2000;
    const SLACK_MAX: usize = 200;
    // Cap = conteggi ODIERNI (S-151, pin s150) verificati con wc -l.
    let allow: &[(&str, usize, &str)] = &[
        // Salita DICHIARATA a verbale (S-153, leva L-BT2 promossa a verdetto
        // A/B rc=0: BtFrame→ZStr in mod.rs +3; pool BT_STATICS + riscrittura
        // ho_debug_backtrace in host.rs +35 — s153-ab-bt2-verdetto.out).
        // Salita DICHIARATA a verbale (S-154, leva L-CE1 vinta all'A/B:
        // resolve_named/resolve_class_autoload via LcKey, +5 righe di
        // commento-leva in mod.rs — s154-ab-ce1b-verdetto.out + arbitrato).
        // S-156: salita DICHIARATA +30 (leva HD2-hostcall: macro a due
        // sezioni + tabella slice) — verbale wp156-harness/s156-promo.
        // S-158: salita DICHIARATA +1 (leva L-RF2 vinta all'A/B: sei nomi
        // __reflect_* spostati vec->slice + riga di commento tranche-2 —
        // s158-refl2-verdetto.out; criterio refl2 p.9, salita pre-dichiarata).
        // S-157: salita DICHIARATA +36 (leva L-AL1 vinta all'A/B: pool
        // guard-key + arg rc-clone in try_autoload, delega
        // resolve_class_autoload_with — s157-al1-verdetto.out + arbitrato).
        // S-159 L-AM1: salita PRE-dichiarata (criterio s159-criterio-am1.md
        // p.8) — mod.rs +31 (push_closure_frame_one), host.rs +22 (fast path
        // array_map); calls.rs (+21) resta fuori allowlist sotto il cap 2000.
        // S-161: salita DICHIARATA +21 (leva L-AL2: fast path loader autoload
        // k=1 in try_autoload — criterio s161-criterio-al2.md p.1).
        // S-162 L-AM2: salita PRE-dichiarata (criterio s162-criterio-am2.md
        // p.1) — mod.rs +16 (push_fn_frame_one), host.rs +18 (fast path
        // array_map string-callable); calls.rs (+38) resta fuori allowlist
        // sotto il cap 2000.
        // S-163 L-AU1: salita PRE-dichiarata (criterio s163-criterio-au1.md
        // p.1) — mod.rs +62 (push_method_frame_one +28, ammissione
        // array-callable in try_autoload +34); calls.rs (+31,
        // call_method_one) resta fuori allowlist sotto il cap 2000.
        ("php-runtime/src/vm/mod.rs", 26101, "+6 DICHIARATO 2026-12-07 (frame del builtin che richiama una callback nelle trace: registro host_calls, logica in vm/native_frame.rs); monolite VM — bersaglio A2; +4 cura O(1) S-186 (v1, sonda sulla sola coda; SUPERATA in S-190 dal cursore `gc_probe_mark` + `vm/gc_probe`, −10 righe nette, cap FERMO); +12 census-time S-186 fetta 0 braccio C (mod, dump, scope Sweep/New — compilati FUORI dal pin; cap alzato DICHIARANDO); +85 cura §3.34/§3.35 2026-10-22 (`gc_sweep_after_ret`, ri-accodamento in `gc_note_slow`, `drop(o)` nel ramo sincrono, dyn_vars in `gc_note_frame`, commento apply_binop, 4 sentinelle ri-pinnate; cap alzato DICHIARANDO); +22 L-MR1 S-185 `gc_note_receiver`/`gc_note_this` (criterio wp185-harness/s185-criterio-mc2.md, cap alzato DICHIARANDO prima della misura); +62 L-AU1 S-163 PRE-dichiarato; +59 flag gc-idle S-176 DICHIARATO S-180 (tree tenuto, keep-partial-wins); +5 DICHIARATO 2026-12-07 (frame della funzione interna nelle trace: campo native_frame + aggancio in capture_trace, logica in vm/native_frame.rs); +5 DICHIARATO 2026-12-07 (unita eval nominata <file>(<riga>) : eval()'d code come Zend; frame eval() nelle trace); +2 DICHIARATO 2026-12-07 (frame include()/require() con il file incluso come argomento nelle trace e in debug_backtrace); +1 DICHIARATO 2026-12-07 (function_exists/is_callable case-insensitive sui builtin)"),
        ("php-runtime/src/vm/host.rs", 7733, "hostcall — backlog A2; +5 DICHIARATO 2026-12-07 ([internal function] in debug_backtrace/debug_print_backtrace, zpp TypeError di class_implements & co.); +18 L-AM2 S-162 PRE-dichiarato; +1 flag gc-idle S-176 DICHIARATO S-180; +1 DICHIARATO 2026-12-07 (method_exists nasconde i metodi helper __* del prelude)"),
        // S-156: salita DICHIARATA +29 (leva HD2-hostcall: braccio
        // CallHostBuiltin, pop diretti ≤4) — verbale wp156-harness/s156-promo.
        // S-165 L-MC1: salita PRE-dichiarata +79 (fast path borrow-IC k≤2 in
        // Op::MethodCall — criterio s165-criterio-mc1.md p.6). Gli
        // unreachable!×2 in calls.rs (az.rev. S-163 #4) sono stati RIMOSSI a
        // verdetto di misura (braccio C null-edit: −5 ns su arrload —
        // s165-criterio-nulledit.md): l'azione si chiude a verbale, non a dente.
        // S-165 L-MC1b: +20 DICHIARATI (forma outline: corpo in
        // methodcall_fast #[inline(never)], cura layout — arbitrato
        // s165-arbitrato-guardie.md; l'arm di run_loop torna a ~10 righe).
        // S-166 L-MCk: +3 DICHIARATI (cade il cap argc≤2, solo commento-leva
        // nell'arm — criterio s166-criterio-mck.md p.5).
        // S-171 L-SL1: +174 DICHIARATI (criterio s171-criterio.md p.4: due helper
        // i64 = arm Long di binary_fast verbatim, tre corpi ESATTI spostati fuori
        // linea in metodi #[cold] — il codice dell'arm non cresce, si sposta — e
        // commenti-leva). Il dente ha morso alla promozione (batteria tentativo 1
        // rc=101): salita a verbale in wp171-harness/s171-verdetto.out.
        // S-172 L-SL2 fetta 2 (prop): +109 DICHIARATI (criterio wp172-harness/
        // s172-criterio.md p.5: probe sigillato nel bigramma fuso L-A — ~63
        // righe di cui 11 commento —, BinarySTDst con corpo ESATTO uscito in
        // binary_st_dst_slow #[cold] — +46 netti di cui ~20 commento). Il dente
        // ha morso alla promozione (tentativo 1 rc=101): salita a verbale in
        // wp172-harness/s172-verdetto.out.
        // S-173 L-SL2 fetta 3 (prop residuo): +74 DICHIARATI (criterio wp172-harness/
        // s173-criterio.md p.5: P3 peephole runtime PropGetSlot+BinarySTDst ~42 righe
        // di cui 10 commento, P4 borrow unico nel probe sigillato ~32 di cui 9
        // commento; nessun corpo nuovo). Il dente ha morso alla promozione
        // (tentativo 1 rc=101, come S-171/S-172): salita a verbale in
        // wp172-harness/s173-verdetto.out.
        // S-174 «Sweep-in-op» (criterio wp174-harness/s174-criterio.md p.5): +87 netti
        // (sweep_idle/sweep_skip_next + 5 siti in place + back-edge fuso, commenti
        // inclusi), cap alzato DICHIARANDO prima della promozione (differita: Data).
        ("php-runtime/src/vm/run.rs", 7611, "run_loop — ULTIMO o mai (A2); +2 cura O(1) S-186 (`before = gc_buf.len()` prima delle note del Ret fuso e di `ret_slow`, concilio S-186 Q3, cap alzato DICHIARANDO); +58 census-time S-186 fetta 0 braccio C (scope `#[cfg(feature = \"census-time\")]` nei bracci Call/Ret/MethodCall/CallBuiltin/prop/str/arr — compilati FUORI dal pin; cap alzato DICHIARANDO, criterio wp186-harness/s186-criterio-fetta0.md); +8 cura §3.35 2026-10-22 (hook `gc_sweep_after_ret` nel Ret fuso e in `ret_slow`, cap alzato DICHIARANDO); +52 L-MR1+L-MC2 S-185 «Ret fuso dei metodi + MethodCall in pila» (criterio wp185-harness/s185-criterio-mc2.md, cap alzato DICHIARANDO prima della misura) · +58 L-RT2 S-184 «Ret fuso» forma 2 (criterio wp184-harness/s184-criterio-rt2.md p.7: fast path inline + `ret_slow` fuori linea, cap alzato DICHIARANDO prima della misura) · +29 L-RT1 S-183 «Ret in place» (criterio wp182-harness/s183-criterio-rt1.md, cap alzato DICHIARANDO prima della misura) · +102 L-MCk S-166 + 174 L-SL1 S-171 + 109 L-SL2 S-172 + 74 fetta 3 S-173 + 87 Sweep-in-op S-174 + 11 flag gc-idle S-176 (DICHIARATO S-180) + 32 L-CR1 S-181 (DICHIARATO) dichiarati"),
        ("php-runtime/tests/eval.rs", 4773, "batteria eval"),
        ("php-builtins/tests/builtins.rs", 4772, "batteria builtins"),
        ("php-runtime/src/lower/mod.rs", 3840, "lowering; +2 DICHIARATO 2026-12-07 (campi compile_deprecations/dep_scope del Lowerer + prologo, logica in lower/compile_deprecations.rs)"),
        ("php-runtime/src/vm/dom.rs", 3641, "ponte DOM"),
        ("php-types/src/big5.rs", 3372, "GENERATO, cap fisso"),
        ("php-builtins/src/string.rs", 2865, "builtins stringhe"),
        ("php-builtins/src/file.rs", 2758, "builtins file"),
        ("php-runtime/src/compile/expr.rs", 2610, "compile expr; +20 DICHIARATI Laravel artisan 2026-12-06 (named args a funzione di altra unità a run time + Fatal a run time per builtin non riordinabile)"),
        ("php-builtins/src/date.rs", 2125, "builtins date; createFromFormat moved to date_pbf.rs (timelib port) 2026-12-07, cap lowered 2459 -> 2098; +11 DICHIARATO 2026-12-07 (strtotime trailing tz abbreviation/identifier); +16 DICHIARATO 2026-12-07 (trailing numeric offset; relative + trailing zone; RelExpr dow_of/weekdays: timelib `<nth> <weekday> of` and `±N weekdays`, arithmetic in date_weekdays.rs)"),
        ("php-runtime/src/bytecode.rs", 2311, "bytecode; +1 DICHIARATO 2026-12-07 (ExcRegion::iters: catch libera gli iteratori foreach abbandonati); +2 DICHIARATO 2026-12-07 (PropInfo::abstract_hooks per la riflessione delle proprieta astratte); +2 DICHIARATO 2026-12-07 (CompiledStaticProp::after: ordine di getProperties)"),
        ("php-runtime/src/preg.rs", 2290, "preg"),
        ("php-types/src/memcensus.rs", 2268, "strumentazione census"),
        ("php-runtime/src/lower/class.rs", 2180, "lowering classi; +11 DICHIARATI Laravel artisan 2026-12-06 (trait annidato non caricato: nome col case dichiarato per l autoload); +1 DICHIARATO 2026-12-07 (deprecazioni di compilazione dei parametri, logica in lower/compile_deprecations.rs)"),
        ("php-runtime/src/vm/arrays.rs", 2167, "array ops"),
        ("php-runtime/src/lsp_check.rs", 2094, "lsp check"),
        ("php-builtins/src/fileinfo.rs", 2083, "builtins fileinfo"),
        ("php-server/src/worker_pool.rs", 2074, "server worker pool"),
        ("php-runtime/src/lower/expr.rs", 2040, "lowering expr; +9 DICHIARATI Laravel artisan 2026-12-06 (self::m(...)/static::m(...) dentro un trait); +1 DICHIARATO 2026-12-07 (isset/empty($this) e ?-> in posizione quiet); +1 DICHIARATO 2026-12-07 (fatal per arrow fn non parentesizzata a destra di |>)"),
    ];
    let crates = Path::new(env!("CARGO_MANIFEST_DIR")).parent().unwrap();
    let mut files = Vec::new();
    rs_files(crates, &mut files);
    assert!(files.len() > 100, "scansione sospetta: {} file .rs", files.len());
    let mut bad = Vec::new();
    for f in &files {
        let Ok(src) = std::fs::read_to_string(f) else { continue };
        let n = src.lines().count();
        let rel = f.strip_prefix(crates).unwrap().to_string_lossy().replace('\\', "/");
        match allow.iter().find(|(p, _, _)| *p == rel) {
            Some((_, cap, why)) => {
                if n > *cap {
                    bad.push(format!(
                        "{rel}: {n} righe > cap {cap} ({why}) — ricrescita: si snellisce, o salita dichiarata a verbale"
                    ));
                } else if cap - n > SLACK_MAX {
                    bad.push(format!(
                        "{rel}: {n} righe, cap {cap} lasco (> {SLACK_MAX}) — abbassare il cap nello STESSO commit"
                    ));
                }
            }
            None if n > CAP_NUOVI => bad.push(format!(
                "{rel}: {n} righe > {CAP_NUOVI} (file fuori allowlist) — si spezza o si dichiara nell'allowlist col motivo"
            )),
            None => {}
        }
    }
    assert!(bad.is_empty(), "dente loc (righe .rs):\n{}", bad.join("\n"));
}

// A-AH29: force-link mimalloc — php_types::memcensus mi_* externs resolve
// only against it in mem-census test builds (dev-dep only).
use mimalloc as _;
