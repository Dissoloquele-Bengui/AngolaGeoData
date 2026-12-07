
<div class="row g-3">

    <!-- ── belongsTo — selects Ajax ────────────────────────────────────────── -->



    <!-- ── Atributos simples ─────────────────────────────────────────────────
         Excluídos: longText, file, filePath, json
    ──────────────────────────────────────────────────────────────────────── -->

    <x-form.input
        name="vc_name"
        label="Nome"
        :value="old('vc_name', $item->vc_name ?? null)"
        col="col-md-6"
        :required="true"
    />


    <x-form.textarea
        name="tx_description"
        label="Descrição"
        :value="old('tx_description', $item->tx_description ?? null)"
        :rows="3"
        col="col-12"
    />


    <!-- ── belongsToMany pivot_simples — select múltiplo Ajax ──────────────── -->
</div><!-- /row g-3 -->