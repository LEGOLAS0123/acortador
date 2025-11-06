<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
?>
<?php
	$this->assign('title', __('Links Sugeridos'));
	$this->assign('description', '');
	$this->assign('content_title', __('Links Sugeridos'));
?>

<div class="box box-primary">
    <div class="box-body">

        <?= $this->Form->create(); ?>
		<div class="row">
            <div class="col-sm-6">
        <?=
        $this->Form->control('title', [
            'label' => __('Titulo'),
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
			<div class="col-sm-6">
        <?=
        $this->Form->control('image', [
            'label' => __('Imagen'),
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
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>URL</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($suggestedlinks as $link): ?>
                    <tr>
                        <td><?= $link->id ?></td>
                        <td>
							<?php if($link['image'] != ""){ ?>
							<a href="<?= $link->image ?>" target="_blank">
								<img src="<?= $link->image ?>" alt="<?= $link->title ?>" style="height: auto; width: 240px; max-width: max-content;" />
							</a>
							<?php }else{echo "Sin Imagen";} ?>
						</td>
                        <td><?= $link->title ?></td>
                        <td><?= $link->link  ?></td>
                        <td>
                            <?= $this->Html->link(
								'<i class="fa fa-trash"></i> ' . __('Delete'),
								[
									'action' => 'deletelink',
									$link->id,
									'token' => $this->request->getParam('_csrfToken'),
								],
								['confirm' => __('Estas Seguro?'),'class' => 'btn btn-xs btn-danger','escape' => false]
							);
							?>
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