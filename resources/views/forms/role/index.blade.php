<!-- ── Campos simples do pai + pivot_simples ──────────────────────────────── -->
@include('forms.role._simple', ['item' => $item ?? null])

<!-- ── Campos complexos do pai ───────────────────────────────────────────── -->

<!-- ── Filhos embedded (repeaters) ─────────────────────────────────────────── -->

<!-- ── Pivot Rico ───────────────────────────────────────────────────────────── -->

@php
    $grantedMap_role_menu_permissions = [];
    if (isset($item)) {
        foreach ($item->permissions()->get() as $perm) {
            $grantedMap_role_menu_permissions[(string) $perm->it_id_menu][(string) $perm->it_id_action]
                = (bool) $perm->bl_granted;
        }
    }
    $grantedJson_role_menu_permissions = json_encode($grantedMap_role_menu_permissions);
@endphp
<div class="mt-4 col-12">
    <x-form.permission-matrix
        name="role_menu_permissions"
        label="Permissões de Menu"
        rowsUrl="{{ route('sistema.menu.select2') }}"
        colsUrl="{{ route('sistema.action.select2') }}"
        rowKey="id"
        rowLabel="text"
        colKey="id"
        colLabel="text"
        :granted="json_encode($grantedMap_role_menu_permissions)"
        helpText="Marque as permissões para cada combinação"
    />
</div>


