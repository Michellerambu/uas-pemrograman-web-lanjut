<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h4 class="fw-bold mb-4">Checkout</h4>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border rounded-2 h-100 p-4">
                <h6 class="fw-bold mb-4 text-primary" style="color: #1e3a8a !important;">Detail Pesanan</h6>

                <?= form_open('buy', ['class' => 'row g-3']) ?>

                <input type="hidden" name="username" value="<?= session()->get('username') ?>">
                <input type="hidden" name="total_harga_awal" value="<?= $total ?>">
                <input type="hidden" name="total_harga" id="total_harga" value="">
                <input type="hidden" name="kupon_code" value="<?= esc($kupon_code) ?>">

                <div class="col-12">
                    <?= form_label('Nama', 'nama', ['class' => 'form-label fw-semibold text-muted small mb-1']) ?>
                    <?= form_input([
                        'name'     => 'nama',
                        'id'       => 'nama',
                        'class'    => 'form-control bg-light',
                        'value'    => session()->get('username'),
                        'readonly' => true
                    ]) ?>
                </div>

                <div class="col-12">
                    <?= form_label('Alamat', 'alamat', ['class' => 'form-label fw-semibold text-muted small mb-1']) ?>
                    <?= form_input([
                        'name'        => 'alamat',
                        'id'          => 'alamat',
                        'class'       => 'form-control',
                        'placeholder' => 'Semarang',
                        'value'       => request()->getGet('alamat') ?? ''
                    ]) ?>
                </div>

                <div class="col-12">
                    <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label fw-semibold text-muted small mb-1']) ?>
                    <select name="kelurahan" id="kelurahan" class="form-control select2-custom">
                        <?php if (request()->getGet('kelurahan')): ?>
                            <option value="<?= esc(request()->getGet('kelurahan')) ?>" selected>
                                <?= esc(request()->getGet('kelurahan_text')) ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-12">
                    <?= form_label('Layanan', 'layanan', ['class' => 'form-label fw-semibold text-muted small mb-1']) ?>
                    <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control form-select']) ?>
                </div>

                <div class="col-12">
                    <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label fw-semibold text-muted small mb-1']) ?>
                    <?= form_input([
                        'name'     => 'ongkir',
                        'id'       => 'ongkir',
                        'class'    => 'form-control bg-light',
                        'readonly' => true
                    ]) ?>
                </div>

                <div class="col-12">
                    <?= form_label('Kode Kupon', 'kupon', ['class' => 'form-label fw-semibold text-muted small mb-1']) ?>
                    <?= form_input([
                        'name'        => 'kupon_input',
                        'id'          => 'kupon_input',
                        'class'       => 'form-control',
                        'value'       => $kupon_code,
                        'placeholder' => 'Masukkan kode kupon'
                    ]) ?>
                    <button type="button" id="btn_kupon" class="btn btn-primary mt-2 fw-semibold" style="background-color: #2563eb; border: none;">
                        Terapkan
                    </button>
                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">Tersedia: HEMAT (15%), SUPER (20%)</small>
                </div>

                <div class="col-12 pt-2">
                    <?= form_submit('submit', 'Buat Pesanan', ['class' => 'btn btn-primary w-100 fw-semibold', 'style' => 'background-color: #2563eb; border: none;']) ?>
                </div>

                <?= form_close() ?>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border rounded-2 h-100 p-4">
                <h6 class="fw-bold mb-4 text-primary" style="color: #1e3a8a !important;">Ringkasan Pesanan</h6>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th style="width: 40%; border-bottom-width: 1px;">Nama</th>
                                <th class="text-end" style="border-bottom-width: 1px;">Harga</th>
                                <th class="text-center" style="border-bottom-width: 1px;">Jumlah</th>
                                <th class="text-end" style="border-bottom-width: 1px;">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php if (!empty($items)) : ?>
                            <?php foreach ($items as $item) : ?>
                            <tr class="small">
                                <td class="fw-semibold text-secondary" style="font-size: 0.85rem; line-height: 1.4;"><?= $item['name'] ?></td>
                                <td class="text-end text-muted"><?= number_to_currency($item['price'], 'IDR', 'en_US') ?></td>
                                <td class="text-center text-muted"><?= $item['qty'] ?></td>
                                <td class="text-end fw-semibold text-secondary"><?= number_to_currency($item['price'] * $item['qty'], 'IDR', 'en_US') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <tr class="small">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-muted text-end" style="border-top: none;">Subtotal</td>
                            <td class="text-end fw-semibold" style="border-top: none;"><?= number_to_currency($total, 'IDR', 'en_US') ?></td>
                        </tr>

                        <?php if ($diskon_kupon > 0) : ?>
                        <tr class="small">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-danger text-end" style="border-top: none;">
                                Diskon Kupon<br>
                                <?php $persen_kupon = ['HEMAT' => '15%', 'SUPER' => '20%']; ?>
                                <span style="font-size: 0.75rem; color: #64748b;">(<?= $persen_kupon[strtoupper($kupon_code)] ?? '0%' ?>)</span>
                            </td>
                            <td class="text-danger text-end fw-semibold" style="border-top: none;">
                                -<?= number_to_currency($diskon_kupon, 'IDR', 'en_US') ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <tr class="small">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-muted text-end" style="border-top: none;">Biaya Admin</td>
                            <td class="text-end fw-semibold" style="border-top: none;">
                                <?= number_to_currency($biaya_admin, 'IDR', 'en_US') ?>
                            </td>
                        </tr>

                        <?php if ($cashback > 0) : ?>
                        <tr class="small">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-end" style="border-top: none; color: #16a34a;">Cashback</td>
                            <td class="text-end fw-semibold" style="border-top: none; color: #16a34a;">
                                <?= number_to_currency($cashback, 'IDR', 'en_US') ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <tr class="small">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-end fw-semibold" style="border-top: none; color: #0284c7; font-size: 0.8rem;">
                                Subtotal<br>
                                <span style="font-size: 0.7rem; font-weight: normal; color: #64748b;">(+Admin-Kupon)</span>
                            </td>
                            <td class="text-end fw-bold align-middle" style="border-top: none; color: #0284c7;">
                                <?= number_to_currency($subtotal, 'IDR', 'en_US') ?>
                            </td>
                        </tr>

                        <tr class="small">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-muted text-end" style="border-top: none;">Ongkir</td>
                            <td class="text-end fw-semibold" style="border-top: none;">
                                <span id="display_ongkir"><?= number_to_currency(0, 'IDR', 'en_US') ?></span>
                            </td>
                        </tr>

                        <tr style="border-top: 2px solid #dee2e6;">
                            <td colspan="2" style="border-top: none;"></td>
                            <td class="text-end fw-bold text-dark" style="font-size: 0.85rem; border-top: none;">
                                Grand Total<br>
                                <span style="font-size: 0.75rem; font-weight: normal; color: #64748b;">(incl. Ongkir)</span>
                            </td>
                            <td class="text-end fw-bold text-dark align-middle" style="font-size: 1rem; border-top: none;">
                                <span id="total"><?= number_to_currency($subtotal, 'IDR', 'en_US') ?></span>
                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .select2-container--default .select2-selection--single {
        border: 1px solid #dee2e6 !important;
        height: 38px !important;
        padding-top: 4px;
    }
