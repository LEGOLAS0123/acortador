<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Withdraw[]|\Cake\Collection\CollectionInterface $withdraws
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', __('Withdraw Funds'));
$this->assign('description', '');
$this->assign('content_title', __('Withdraw Funds'));
?>

<?php
$statuses = [
    1 => __('Approved'),
    2 => __('Pending'),
    3 => __('Complete'),
    4 => __('Cancelled'),
    5 => __('Returned'),
];

$withdrawal_methods = array_column_polyfill(get_withdrawal_methods(), 'name', 'id');
?>

<div class="row">
    <div class="col-sm-4">
        <div class="small-box bg-aqua">
            <div class="inner">
                <h3><?= display_price_currency($user->publisher_earnings + $user->referral_earnings); ?></h3>
                <p><?= __('Available Balance') ?></p>
            </div>
            <div class="icon"><i class="fa fa-money"></i></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="small-box bg-red">
            <div class="inner">
                <h3><?= display_price_currency($pending_withdrawn); ?></h3>
                <p><?= __('Pending Withdrawn') ?></p>
            </div>
            <div class="icon"><i class="fa fa-share"></i></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="small-box bg-green">
            <div class="inner">
                <h3><?= display_price_currency($total_withdrawn); ?></h3>
                <p><?= __('Total Cobrado') ?></p>
            </div>
            <div class="icon"><i class="fa fa-usd"></i></div>
        </div>
    </div>
</div>


<div class="box box-primary">
    <div class="box-body">
        <?php if ((bool)get_option('enable_withdraw', 1)) : ?>
            <div class="text-center">
                <?= $this->Form->postLink(
                    __('Solicitar Pago'),
                    ['action' => 'request'],
                    ['confirm' => __('Estas Seguro?'), 'class' => 'btn btn-success btn-lg']
                ); ?>
            </div>

            <hr>

            <p>
                <?= __(
                    "Cuando su cuenta alcanza la cantidad mínima o más, puede solicitar sus ganancias haciendo clic en el botón de arriba. Luego, el pago se envía a su cuenta de retiro durante los días hábiles no más de 4 días después de la solicitud. No se comunique con nosotros con respecto a los pagos antes de las fechas de vencimiento.", get_option('withdraw_days', 4)
                ) ?>
            </p>

            <p>
                <?= __(
                    'Para recibir sus pagos, debe completar su método de pago e ID de pago aquí si no lo ha hecho. También se le solicita que complete todos los campos obligatorios en la sección Detalles de la cuenta con datos precisos.',
                    $this->Url->build(['controller' => 'Users', 'action' => 'profile', 'prefix' => 'member'])
                ) ?>
            </p>

            <hr>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id', __('ID')) ?></th>
                    <th><?= $this->Paginator->sort('created', __('Date')) ?></th>
                    <th><?= __('Status') ?></th>
                    <th><?= $this->Paginator->sort('publisher_earnings', __('Publisher Earnings')) ?></th>
                    <?php if ((bool)get_option('enable_referrals', 1)) : ?>
                        <th><?= $this->Paginator->sort('referral_earnings', __('Referral Earnings')) ?></th>
                    <?php endif; ?>
                    <th><?= __('Cantidad Total') ?></th>
                    <th><?= __('Withdrawal Method') ?></th>
                    <th><?= __('Cuenta de Retiro') ?></th>
                </tr>
                </thead>
                <?php foreach ($withdraws as $withdraw) : ?>
                    <tr>
                        <td><?= $withdraw->id ?></td>
                        <td><?= display_date_timezone($withdraw->created); ?></td>
                        <td><?= $statuses[$withdraw->status] ?></td>
                        <td><?= display_price_currency($withdraw->publisher_earnings); ?></td>
                        <?php if ((bool)get_option('enable_referrals', 1)) : ?>
                            <td><?= display_price_currency($withdraw->referral_earnings); ?></td>
                        <?php endif; ?>
                        <td><?= display_price_currency($withdraw->amount); ?></td>
                        <td><?= (isset($withdrawal_methods[$withdraw->method])) ?
                                $withdrawal_methods[$withdraw->method] : $withdraw->method ?></td>
                        <td><?= nl2br(h($withdraw->account)); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php unset($withdraw); ?>
            </table>
        </div>

        <hr>

        <ul>
            <li><?= __("Pendiente: El pago está siendo comprobado por nuestro equipo.") ?></li>
            <li><?= __("Aprobado: El pago ha sido aprobado y está en espera de ser enviados.") ?></li>
            <li><?= __("Completo: el pago se envió correctamente a su cuenta de pago.") ?></li>
            <li><?= __("Cancelado: el pago ha sido cancelado") ?></li>
            <li><?= __("Devuelto: el pago se ha devuelto a su cuenta.") ?></li>
        </ul>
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
