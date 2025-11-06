<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
?>
<?php
$this->assign('title', __('Sitemaps'));
$this->assign('description', '');
$this->assign('content_title', __('Sitemaps'));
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
        $this->Form->control('sitemap', [
            'label' => __('URL Sitemp'),
            'class' => 'form-control',
			'required' => 'required',
        ])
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
                    <th>URL</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($sitemap as $map): ?>
                    <tr>
                        <td><?= $map->id ?></td>
                        <td><?= $map->name ?></td>
                        <td><?= $map->sitemap ?></td>
                        <td>
							<?php if($map->id != 1 ){ ?>
							<?= $this->Html->link(
                                            '<i class="fa fa-cogs"></i> ' . __('Cargar'),
                                            [
                                                'action' => 'reload',
                                                $map->id,
                                            ],
                                            ['class' => 'btn btn-xs btn-success','escape' => false]
                                        );
                                        ?>
							<?php } ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div style="text-align: center;">
			<ul class="pagination" style="margin: 0px 0px 10px 0px;" >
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
		</div>
    </div>
</div>

<?php $this->end(); ?>
