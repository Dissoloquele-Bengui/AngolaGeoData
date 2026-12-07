
<div class="row g-3">

    <!-- ── belongsTo — selects Ajax ────────────────────────────────────────── -->
    <x-form.select
        name="it_id_role"
        label="Papel"
        :ajax="true"
        ajaxUrl="{{ route('sistema.role.select2') }}"
        :value="old('it_id_role', $item->it_id_role ?? null)"
        :preloadedOptions="isset($item) && $item->role
            ? [['id' => $item->it_id_role, 'text' => $item->role->nome_registro]]
            : []"
        col="col-md-6"
    />



    <!-- ── Atributos simples ─────────────────────────────────────────────────
         Excluídos: longText, file, filePath, json
    ──────────────────────────────────────────────────────────────────────── -->

    <x-form.input
        name="vc_name"
        label="Nome"
        :value="old('vc_name', $item->vc_name ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.input
        name="vc_email"
        label="Email"
        :value="old('vc_email', $item->vc_email ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.input
        name="vc_password"
        label="Password"
        :value="old('vc_password', $item->vc_password ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.select
        name="en_status"
        label="Estado"
        :options="[
'active' => 'Active',
'suspended' => 'Suspended',
'pending' => 'Pending',
        ]"
        :value="old('en_status', $item->en_status ?? null)"
        col="col-md-4"
        :required="true"
    />


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->