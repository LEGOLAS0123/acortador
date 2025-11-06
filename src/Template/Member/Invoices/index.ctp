<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Invoice[]|\Cake\Collection\CollectionInterface $invoices
 */
$this->assign('title', __('Pruebas de pago'));
$this->assign('description', '');
$this->assign('content_title', __('Pruebas de pago'));
?>

<?php
$statuses = [
    1 => __('Pagado'),
    2 => __('No Pagado'),
    3 => __('Cancelado'),
    4 => __('Pago Invalido'),
    5 => __('Rechazado')
]
?>

<div class="box box-primary">
    <div class="box-body no-padding">

        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <tr>
                    <th><?= $this->Paginator->sort('id', __('ID')); ?></th>
                    <th><?= $this->Paginator->sort('status', __('Status')); ?></th>
                    <th><?= __('Description'); ?></th>
                    <th><?= $this->Paginator->sort('amount', __('Amount')); ?></th>
                    <th><?= $this->Paginator->sort('payment_method', __('Payment Method')); ?></th>
                    <th><?= $this->Paginator->sort('paid_date', __('Fecha de Pago')); ?></th>
                    <th><?= $this->Paginator->sort('created', __('Created')); ?></th>
                    <th><?php echo __('Actions') ?></th>
                </tr>

                <?php foreach ($invoices as $invoice) : ?>
                    <tr>
                        <td><?= $this->Html->link($invoice->id, ['action' => 'view', $invoice->id]); ?></td>
                        <td><?= $statuses[$invoice->status]; ?></td>
                        <td><?= h($invoice->description); ?></td>
                        <td><?= display_price_currency($invoice->amount); ?></td>
                        <td><?= (isset(get_payment_methods()[$invoice->payment_method])) ?
                                get_payment_methods()[$invoice->payment_method] : $invoice->payment_method ?></td>
                        <td><?= display_date_timezone($invoice->paid_date) ?></td>
                        <td><?= display_date_timezone($invoice->created) ?></td>
                        <td>
                            <?= $this->Html->link(
                                __('View'),
                                ['action' => 'view', $invoice->id],
                                ['class' => 'btn btn-primary btn-xs']
                            ); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php unset($invoice); ?>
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
