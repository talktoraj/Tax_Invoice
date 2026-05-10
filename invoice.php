<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Extract form data
$book_no        = $_POST['book_no'] ?? '';
$serial_no      = $_POST['serial_no'] ?? '';
$dated          = $_POST['dated'] ?? '';
if ($dated) $dated = date('d-m-Y', strtotime($dated));

$place_of_supply = $_POST['place_of_supply'] ?? '';
$reverse_charge  = $_POST['reverse_charge'] ?? '';
$gr_rr_no        = $_POST['gr_rr_no'] ?? '';
$transport       = $_POST['transport'] ?? '';
$vehicle_no      = $_POST['vehicle_no'] ?? '';
$station         = $_POST['station'] ?? '';
$eway_bill_no    = $_POST['eway_bill_no'] ?? '';

// Party details
$b_name    = $_POST['billed_name'] ?? '';
$b_address = $_POST['billed_address'] ?? '';
$b_pan     = $_POST['billed_pan'] ?? '';
$b_mobile  = $_POST['billed_mobile'] ?? '';
$b_gstin   = $_POST['billed_gstin'] ?? '';

$s_name    = $_POST['shipped_name'] ?? '';
$s_address = $_POST['shipped_address'] ?? '';
$s_pan     = $_POST['shipped_pan'] ?? '';
$s_mobile  = $_POST['shipped_mobile'] ?? '';
$s_gstin   = $_POST['shipped_gstin'] ?? '';

// Filter valid items
$items_raw   = $_POST['items'] ?? [];
$valid_items = [];
foreach ($items_raw as $item) {
    if (isset($item['index']) && $item['index'] !== '') {
        $valid_items[] = $item;
    }
}

// Pre-compute all item calculations for the tax summary page
$all_cgst_amt    = 0;
$all_sgst_amt    = 0;
$grand_total_amt = 0;
$grand_qty       = 0;
$tax_breakdown   = [];
foreach ($valid_items as $item) {
    $qty          = floatval($item['qty']      ?? 0);
    $price        = floatval($item['price']    ?? 0);
    $disc         = floatval($item['discount'] ?? 0);
    $cgst_rate    = floatval($item['cgst']     ?? 0);
    $sgst_rate    = floatval($item['sgst']     ?? 0);
    $base         = $qty * $price;
    $taxable      = $base - ($base * $disc / 100);
    $cgst_amt     = $taxable * ($cgst_rate / 100);
    $sgst_amt     = $taxable * ($sgst_rate / 100);
    $amount       = $taxable + $cgst_amt + $sgst_amt;

    $grand_qty       += $qty;
    $grand_total_amt += $amount;
    $all_cgst_amt    += $cgst_amt;
    $all_sgst_amt    += $sgst_amt;

    $hsn = $item['hsn'];
    $key = $hsn . '_' . $cgst_rate;
    if (!isset($tax_breakdown[$key])) {
        $tax_breakdown[$key] = [
            'hsn'       => $hsn,
            'rate'      => $cgst_rate + $sgst_rate,
            'taxable'   => 0,
            'cgst'      => 0,
            'sgst'      => 0,
            'total_tax' => 0,
        ];
    }
    $tax_breakdown[$key]['taxable']   += $taxable;
    $tax_breakdown[$key]['cgst']      += $cgst_amt;
    $tax_breakdown[$key]['sgst']      += $sgst_amt;
    $tax_breakdown[$key]['total_tax'] += ($cgst_amt + $sgst_amt);
}

$items_per_page = 7;
$total_items    = count($valid_items);
$total_pages    = max(1, ceil($total_items / $items_per_page));

$sn             = 1;
$running_qty    = 0;
$running_amount = 0;

