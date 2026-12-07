

<x-modals.entity-form
    entityName="Action"
    entityLabel="Acção"
    genero="f"
    snakeCase="action"
    crudType="lookup"
    storeUrl="{{ route('sistema.action.store') }}"
    updateUrlPattern="{{ route('sistema.action.update', '__ID__') }}"
    createUrl="{{ route('sistema.action.create') }}"
    editUrlPattern="{{ route('sistema.action.edit', '__ID__') }}"
    fieldsPartial="forms.action._simple"
    
    :belongsToFields="[]"

    nomeRegistro="vc_name"
    :hasTreeParent="false"
    size="lg"
    :table-id="'action-table'"
/>