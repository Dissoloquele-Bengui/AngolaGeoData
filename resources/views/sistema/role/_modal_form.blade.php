

<x-modals.entity-form
    entityName="Role"
    entityLabel="Papel"
    snakeCase="role"
    crudType="lookup"
    storeUrl="{{ route('sistema.role.store') }}"
    updateUrlPattern="{{ route('sistema.role.update', '__ID__') }}"
    createUrl="{{ route('sistema.role.create') }}"
    editUrlPattern="{{ route('sistema.role.edit', '__ID__') }}"
    fieldsPartial="forms.role._simple"
    
    :belongsToFields="[]"

    nomeRegistro="vc_name"
    :hasTreeParent="false"
    size="lg"
/>