// Helper: outputs full page header (company + metadata + party)
function render_page_header($book_no, $serial_no, $dated, $place_of_supply, $reverse_charge,
    $gr_rr_no, $transport, $vehicle_no, $station, $eway_bill_no,
    $b_name, $b_address, $b_pan, $b_mobile, $b_gstin,
    $s_name, $s_address, $s_pan, $s_mobile, $s_gstin) {
?>
    <!-- Company Header -->
    <div class="header-section">
        <div class="logo-box">
            <div style="width:120px;height:120px;background:#ddd;display:flex;align-items:center;justify-content:center;border:1px solid #ccc;font-weight:bold;font-size:24px;">Logo</div>
        </div>
        <div class="company-details">
            <div class="copy-type">Original / Copy</div>
            <div class="tax-heading">(This copy does not entitle the holder to claim Input Tax Credit)</div>
            <h1 class="invoice-title">TAX INVOICE</h1>
            <h2 class="company-name">M/S TANKAN ENTERPRISES</h2>
            <p class="company-address">7/1 CHAUDHARY NAUNIHAL SINGH ROAD, GEORGE TOWN PRAYAGRAJ, UTTAR PRADESH<br>PIN-211002, e-mail:Prem22singh04@gmail.com PAN: BLXPS5646D</p>
            <p class="company-gstin"><strong>GSTIN : 09BLXPS5646D1ZC</strong></p>
            <p class="company-contact">Tel.: 9415802353 email: tankanenterprises@rediffmail.com</p>
        </div>
    </div>

    <!-- Metadata -->
    <div class="metadata-grid">
        <div class="meta-col">
            <div class="meta-row"><span>Book No.</span><span>: <?= htmlspecialchars($book_no) ?></span></div>
            <div class="meta-row"><span>Serial No.</span><span>: <?= htmlspecialchars($serial_no) ?></span></div>
            <div class="meta-row"><span>Dated</span><span>: <?= htmlspecialchars($dated) ?></span></div>
            <div class="meta-row"><span>Place of Supply</span><span>: <?= htmlspecialchars($place_of_supply) ?></span></div>
            <div class="meta-row"><span>Reverse Charge</span><span>: <?= htmlspecialchars($reverse_charge) ?></span></div>
        </div>
        <div class="meta-col border-left">
            <div class="meta-row"><span>GR/RR No.</span><span>: <?= htmlspecialchars($gr_rr_no) ?></span></div>
            <div class="meta-row"><span>Transport</span><span>: <?= htmlspecialchars($transport) ?></span></div>
            <div class="meta-row"><span>Vehicle No.</span><span>: <?= htmlspecialchars($vehicle_no) ?></span></div>
            <div class="meta-row"><span>Station</span><span>: <?= htmlspecialchars($station) ?></span></div>
            <div class="meta-row"><span>E-Way Bill No.</span><span>: <?= htmlspecialchars($eway_bill_no) ?></span></div>
        </div>
    </div>

    <!-- Party Details -->
    <div class="party-grid">
        <div class="party-col">
            <h3><strong>Billed to :</strong></h3>
            <p class="party-name"><?= htmlspecialchars($b_name) ?></p>
            <p class="party-address"><?= nl2br(htmlspecialchars($b_address)) ?></p>
            <div class="party-bottom">
                <div class="party-row"><span>Party PAN</span><span>: <?= htmlspecialchars($b_pan) ?></span></div>
                <div class="party-row"><span>Party Mobile No</span><span>: <?= htmlspecialchars($b_mobile) ?></span></div>
                <div class="party-row"><span>GSTIN / UIN</span><span>: <?= htmlspecialchars($b_gstin) ?></span></div>
            </div>
        </div>
        <div class="party-col border-left">
            <h3><strong>Shipped to:</strong></h3>
            <p class="party-name"><?= htmlspecialchars($s_name) ?></p>
            <p class="party-address"><?= nl2br(htmlspecialchars($s_address)) ?></p>
            <div class="party-bottom">
                <div class="party-row"><span>Party PAN</span><span>: <?= htmlspecialchars($s_pan) ?></span></div>
                <div class="party-row"><span>Party Mobile No</span><span>: <?= htmlspecialchars($s_mobile) ?></span></div>
                <div class="party-row"><span>GSTIN / UIN</span><span>: <?= htmlspecialchars($s_gstin) ?></span></div>
            </div>
        </div>
    </div>
<?php
}

