<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Withdraw[]|\Cake\Collection\CollectionInterface $withdraws
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', __('Nuestras Webs'));
$this->assign('description', '');
$this->assign('content_title', __('Nuestras Webs'));

/*
, por cada visita que se te pague del enlace acortado, te adicionaremos un 0.15% más de ganacias por ser una Web de nostros y no de terceros. Por ejemplo si el CPM esta en 2,50 por países, y generas una vista válida, entonces ganarías por esa vista 2,50 / 1000 = 0,0025, además de este 0,0025, si el enlace que acortaste es de nuestros sitios pues te aumentariamos esos 0,0025 hasta en un 0.15%, es decir 0.0025 + (0.0025 x 0.15), lo que serían $0,002875
*/

?>
<div class="box box-primary">
    <div class="box-body">
            <p>
                <?= __(
                    "En nuestro acortador tenemos la opción de que si acortas una noticia de Nuestros Sitios de aquí debajo 👇👇👇."
                ) ?>
            </p>
            <hr>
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