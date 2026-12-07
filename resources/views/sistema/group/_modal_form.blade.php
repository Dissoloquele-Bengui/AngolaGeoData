

<x-modals.entity-form
    entityName="Group"
    entityLabel="Grupo de Menu"
    snakeCase="group"
    crudType="full"
    storeUrl="{{ route('sistema.group.store') }}"
    updateUrlPattern="{{ route('sistema.group.update', '__ID__') }}"
    createUrl="{{ route('sistema.group.create') }}"
    editUrlPattern="{{ route('sistema.group.edit', '__ID__') }}"
    fieldsPartial="forms.group._simple"
    
    :belongsToFields="[['display_field' => 'module_vc_name', 'foreign_key' => 'it_id_module']]"

    nomeRegistro="vc_name"
    :hasTreeParent="false"
    size="lg"
    :table-id="'group-table'"
/>