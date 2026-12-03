<?php
$fieldIdPrefix = $idPrefix ?? 'pay';
$oldPayment    = $selectedPayment ?? (old('payment') ?? '');
$oldBank       = $selectedBank ?? (old('payment_bank') ?? '');
$showLabel     = $showLabel ?? true;
$colClass      = $colClass ?? '';
$paymentErr    = session('errors.payment');
$bankErr       = session('errors.payment_bank');
$needsBank     = in_array($oldPayment, ['Qr', 'Transfer', 'Debit/Credit'], true);
?>
<div class="<?= $colClass ? esc($colClass) : 'form-group' ?>">
    <?php if ($showLabel): ?>
        <label for="<?= $fieldIdPrefix ?>_payment">Metode Bayar <span class="text-danger">*</span></label>
    <?php endif; ?>
    <select name="payment" id="<?= $fieldIdPrefix ?>_payment" class="form-control payment-method-select <?= $paymentErr ? 'is-invalid' : '' ?>" data-bank-target="#<?= $fieldIdPrefix ?>_bank_wrap" required>
        <option value="">: Metode Bayar</option>
        <option value="Cash" <?= $oldPayment === 'Cash' ? 'selected' : '' ?>>Cash</option>
        <option value="Qr" <?= $oldPayment === 'Qr' ? 'selected' : '' ?>>Qr</option>
        <option value="Transfer" <?= $oldPayment === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
        <option value="Debit/Credit" <?= $oldPayment === 'Debit/Credit' ? 'selected' : '' ?>>Debit/Credit</option>
    </select>
    <?php if ($paymentErr): ?>
        <div class="invalid-feedback"><?= $paymentErr ?></div>
    <?php endif; ?>
</div>

<div class="<?= $colClass ? esc($colClass) : 'form-group' ?>" id="<?= $fieldIdPrefix ?>_bank_wrap" style="<?= $needsBank ? '' : 'display: none;' ?>">
    <?php if ($showLabel): ?>
        <label for="<?= $fieldIdPrefix ?>_bank">Pilih Bank <span class="text-danger">*</span></label>
    <?php endif; ?>
    <select name="payment_bank" id="<?= $fieldIdPrefix ?>_bank" class="form-control payment-bank-select <?= $bankErr ? 'is-invalid' : '' ?>" <?= $needsBank ? 'required' : '' ?>>
        <option value="">: Pilih Bank</option>
        <option value="BRI" <?= $oldBank === 'BRI' ? 'selected' : '' ?>>BRI</option>
        <option value="BCA" <?= $oldBank === 'BCA' ? 'selected' : '' ?>>BCA</option>
        <option value="BNI" <?= $oldBank === 'BNI' ? 'selected' : '' ?>>BNI</option>
        <option value="Mandiri" <?= $oldBank === 'Mandiri' ? 'selected' : '' ?>>Mandiri</option>
    </select>
    <?php if ($bankErr): ?>
        <div class="invalid-feedback"><?= $bankErr ?></div>
    <?php endif; ?>
</div>

<?php if (!defined('PAYMENT_FIELDS_SCRIPT_LOADED')): define('PAYMENT_FIELDS_SCRIPT_LOADED', true); ?>
<script>
document.addEventListener('change', function(e) {
    if (!e.target || !e.target.classList.contains('payment-method-select')) return;
    var select = e.target;
    var targetSelector = select.getAttribute('data-bank-target');
    var bankWrap = targetSelector ? document.querySelector(targetSelector) : null;
    if (!bankWrap) return;
    var bankSelect = bankWrap.querySelector('.payment-bank-select');
    var needsBank = ['Qr', 'Transfer', 'Debit/Credit'].indexOf(select.value) !== -1;
    if (needsBank) {
        bankWrap.style.display = '';
        if (bankSelect) bankSelect.setAttribute('required', 'required');
    } else {
        bankWrap.style.display = 'none';
        if (bankSelect) {
            bankSelect.removeAttribute('required');
            bankSelect.value = '';
        }
    }
});
</script>
<?php endif; ?>

