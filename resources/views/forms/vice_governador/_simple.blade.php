
<div class="row g-3">

    <!-- ── belongsTo — selects Ajax ────────────────────────────────────────── -->
    <x-form.select
        name="it_id_provincia"
        label="Província"
        :ajax="true"
        ajaxUrl="{{ route('geografia.provincia.select2') }}"
        :value="old('it_id_provincia', $item->it_id_provincia ?? null)"
        :preloadedOptions="isset($item) && $item->provincia
            ? [['id' => $item->it_id_provincia, 'text' => $item->provincia->nome_registro]]
            : []"
        col="col-md-6"
    />



    <!-- ── Atributos simples ─────────────────────────────────────────────────
         Excluídos: longText, file, filePath, json
    ──────────────────────────────────────────────────────────────────────── -->

    <x-form.input
        name="vc_nome"
        label="Nome"
        :value="old('vc_nome', $item->vc_nome ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.input
        name="vc_setor"
        label="Sector"
        :value="old('vc_setor', $item->vc_setor ?? null)"
        col="col-md-6"
    />


    <x-form.date
        name="dt_data_nomeacao"
        label="Data de nomeação"
        :value="old('dt_data_nomeacao', isset($item) ? $item->dt_data_nomeacao?->format('Y-m-d') : null)"
        col="col-md-4"
    />


    <x-form.input
        name="vc_imagem"
        label="Imagem (URL)"
        :value="old('vc_imagem', $item->vc_imagem ?? null)"
        col="col-md-6"
    />


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->