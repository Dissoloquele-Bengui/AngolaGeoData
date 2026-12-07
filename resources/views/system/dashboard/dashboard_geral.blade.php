<div class="mb-4 row g-4" data-tour="kpi-section">
    <div class="col-sm-6 col-xl-3" >
        <x-widgets.kpi-card
            title="Total de Províncias"
            :value="$kpis['total_de_prov_ncias'] ?? 0"
            icon="bx bx-chart"
            color="primary"
            :trend="$trends['total_de_prov_ncias'] ?? 0"
            trendLabel="vs mês anterior"
            url="None"
        />
    </div>
    <div class="col-sm-6 col-xl-3" >
        <x-widgets.kpi-card
            title="Total de Municípios"
            :value="$kpis['total_de_munic_pios'] ?? 0"
            icon="bx bx-chart"
            color="info"
            :trend="$trends['total_de_munic_pios'] ?? 0"
            trendLabel="vs mês anterior"
            url="None"
        />
    </div>
    <div class="col-sm-6 col-xl-3" >
        <x-widgets.kpi-card
            title="Total de Comunas"
            :value="$kpis['total_de_comunas'] ?? 0"
            icon="bx bx-chart"
            color="success"
            :trend="$trends['total_de_comunas'] ?? 0"
            trendLabel="vs mês anterior"
            url="None"
        />
    </div>
    <div class="col-sm-6 col-xl-3" >
        <x-widgets.kpi-card
            title="Total de Distritos"
            :value="$kpis['total_de_distritos'] ?? 0"
            icon="bx bx-chart"
            color="warning"
            :trend="$trends['total_de_distritos'] ?? 0"
            trendLabel="vs mês anterior"
            url="None"
        />
    </div>
</div>

<!--  GRÁFICOS (carregamento via AJAX) -->

<!--    TABELAS / LISTAS RÁPIDAS -->
      
