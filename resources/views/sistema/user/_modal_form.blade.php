

<x-modals.entity-form
    entityName="User"
    entityLabel="Utilizador"
    snakeCase="user"
    crudType="full"
    storeUrl="{{ route('sistema.user.store') }}"
    updateUrlPattern="{{ route('sistema.user.update', '__ID__') }}"
    createUrl="{{ route('sistema.user.create') }}"
    editUrlPattern="{{ route('sistema.user.edit', '__ID__') }}"
    fieldsPartial="forms.user._simple"
    
    :belongsToFields="[['display_field' => 'role_vc_name', 'foreign_key' => 'it_id_role']]"

    nomeRegistro="vc_name"
    :hasTreeParent="false"
    size="lg"
/>