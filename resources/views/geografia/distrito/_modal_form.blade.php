

<x-modals.entity-form
    entityName="Distrito"
    entityLabel="Distrito"
    snakeCase="distrito"
    crudType="full"
    storeUrl="{{ route('geografia.distrito.store') }}"
    updateUrlPattern="{{ route('geografia.distrito.update', '__ID__') }}"
    createUrl="{{ route('geografia.distrito.create') }}"
    editUrlPattern="{{ route('geografia.distrito.edit', '__ID__') }}"
    fieldsPartial="forms.distrito._simple"
    
    :belongsToFields="[['display_field' => 'municipio_vc_nome', 'foreign_key' => 'it_id_municipio']]"

    nomeRegistro="vc_nome"
    :hasTreeParent="false"
    size="lg"
/>