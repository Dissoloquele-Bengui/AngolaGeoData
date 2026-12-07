<!-- ── Campos simples + pivot_simples (reutilizados pelo modal) ───────────── -->
@include('forms.vice_governador._simple', ['item' => $item ?? null])

<!-- ── Campos complexos (excluídos do modal) ──────────────────────────────── -->



<!-- ── Filhos hasOne embedded — bloco único de campos, sem repeater ────────────
     Ex: Triage hasOne VitalSigns. Sempre 0 ou 1 registo, por isso os campos
     vêm embutidos directamente aqui (submetidos com o form do pai) em vez
     de um modal/tabela separados. ──────────────────────────────────────── -->
