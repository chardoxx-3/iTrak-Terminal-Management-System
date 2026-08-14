<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid">
    <h4 class="fw-bold mb-4">Terminal Zoning & Units</h4>
    
    <div class="row">
        <!-- West Side Panel -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white fw-bold">West Side Terminal</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach($drivers as $d): if($d['side'] == 'West'): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Unit #<?= $d['unit_no'] ?> - <?= $d['name'] ?>
                                <i class="fas fa-check-circle text-success"></i>
                            </li>
                        <?php endif; endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- East Side Panel -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark fw-bold">East Side Terminal</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach($drivers as $d): if($d['side'] == 'East'): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Unit #<?= $d['unit_no'] ?> - <?= $d['name'] ?>
                                <i class="fas fa-check-circle text-success"></i>
                            </li>
                        <?php endif; endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>