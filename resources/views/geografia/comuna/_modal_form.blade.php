

<x-modals.entity-form
    entityName="Comuna"
    entityLabel="Comuna"
    snakeCase="comuna"
    crudType="full"
    storeUrl="{{ route('geografia.comuna.store') }}"
    updateUrlPattern="{{ route('geografia.comuna.update', '__ID__') }}"
    createUrl="{{ route('geografia.comuna.create') }}"
    editUrlPattern="{{ route('geografia.comuna.edit', '__ID__') }}"
    fieldsPartial="forms.comuna._simple"
    
    :belongsToFields="[['display_field' => 'municipio_vc_nome', 'foreign_key' => 'it_id_municipio']]"

    nomeRegistro="vc_nome"
    :hasTreeParent="false"
    size="lg"
/>