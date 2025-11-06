<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Withdraw[]|\Cake\Collection\CollectionInterface $withdraws
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', __('Ranking'));
$this->assign('description', '');
$this->assign('content_title', __('Ranking'));
?>

<?php

?>
<div class="row">
	<div class="col-xs-12 col-md-4 col-lg-4">
		<div class="box">
		  <div class="box-header">
			<h3 class="box-title">Ranking</h3>
		  </div>
		  <!-- /.box-header -->
		  <div class="box-body no-padding">
			<table class="table table-striped">
				<tbody>
					<tr>
						<th><?= $this->Paginator->sort('id', __('#')) ?></th>
						<th>Rank</th>
						<th>Min</th>
						<th>Max</th>
					</tr>
					<?php foreach ($ranking as $rank) : ?>
					<tr>
						<td><?= $rank->id ?></td>
						<td><span class="label <?= $rank->class ?>"><?= $rank->name ?></span></td>
						<td><?= $rank->min ?></td>
						<td><?= $rank->max ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		  </div>
		  <!-- /.box-body -->
		</div>
	</div>
	<div class="col-xs-12 col-md-8 col-lg-8" >
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title">Lista</h3>
			</div>
			<div class="box-body">
				<div class="table-responsive">
					<table class="table table-hover table-striped">
						<thead>
						<tr>
							<th><?= __('Rank') ?></th>
							<th><?= __('Tipo') ?></th>
							<th><?= __('Username') ?></th>
							<th><?= __('Visitas') ?></th>
							<th><?= __('Miembro desde') ?></th>
						</tr>
						</thead>
						<?php 
						$i = 1;
						foreach ($ranks as $rank) : ?>
							<tr>
								<td><?= $i ?></td>
								<td><span class="label <?= $rank['rank_class'] ?>"><?= $rank['rank_name'] ?></span></td>
								<td><?= $rank['username'] ?></td>
								<td><?= $rank['visits'] ?></td>
								<td><?= $rank['created'] ?></td>
							</tr>
						<?php $i++; endforeach; ?>
					</table>
				</div>
			</div><!-- /.box-body -->
		</div>
	</div>
	
</div>



