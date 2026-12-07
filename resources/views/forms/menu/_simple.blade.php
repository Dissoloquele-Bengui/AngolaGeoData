
<div class="row g-3">

    <!-- ── belongsTo — selects Ajax ────────────────────────────────────────── -->
    <x-form.select
        name="it_id_group"
        label="Grupo"
        :ajax="true"
        ajaxUrl="{{ route('sistema.group.select2') }}"
        :value="old('it_id_group', $item->it_id_group ?? null)"
        :preloadedOptions="isset($item) && $item->group
            ? [['id' => $item->it_id_group, 'text' => $item->group->nome_registro]]
            : []"
        col="col-md-6"
    />



    <!-- ── Atributos simples ─────────────────────────────────────────────────
         Excluídos: longText, file, filePath, json
    ──────────────────────────────────────────────────────────────────────── -->

    <x-form.input
        name="vc_name"
        label="Nome do Menu"
        :value="old('vc_name', $item->vc_name ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.input
        name="vc_slug"
        label="Slug"
        :value="old('vc_slug', $item->vc_slug ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.input
        name="vc_route_name"
        label="Nome da Rota"
        :value="old('vc_route_name', $item->vc_route_name ?? null)"
        col="col-md-6"
    />


    <x-form.input
        name="vc_icon"
        label="Ícone"
        :value="old('vc_icon', $item->vc_icon ?? null)"
        col="col-md-6"
    />


    <x-form.input
        name="it_order"
        type="number"
        label="Ordem"
        :value="old('it_order', $item->it_order ?? null)"
        col="col-md-4"
    />


    <x-form.toggle
        name="bl_is_active"
        label="Activo"
        :checked="old('bl_is_active', $item->bl_is_active ?? false)"
        col="col-md-3"
    />


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->