// Helper: outputs footer (bank + terms + QR + signature)
function render_page_footer() {
?>
    <div class="bank-details">
        <strong>Bank Details:</strong> UNION BANK OF INDIA A/C NO.- 560101000128572 GEORGE TOWN BRANCH ALLAHABAD IFSC CODE- UBIN0905330
    </div>
    <div class="footer-grid">
        <div class="terms-box">
            <strong>Terms &amp; Conditions</strong><br>
            E. &amp; O.E.<br>
            1. Goods once sold will not be taken back.<br>
            2. Interest @18% p.a. will be charged if the payment is not made within the stipulated time.<br>
            3. Subject to Allahabad Jurisdiction only.
        </div>
        <div class="qr-box">
            <div class="qr-title">B2C QR Code</div>
            <div style="width:100px;height:100px;background:#ddd;display:flex;align-items:center;justify-content:center;font-weight:bold;">QR</div>
        </div>
        <div class="signature-box">
            <div class="receiver-sig">Receiver's Signature :</div>
            <div class="auth-sig">
                <strong>For M/S TANKAN ENTERPRISES</strong>
                <br><br><br>
                Authorised Signatory
            </div>
        </div>
    </div>
<?php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice - <?= htmlspecialchars($serial_no) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/invoice.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <div class="actions no-print">
        <a href="index.php" class="btn">&#8592; Back to Form</a>
        <button id="downloadPdf" class="btn btn-primary">&#8595; Download PDF</button>
    </div>

    <div class="invoice-wrapper" id="invoice-content">

        <!-- ============================================================ -->
        <!-- ITEMS PAGES                                                    -->
        <!-- ============================================================ -->
        <?php for ($page = 0; $page < $total_pages; $page++):
            $page_items  = array_slice($valid_items, $page * $items_per_page, $items_per_page);
            $is_last_items_page = ($page == $total_pages - 1);
        ?>
        <div class="invoice-container <?= $page > 0 ? 'html2pdf__page-break page-break' : '' ?>">

            <?php render_page_header($book_no, $serial_no, $dated, $place_of_supply, $reverse_charge,
                $gr_rr_no, $transport, $vehicle_no, $station, $eway_bill_no,
                $b_name, $b_address, $b_pan, $b_mobile, $b_gstin,
                $s_name, $s_address, $s_pan, $s_mobile, $s_gstin); ?>

            <!-- Items Table -->
            <table class="invoice-items">
                <thead>
                    <tr>
                        <th>S.N.</th>
                        <th>Description of Goods</th>
                        <th>HSN/SAC Code</th>
                        <th>Qty.</th>
                        <th>Unit</th>
                        <th>List Price</th>
                        <th>Discount</th>
                        <th>CGST Rate</th>
                        <th>CGST Amt</th>
                        <th>SGST Rate</th>
                        <th>SGST Amt</th>
                        <th>Amount(&#8377;)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($page > 0): ?>
                    <!-- Brought Down row -->
                    <tr>
                        <td colspan="3" class="text-right"><strong>b/d</strong></td>
                        <td class="text-right"><strong><?= number_format($running_qty, 2) ?> Units</strong></td>
                        <td colspan="7"></td>
                        <td class="text-right"><strong><?= number_format($running_amount, 2) ?></strong></td>
                    </tr>
                    <?php endif; ?>

                    <?php foreach ($page_items as $item):
                        $qty         = floatval($item['qty']      ?? 0);
                        $price       = floatval($item['price']    ?? 0);
                        $disc        = floatval($item['discount'] ?? 0);
                        $cgst_rate   = floatval($item['cgst']     ?? 0);
                        $sgst_rate   = floatval($item['sgst']     ?? 0);
                        $base        = $qty * $price;
                        $taxable     = $base - ($base * $disc / 100);
                        $cgst_amt    = $taxable * ($cgst_rate / 100);
                        $sgst_amt    = $taxable * ($sgst_rate / 100);
                        $amount      = $taxable + $cgst_amt + $sgst_amt;
                        $running_qty    += $qty;
                        $running_amount += $amount;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sn++ ?>.</td>
                        <td><?= htmlspecialchars($item['desc'] ?? '') ?></td>
                        <td class="text-center"><?= htmlspecialchars($item['hsn'] ?? '') ?></td>
                        <td class="text-right"><?= number_format($qty, 2) ?></td>
                        <td class="text-center"><?= htmlspecialchars($item['unit'] ?? '') ?></td>
                        <td class="text-right"><?= number_format($price, 2) ?></td>
                        <td class="text-center"><?= number_format($disc, 2) ?>%</td>
                        <td class="text-center"><?= number_format($cgst_rate, 2) ?> %</td>
                        <td class="text-right"><?= number_format($cgst_amt, 2) ?></td>
                        <td class="text-center"><?= number_format($sgst_rate, 2) ?> %</td>
                        <td class="text-right"><?= number_format($sgst_amt, 2) ?></td>
                        <td class="text-right"><strong><?= number_format($amount, 2) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>

                    <tr class="filler-row"><td colspan="12"></td></tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right">
                            <strong><?= $is_last_items_page ? 'Totals c/o' : 'Totals c/o' ?></strong>
                        </td>
                        <td class="text-right"><strong><?= number_format($running_qty, 2) ?> Units</strong></td>
                        <td colspan="7"></td>
                        <td class="text-right"><strong><?= number_format($running_amount, 2) ?></strong></td>
                    </tr>
                </tfoot>
            </table>

            <?php render_page_footer(); ?>
        </div>
        <?php endfor; ?>

        <!-- ============================================================ -->
        <!-- TAX SUMMARY PAGE (always a separate page)                     -->
        <!-- ============================================================ -->
        <?php if (!empty($tax_breakdown)): ?>
        <div class="invoice-container html2pdf__page-break page-break">

            <?php render_page_header($book_no, $serial_no, $dated, $place_of_supply, $reverse_charge,
                $gr_rr_no, $transport, $vehicle_no, $station, $eway_bill_no,
                $b_name, $b_address, $b_pan, $b_mobile, $b_gstin,
                $s_name, $s_address, $s_pan, $s_mobile, $s_gstin); ?>

            <!-- Items table header only — shows b/d grand total -->
            <table class="invoice-items">
                <thead>
                    <tr>
                        <th>S.N.</th>
                        <th>Description of Goods</th>
                        <th>HSN/SAC Code</th>
                        <th>Qty.</th>
                        <th>Unit</th>
                        <th>List Price</th>
                        <th>Discount</th>
                        <th>CGST Rate</th>
                        <th>CGST Amt</th>
                        <th>SGST Rate</th>
                        <th>SGST Amt</th>
                        <th>Amount(&#8377;)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3" class="text-right"><strong>b/d</strong></td>
                        <td class="text-right"><strong><?= number_format($grand_qty, 2) ?> Units</strong></td>
                        <td colspan="7"></td>
                        <td class="text-right"><strong><?= number_format($grand_total_amt, 2) ?></strong></td>
                    </tr>
                    <tr class="filler-row"><td colspan="12"></td></tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                        <td class="text-right"><strong><?= number_format($grand_qty, 2) ?> Units</strong></td>
                        <td colspan="7"></td>
                        <td class="text-right"><strong><?= number_format($grand_total_amt, 2) ?></strong></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Tax Summary Table -->
            <div class="tax-summary-box">
                <table class="tax-table">
                    <thead>
                        <tr>
                            <th width="120">HSN/SAC</th>
                            <th>Tax Rate</th>
                            <th class="text-right">Taxable Amt.</th>
                            <th class="text-right">CGST Amt.</th>
                            <th class="text-right">SGST Amt.</th>
                            <th class="text-right">Total Tax</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $t_taxable = 0; $t_cgst = 0; $t_sgst = 0; $t_total = 0;
                        foreach ($tax_breakdown as $tb):
                            $t_taxable += $tb['taxable'];
                            $t_cgst    += $tb['cgst'];
                            $t_sgst    += $tb['sgst'];
                            $t_total   += $tb['total_tax'];
                        ?>
                        <tr>
                            <td><?= $tb['hsn'] ?></td>
                            <td><?= $tb['rate'] ?>%</td>
                            <td class="text-right"><?= number_format($tb['taxable'],   2) ?></td>
                            <td class="text-right"><?= number_format($tb['cgst'],      2) ?></td>
                            <td class="text-right"><?= number_format($tb['sgst'],      2) ?></td>
                            <td class="text-right"><?= number_format($tb['total_tax'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="tax-total-row">
                            <td colspan="2"><strong>Total</strong></td>
                            <td class="text-right"><strong><?= number_format($t_taxable, 2) ?></strong></td>
                            <td class="text-right"><strong><?= number_format($t_cgst,    2) ?></strong></td>
                            <td class="text-right"><strong><?= number_format($t_sgst,    2) ?></strong></td>
                            <td class="text-right"><strong><?= number_format($t_total,   2) ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php render_page_footer(); ?>
        </div>
        <?php endif; ?>

    </div><!-- end invoice-wrapper -->

    <script src="assets/js/pdf-export.js"></script>
</body>
</html>
