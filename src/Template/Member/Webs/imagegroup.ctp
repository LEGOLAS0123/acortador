<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
?>
<?php
$this->assign('title', __('Imagenes para Grupos'));
$this->assign('description', '');
$this->assign('content_title', __('Imagenes para Grupos'));
?>

<div class="box box-primary">
    <div class="box-body no-padding">
		<iframe src="https://imagenes-grupos.notifresh.com/" style="width: 100%; height: calc(100vh - 110px)"></iframe>
	</div>
</div>