<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Withdraw[]|\Cake\Collection\CollectionInterface $withdraws
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', __('Sitios Sugeridos'));
$this->assign('description', '');
$this->assign('content_title', __('Sitios Sugeridos'));
?>
<div class="box box-primary">
    <div class="box-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id', __('#')) ?></th>
                    <th><?= __('Nombre') ?></th>
                    <th><?= __('Link') ?></th>
                    <th><?= __('Trafico') ?></th>
                    <th><?= __('Categoria') ?></th>
                    <th><?= __('Visitar') ?></th>
                </tr>
                </thead>
                <?php foreach ($webs as $web) : ?>
                    <tr>
                        <td><?= $web->id ?></td>
                        <td><?= $web->name ?></td>
                        <td><?= $web->link ?></td>
                        <td><?= $web->traffic ?></td>
                        <td><?= $web->category ?></td>
                        <td><a class="btn btn-sm btn-success" target="_blank" rel="noreferrer" href="<?= $web->link ?>">Visitar</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php unset($withdraw); ?>
            </table>
        </div>
    </div><!-- /.box-body -->
</div>
<ul class="pagination">
    <?php
    $this->Paginator->setTemplates([
        'ellipsis' => '<li><a href="javascript: void(0)">...</a></li>',
    ]);

    if ($this->Paginator->hasPrev()) {
        echo $this->Paginator->prev('«');
    }

    echo $this->Paginator->numbers([
        'modulus' => 4,
        'first' => 2,
        'last' => 2,
    ]);

    if ($this->Paginator->hasNext()) {
        echo $this->Paginator->next('»');
    }
    ?>
</ul>
<?php $this->end(); ?>