

<x-modals.entity-form
    entityName="Menu"
    entityLabel="Menu"
    snakeCase="menu"
    crudType="full"
    storeUrl="{{ route('sistema.menu.store') }}"
    updateUrlPattern="{{ route('sistema.menu.update', '__ID__') }}"
    createUrl="{{ route('sistema.menu.create') }}"
    editUrlPattern="{{ route('sistema.menu.edit', '__ID__') }}"
    fieldsPartial="forms.menu._simple"
    
    :belongsToFields="[['display_field' => 'group_vc_name', 'foreign_key' => 'it_id_group']]"

    nomeRegistro="vc_name"
    :hasTreeParent="false"
    size="lg"
    :table-id="'menu-table'"
/>