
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
        name="vc_administrador"
        label="Administrador"
        :value="old('vc_administrador', $item->vc_administrador ?? null)"
        col="col-md-6"
    />


    <x-form.date
        name="dt_data_fundacao"
        label="Data de fundação"
        :value="old('dt_data_fundacao', isset($item) ? $item->dt_data_fundacao?->format('Y-m-d') : null)"
        col="col-md-4"
    />


    <x-form.input
        name="it_numero_comunas"
        type="number"
        label="Número de comunas"
        :value="old('it_numero_comunas', $item->it_numero_comunas ?? null)"
        col="col-md-4"
    />


    <x-form.input
        name="it_numero_distritos"
        type="number"
        label="Número de distritos"
        :value="old('it_numero_distritos', $item->it_numero_distritos ?? null)"
        col="col-md-4"
    />


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->