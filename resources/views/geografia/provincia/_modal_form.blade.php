

<x-modals.entity-form
    entityName="Provincia"
    entityLabel="Província"
    snakeCase="provincia"
    crudType="full"
    storeUrl="{{ route('geografia.provincia.store') }}"
    updateUrlPattern="{{ route('geografia.provincia.update', '__ID__') }}"
    createUrl="{{ route('geografia.provincia.create') }}"
    editUrlPattern="{{ route('geografia.provincia.edit', '__ID__') }}"
    fieldsPartial="forms.provincia._simple"
    
    :belongsToFields="[]"

    nomeRegistro="vc_nome"
    :hasTreeParent="false"
    size="lg"
/>