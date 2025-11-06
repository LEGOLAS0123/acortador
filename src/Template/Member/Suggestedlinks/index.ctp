<?php
$this->assign('title', __('Sugerencias Diarias de Enlaces'));
$this->assign('description', '');
$this->assign('content_title', __('Sugerencias Diarias de Enlaces'));

/*
<h4>En este Dashboard puedes ver diariamente un listado de enlaces que hemos confeccionado para ti y que te recomendamos acortar pues están siendo virales días atrás, además no requieren pasar el proceso de revisión.</h4>
<h4>NO ES OBLIGATORIO ACORTAR ESTOS ENLACES</h4>
*/
?>

<div class="box box-primary">
	<div class="box-header with-border"><i class="fa fa-gift"></i>
		<h3 class="box-title">Sugerencias Diarias de Enlaces</h3>
	</div>
	<div class="box-body chat">
		<div class="item">
			<p>En este Dashboard puedes ver diariamente un listado de enlaces que hemos confeccionado para ti y que te recomendamos acortar pues est&aacute;n siendo virales d&iacute;as atr&aacute;s.</p>
			<ul>
				<li><strong>NO ES OBLIGATORIO ACORTAR ESTOS ENLACES</strong></li>
			</ul>
		</div>
	</div>
</div>

<div class="box-short-sugg" style="margin-bottom: 10px; display: none;">
	<div class="box box-success box-solid shorten-member">
		<div class="box-body" style="overflow: hidden;" id="sugglink" >
			<?=
			$this->Form->create();
			?>
			<div class="form-group">
				<?=
				$this->Form->control('url', [
					'label' => false,
					'type' => 'text',
					'placeholder' => __('Tu URL'),
					'required' => 'required',
					'class' => 'form-control',
					'readonly' => 'readonly',
				]);
				?>
			</div>

			<div class="form-group">
				<?=
				$this->Form->control('description', [
					'label' => false,
					'type' => 'textarea',
					'placeholder' => __('Llamado de atención'),
					'required' => 'required',
					'class' => 'form-control emojis',
				]);
				?>
			</div>
			<div class="row">
				
					<div class="col-sm-3">
							<div class="form-group">
								<?=
								$this->Form->control('category_id', [
									'label' => __('Categoría'),
									'options' => array(1 => 'Viral',2 => 'Salud',3 => 'Noticias',4 => 'Remedios',5 => 'Deportes',6 => 'Videos',7 => 'Belleza',8 => 'Recetas',9 => 'Alimentos',10 => 'Fitness',11 => 'Creatividad',12 => 'Tecnología',13 => 'Curisosidades'),
									'default' => '',
									'empty' => 'Selecciona Categoría',
									'class' => 'form-control input-sm',
									'required' => 'required',
								]);
								?>
							</div>
					</div>
					<div class="col-sm-3">
						<div class="form-group">
							<?=
							$this->Form->control('alias', [
								'label' => __('Alias'),
								'type' => 'text',
								'placeholder' => __('Alias'),
								'class' => 'form-control input-sm',
							]);
							?>
						</div>
					</div>

				<?php if ($plan->multi_domains) : ?>
					<div class="col-sm-3">
						<?php if (count(get_multi_domains_list())) : ?>
							<div class="form-group">
								<?=
								$this->Form->control('domain', [
									'label' => __('Domain'),
									'options' => get_multi_domains_list(),
									'default' => '',
									'empty' => get_default_short_domain(),
									'class' => 'form-control input-sm',
								]);
								?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ($plan->link_expiration) : ?>
					<div class="col-sm-3 link-expiration hidden">
						<style>
							.link-expiration label {
								display: block;
							}
						</style>
						<div class="form-group">
							<?=
							$this->Form->control('expiration', [
								'label' => __('Expiration date'),
								'class' => 'form-control input-sm',
								'type' => 'datetime',
								'default' => null,
								'empty' => true,
								'value' => null,
								'minYear' => date('Y'),
								'maxYear' => date('Y') + 10,
								'orderYear' => 'asc',
							]);
							?>
						</div>
					</div>
				<?php endif; ?>
				<div class="col-sm-3">
					<div class="form-group">
						<?php
						$ads_options = get_allowed_ads();

						if (count($ads_options) > 1) {
							echo $this->Form->control('ad_type', [
								'label' => __('Advertising Type'),
								'options' => $ads_options,
								'default' => get_option('member_default_advert', 1),
								'class' => 'form-control input-sm',
							]);
						} else {
							echo $this->Form->hidden('ad_type', ['value' => get_option('member_default_advert', 1)]);
						}
						?>
					</div>
				</div>
			</div>
			<?= $this->Form->button(__('Shorten'), ['class' => 'btn btn-submit btn-primary btn-xs']); ?>
			<?= $this->Form->end(); ?>
			
		</div>
	</div>
</div>

<div class="box box-primary">
    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th class="hidden-xs" >URL</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($links as $link): ?>
                    <tr>
                        <td>
							<?php if($link['image'] != ""){ ?>
							<a href="<?= $link['image'] ?>" target="_blank">
								<img class="img-responsive" src="<?= $link['image'] ?>" alt="<?= $link['title'] ?>" style="height: auto; max-width: 120px;" />
							</a>
							<?php }else{echo "Sin Imagen";} ?>
						</td>
                        <td><?= $link['title'] ?></td>
                        <td class="hidden-xs" ><?= $link['link'] ?></td>
                        <td>
							<button type="button" class="btn btn-xs btn-primary" onclick='$("#sugglink #description").val("<?= str_replace("'","",$link['title']) ?>");$("#sugglink #url").val("<?= $link['link']  ?>");$("html, body").animate({ scrollTop: 0 }, "slow");$(".box-short-sugg").show("fast");'><i class="fa fa-paper-plane"></i> <span>Acortar Link</span></button>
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