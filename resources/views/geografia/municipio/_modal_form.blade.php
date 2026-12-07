

<x-modals.entity-form
    entityName="Municipio"
    entityLabel="Município"
    snakeCase="municipio"
    crudType="full"
    storeUrl="{{ route('geografia.municipio.store') }}"
    updateUrlPattern="{{ route('geografia.municipio.update', '__ID__') }}"
    createUrl="{{ route('geografia.municipio.create') }}"
    editUrlPattern="{{ route('geografia.municipio.edit', '__ID__') }}"
    fieldsPartial="forms.municipio._simple"
    
    :belongsToFields="[['display_field' => 'provincia_vc_nome', 'foreign_key' => 'it_id_provincia']]"

    nomeRegistro="vc_nome"
    :hasTreeParent="false"
    size="lg"
/>