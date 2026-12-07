

<x-modals.entity-form
    entityName="ViceGovernador"
    entityLabel="Vice-Governador"
    snakeCase="vice_governador"
    crudType="full"
    storeUrl="{{ route('geografia.vice_governador.store') }}"
    updateUrlPattern="{{ route('geografia.vice_governador.update', '__ID__') }}"
    createUrl="{{ route('geografia.vice_governador.create') }}"
    editUrlPattern="{{ route('geografia.vice_governador.edit', '__ID__') }}"
    fieldsPartial="forms.vice_governador._simple"
    
    :belongsToFields="[['display_field' => 'provincia_vc_nome', 'foreign_key' => 'it_id_provincia']]"

    nomeRegistro="vc_nome"
    :hasTreeParent="false"
    size="lg"
/>