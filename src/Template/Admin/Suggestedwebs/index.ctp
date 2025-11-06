<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
?>
<?php
$this->assign('title', __('Webs Sugeridas'));
$this->assign('description', '');
$this->assign('content_title', __('Webs Sugeridas'));

/*
                                    <li>
                                        <?= $this->Html->link(
                                            __('Edit'),
                                            ['action' => 'edit', $user->id]
                                        );
                                        ?>
                                    </li>
*/

?>

<div class="box box-primary">
    <div class="box-body">

        <?= $this->Form->create(); ?>
		<div class="row">
            <div class="col-sm-6">
        <?=
        $this->Form->control('name', [
            'label' => __('Nombre'),
            'class' => 'form-control',
			'required' => 'required',
        ])
        ?>
			</div>
            <div class="col-sm-6">
        <?=
        $this->Form->control('link', [
            'label' => __('URL'),
            'class' => 'form-control',
			'required' => 'required',
        ])
        ?>
			</div>
		</div>
		<div class="row">
            <div class="col-sm-6">
        <?=
        $this->Form->control('traffic', [
            'label' => __('Trafico'),
            'class' => 'form-control',
			'required' => 'required',
        ])
        ?>
			</div>
			<div class="col-sm-6">
                <?=
                $this->Form->control('category_id', [
                    'label' => __('Categoría'),
                    'options' => $category,
                    'empty' => __('Selecciona Categoría'),
                    'class' => 'form-control',
                    'required' => 'required',
                ]);
                ?>
            </div>
        </div>

        <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']); ?>

        <?= $this->Form->end(); ?>
    </div>
</div>

<div class="box box-primary">
    <div class="box-body no-padding">

        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Link</th>
                    <th>Trafico</th>
                    <th>Categoría</th>
                    <th>Visitar</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($webs as $web): ?>
                    <tr>
                        <td><?= $web->id ?></td>
                        <td><?= $web->name ?></td>
                        <td><?= $web->link ?></td>
                        <td><?= $web->traffic ?></td>
                        <td><?= $web->category ?></td>
                        <td><a class="btn btn-sm btn-success" target="_blank" rel="noreferrer" href="<?= $web->link ?>">Visitar</a></td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-block btn-default dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <?= __("Acciones") ?> <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <?= $this->Html->link(
                                            __('Delete'),
                                            [
                                                'action' => 'delete',
                                                $web->id,
                                                'token' => $this->request->getParam('_csrfToken'),
                                            ],
                                            ['confirm' => __('Estas Seguro?')]
                                        );
                                        ?>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?= $this->Form->end(); ?>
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
