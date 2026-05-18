<?php $_SESSION['page'] = '/miscotizaciones'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Panel <small><?= $TipoPanel ?></small>
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/areaCliente">Home</a></li>
                        <li class="breadcrumb-item active"><?= $menuVal ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Mis Cotizaciones</h5>
                        </div>

                        <div class="card-body">
                            <table id="tab" class="table table-bordered table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th class="col-lg-1">N°</th>
                                        <th class="col-lg-2">Nombre Cliente</th>
                                        <th class="col-lg-2">Correo</th>
                                        <th class="col-lg-1">Teléfono</th>
                                        <th class="col-lg-1">Subtotal</th>
                                        <th class="col-lg-1">IVA (19%)</th>
                                        <th class="col-lg-2">Total</th>
                                        <th class="col-lg-2">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $count = 1; foreach($cotisALL as $coti) { ?>
                                    <tr>
                                        <td><?= $count++; ?></td>
                                        <td><?= trim(($coti['name'] ?? '') . ' ' . ($coti['surname'] ?? '')); ?></td>
                                        <td><?= $coti['email'] ?? ''; ?></td>
                                        <td><?= $coti['phone'] ?? ''; ?></td>
                                        <td class="prices">$ <?= $coti['subtotal'] ?? 0; ?></td>
                                        <td class="prices">$ <?= $coti['iva'] ?? 0; ?></td>
                                        <td class="prices">$ <?= $coti['total'] ?? 0; ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn-sm btn-primary pt-0 pb-0 coti_det" id="<?= $coti['id']; ?>">Ver Detalles</button>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <style>
                            /* Aplicar estilo de hover personalizado a los precios */
                            .prices:hover {
                                font-weight: bold; /* Hacer que el texto sea negrita */
                                background-color: rgba(0,0,0,.075); /* Igual a 'table-hover' */
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
