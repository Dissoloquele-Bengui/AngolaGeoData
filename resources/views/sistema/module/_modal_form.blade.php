

<x-modals.entity-form
    entityName="Module"
    entityLabel="Módulo do Sistema"
    snakeCase="module"
    crudType="full"
    storeUrl="{{ route('sistema.module.store') }}"
    updateUrlPattern="{{ route('sistema.module.update', '__ID__') }}"
    createUrl="{{ route('sistema.module.create') }}"
    editUrlPattern="{{ route('sistema.module.edit', '__ID__') }}"
    fieldsPartial="forms.module._simple"
    
    :belongsToFields="[]"

    nomeRegistro="vc_name"
    :hasTreeParent="false"
    size="lg"
    :table-id="'module-table'"
/>