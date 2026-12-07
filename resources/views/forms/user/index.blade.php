<!-- ── Campos simples + pivot_simples (reutilizados pelo modal) ───────────── -->
@include('forms.user._simple', ['item' => $item ?? null])

<!-- ── Campos complexos (excluídos do modal) ──────────────────────────────── -->

<div class="mt-1 row g-3">





    <x-form.upload
        name="fp_profile_photo_path"
        label="Fotografia"
        :preview="true"
        :currentUrl="isset($item) && $item->fp_profile_photo_path ? Storage::url($item->fp_profile_photo_path) : null"
        col="col-md-6"
    />






</div><!-- /row campos complexos -->


<!-- ── Filhos hasOne embedded — bloco único de campos, sem repeater ────────────
     Ex: Triage hasOne VitalSigns. Sempre 0 ou 1 registo, por isso os campos
     vêm embutidos directamente aqui (submetidos com o form do pai) em vez
     de um modal/tabela separados. ──────────────────────────────────────── -->
