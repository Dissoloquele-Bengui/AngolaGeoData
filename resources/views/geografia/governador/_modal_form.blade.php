

<x-modals.entity-form
    entityName="Governador"
    entityLabel="Governador"
    snakeCase="governador"
    crudType="full"
    storeUrl="{{ route('geografia.governador.store') }}"
    updateUrlPattern="{{ route('geografia.governador.update', '__ID__') }}"
    createUrl="{{ route('geografia.governador.create') }}"
    editUrlPattern="{{ route('geografia.governador.edit', '__ID__') }}"
    fieldsPartial="forms.governador._simple"
    
    :belongsToFields="[['display_field' => 'provincia_vc_nome', 'foreign_key' => 'it_id_provincia']]"

    nomeRegistro="vc_nome"
    :hasTreeParent="false"
    size="lg"
/>