</style>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {

    const subtotal = <?= (float)$subtotal ?>;
    const formatConfig = { minimumFractionDigits: 0, maximumFractionDigits: 0 };
    let ongkir = 0;

    hitungTotal();

    function hitungTotal() {
        let grandTotal = subtotal + ongkir;

        $("#ongkir").val(ongkir);
        $("#display_ongkir").text(`IDR ${ongkir.toLocaleString('en-US', formatConfig)}`);
        $("#total").text(`IDR ${grandTotal.toLocaleString('en-US', formatConfig)}`);
        $("#total_harga").val(grandTotal);
    }

    function tambahLayanan(item, selected = false) {
        $("#layanan").append(
            $('<option>', {
                value: item.service,
                "data-cost": item.cost,
                text: `${item.description} (${item.service}) : estimasi ${item.etd}`,
                selected: selected
            })
        );
    }

    $("#btn_kupon").click(function () {
        const kupon = $("#kupon_input").val().trim().toUpperCase();

        if (kupon === "") return;

        const alamat        = $("#alamat").val().trim();
        const kelurahan     = $("#kelurahan").val() || '';
        const kelurahanText = $("#kelurahan").find(':selected').text() || '';
        const layanan       = $("#layanan").val() || '';

        const params = new URLSearchParams({
            kupon: kupon,
            alamat: alamat,
            kelurahan: kelurahan,
            kelurahan_text: kelurahanText,
            layanan: layanan
        });

        window.location.href = '<?= site_url('keranjang/checkout') ?>?' + params.toString();
    });

    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        }
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('kelurahan')) {
        const savedLayanan = urlParams.get('layanan') || '';

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>",
            dataType: "json",
            data: { destination: urlParams.get('kelurahan') },
            success: function(data) {
                $("#layanan").html('<option value="">-- Pilih Layanan --</option>');
                data.forEach(function(item) {
                    tambahLayanan(item, item.service == savedLayanan);
                });

                if (savedLayanan) {
                    const selectedOption = $("#layanan option:selected");
                    if (selectedOption.length && selectedOption.val() !== "") {
                        ongkir = Number(selectedOption.data("cost")) || 0;
                        hitungTotal();
                    }
                }
            }
        });
    }

    $("#kelurahan").on('change', function() {
        let id_kelurahan = $(this).val();
        $("#layanan").html('<option value="">-- Pilih Layanan --</option>');
        ongkir = 0;
        hitungTotal();

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>",
            dataType: "json",
            data: { destination: id_kelurahan },
            success: function(data) {
                data.forEach(function(item) {
                    tambahLayanan(item);
                });
            }
        });
    });

    $("#layanan").on('change', function() {
        const selectedOption = $(this).find("option:selected");
        ongkir = Number(selectedOption.data("cost")) || 0;
        hitungTotal();
    });

});
</script>
<?= $this->endSection() ?>