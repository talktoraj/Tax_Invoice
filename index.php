<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice Generator - Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header class="app-header">
            <h1>Tax Invoice Generator</h1>
            <p>Fill in the details to generate a PDF invoice</p>
        </header>

        <form action="invoice.php" method="POST" id="invoiceForm">
            <!-- Invoice Details -->
            <section class="form-section">
                <h2>Invoice Details</h2>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Book No.</label>
                        <input type="text" name="book_no" value="20" required>
                    </div>
                    <div class="form-group">
                        <label>Serial No.</label>
                        <input type="text" name="serial_no" value="TE/0979/25-26" required>
                    </div>
                    <div class="form-group">
                        <label>Dated</label>
                        <input type="date" name="dated" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Place of Supply</label>
                        <input type="text" name="place_of_supply" value="Uttar Pradesh(09) N" required>
                    </div>
                    <div class="form-group">
                        <label>Reverse Charge</label>
                        <select name="reverse_charge">
                            <option value="N">N</option>
                            <option value="Y">Y</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>GR/RR No.</label>
                        <input type="text" name="gr_rr_no" value="">
                    </div>
                    <div class="form-group">
                        <label>Transport</label>
                        <input type="text" name="transport" value="SELF">
                    </div>
                    <div class="form-group">
                        <label>Vehicle No.</label>
                        <input type="text" name="vehicle_no" value="UP70JT7266">
                    </div>
                    <div class="form-group">
                        <label>Station</label>
                        <input type="text" name="station" value="KORAON">
                    </div>
                    <div class="form-group">
                        <label>E-Way Bill No.</label>
                        <input type="text" name="eway_bill_no" value="411672467309">
                    </div>
                </div>
            </section>

            <!-- Party Details -->
            <section class="form-section">
                <div class="section-header">
                    <h2>Party Details</h2>
                    <label class="checkbox-label">
                        <input type="checkbox" id="sameAsBilled" checked> Shipped same as Billed
                    </label>
                </div>
                <div class="grid-2">
                    <!-- Billed To -->
                    <div class="party-box">
                        <h3>Billed To</h3>
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="billed_name" id="b_name" value="RAM NATH KESHARI" required>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="billed_address" id="b_address" required>KORAON PRAYAGRAJ - 212306</textarea>
                        </div>
                        <div class="form-group">
                            <label>Party PAN</label>
                            <input type="text" name="billed_pan" id="b_pan">
                        </div>
                        <div class="form-group">
                            <label>Party Mobile No</label>
                            <input type="text" name="billed_mobile" id="b_mobile" value="9651543766">
                        </div>
                        <div class="form-group">
                            <label>GSTIN / UIN</label>
                            <input type="text" name="billed_gstin" id="b_gstin">
                        </div>
                    </div>

                    <!-- Shipped To -->
                    <div class="party-box">
                        <h3>Shipped To</h3>
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="shipped_name" id="s_name" value="RAM NATH KESHARI" required>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="shipped_address" id="s_address" required>KORAON PRAYAGRAJ - 212306</textarea>
                        </div>
                        <div class="form-group">
                            <label>Party PAN</label>
                            <input type="text" name="shipped_pan" id="s_pan">
                        </div>
                        <div class="form-group">
                            <label>Party Mobile No</label>
                            <input type="text" name="shipped_mobile" id="s_mobile" value="9651543766">
                        </div>
                        <div class="form-group">
                            <label>GSTIN / UIN</label>
                            <input type="text" name="shipped_gstin" id="s_gstin">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Items -->
            <section class="form-section">
                <h2>Items / Goods</h2>
                <div class="table-responsive">
                    <table class="items-table" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Item / Description</th>
                                <th width="100px">HSN Code</th>
                                <th width="80px">Qty</th>
                                <th width="80px">Unit</th>
                                <th width="100px">List Price</th>
                                <th width="80px">Disc %</th>
                                <th width="80px">CGST %</th>
                                <th width="80px">SGST %</th>
                                <th width="100px">Amount</th>
                                <th width="40px"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            <!-- Rows will be added here via JS -->
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-secondary" id="addRowBtn">+ Add Item</button>

                <div class="totals-summary">
                    <div class="summary-row">
                        <span>Total Units:</span>
                        <span id="totalUnits">0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Grand Total (₹):</span>
                        <span id="grandTotal">0.00</span>
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Generate Invoice Preview</button>
            </div>
        </form>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
