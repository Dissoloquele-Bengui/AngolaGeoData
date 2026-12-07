
<div class="row g-3">

    <!-- ── belongsTo — selects Ajax ────────────────────────────────────────── -->



    <!-- ── Atributos simples ─────────────────────────────────────────────────
         Excluídos: longText, file, filePath, json
    ──────────────────────────────────────────────────────────────────────── -->

    <x-form.input
        name="it_codigo"
        type="number"
        label="Código"
        :value="old('it_codigo', $item->it_codigo ?? null)"
        col="col-md-4"
        :required="true"
    />


    <x-form.input
        name="vc_nome"
        label="Nome"
        :value="old('vc_nome', $item->vc_nome ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.input
        name="vc_capital"
        label="Capital"
        :value="old('vc_capital', $item->vc_capital ?? null)"
        col="col-md-6"
    />


    <x-form.input
        name="vc_linguas"
        label="Línguas"
        :value="old('vc_linguas', $item->vc_linguas ?? null)"
        col="col-md-6"
    />


    <x-form.input
        name="vc_etnias"
        label="Etnias"
        :value="old('vc_etnias', $item->vc_etnias ?? null)"
        col="col-md-6"
    />


    <x-form.input
        name="vc_extensao"
        label="Extensão territorial"
        :value="old('vc_extensao', $item->vc_extensao ?? null)"
        col="col-md-6"
    />


    <x-form.input
        name="vc_densidade_populacional"
        label="Densidade populacional"
        :value="old('vc_densidade_populacional', $item->vc_densidade_populacional ?? null)"
        col="col-md-6"
    />


    <x-form.date
        name="dt_data_fundacao"
        label="Data de fundação"
        :value="old('dt_data_fundacao', isset($item) ? $item->dt_data_fundacao?->format('Y-m-d') : null)"
        col="col-md-4"
    />


    <x-form.input
        name="it_numero_municipios"
        type="number"
        label="Número de municípios"
        :value="old('it_numero_municipios', $item->it_numero_municipios ?? null)"
        col="col-md-4"
    />


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->