
<div class="row g-3">

    <!-- ── belongsTo — selects Ajax ────────────────────────────────────────── -->
    <x-form.select
        name="it_id_municipio"
        label="Município"
        :ajax="true"
        ajaxUrl="{{ route('geografia.municipio.select2') }}"
        :value="old('it_id_municipio', $item->it_id_municipio ?? null)"
        :preloadedOptions="isset($item) && $item->municipio
            ? [['id' => $item->it_id_municipio, 'text' => $item->municipio->nome_registro]]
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


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->