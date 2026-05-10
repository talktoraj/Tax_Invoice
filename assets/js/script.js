const items = [
    { desc: "SOLAR POWER GENERATING SYSTEM hybrid INVERTER3KW...", hsn: "85414012", price: 167293.00, cgst: 2.5, sgst: 2.5, unit: "Pcs" },
    { desc: "Purlin Stud Channel(GP)with base", hsn: "73081000", price: 80.00, cgst: 9, sgst: 9, unit: "Kgs." },
    { desc: "plates & lip", hsn: "73081000", price: 300.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "ZCLAMP", hsn: "73081000", price: 30.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "U CLAMP", hsn: "73081000", price: 30.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "Allen Bolt With Spring Nut", hsn: "73081000", price: 6.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "ChannelNutLongSpringM-8 GI", hsn: "73181600", price: 7.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "EARTHING SET", hsn: "85352911", price: 1000.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "COPPERL.A", hsn: "85354010", price: 350.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "EARTH PIT", hsn: "39235090", price: 85.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "SOLARDCCABLE6.0MM", hsn: "85441190", price: 70.00, cgst: 9, sgst: 9, unit: "Metre" },
    { desc: "SOLARDCCABLE4.0MM", hsn: "85441190", price: 48.00, cgst: 9, sgst: 9, unit: "Metre" },
    { desc: "AC CABLE 4.00 MM", hsn: "85446020", price: 40.00, cgst: 9, sgst: 9, unit: "Metre" },
    { desc: "NET ENERGY METER", hsn: "90283010", price: 2500.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "PVC PANEL PROFILE (CABLE TREY)", hsn: "85381010", price: 200.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "ACDB 32 A SINGLE PHASE", hsn: "85369090", price: 1100.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "TANKANDCDB(600V)1IN1OUT MC4", hsn: "85371000", price: 1100.00, cgst: 9, sgst: 9, unit: "Pcs." },
    { desc: "CONNECTOR", hsn: "85369090", price: 30.00, cgst: 2.5, sgst: 2.5, unit: "Pcs." },
    { desc: "Accessories And Installation", hsn: "998732", price: 0.00, cgst: 9, sgst: 9, unit: "--" },

];

document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('itemsBody');
    const addRowBtn = document.getElementById('addRowBtn');
    let rowCount = 0;

    // Same as billed logic
    const sameAsBilledCheckbox = document.getElementById('sameAsBilled');
    const bFields = ['name', 'address', 'pan', 'mobile', 'gstin'];
    
    function syncAddresses() {
        if (sameAsBilledCheckbox.checked) {
            bFields.forEach(f => {
                document.getElementById(`s_${f}`).value = document.getElementById(`b_${f}`).value;
            });
        }
    }

    bFields.forEach(f => {
        document.getElementById(`b_${f}`).addEventListener('input', syncAddresses);
    });
    sameAsBilledCheckbox.addEventListener('change', syncAddresses);

    function createRow() {
        rowCount++;
        const tr = document.createElement('tr');
        
        // Item select options
        let options = '<option value="">-- Select Item --</option>';
        items.forEach((item, index) => {
            options += `<option value="${index}">${item.desc.substring(0, 30)}...</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${rowCount}][index]" class="item-select" required>
                    ${options}
                </select>
                <input type="hidden" name="items[${rowCount}][desc]" class="item-desc">
            </td>
            <td><input type="text" name="items[${rowCount}][hsn]" class="item-hsn" readonly></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][qty]" class="item-qty" value="1" required></td>
            <td><input type="text" name="items[${rowCount}][unit]" class="item-unit" readonly></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][price]" class="item-price" required></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][discount]" class="item-discount" value="0"></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][cgst]" class="item-cgst" readonly></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][sgst]" class="item-sgst" readonly></td>
            <td class="amount-cell"><span class="row-amount">0.00</span><input type="hidden" name="items[${rowCount}][amount]" class="item-amount-hidden"></td>
            <td><button type="button" class="btn btn-danger remove-row">X</button></td>
        `;

        tbody.appendChild(tr);

        // Bind events
        const select = tr.querySelector('.item-select');
        select.addEventListener('change', function() {
            const idx = this.value;
            if(idx !== "") {
                const selectedItem = items[idx];
                tr.querySelector('.item-desc').value = selectedItem.desc;
                tr.querySelector('.item-hsn').value = selectedItem.hsn;
                tr.querySelector('.item-unit').value = selectedItem.unit;
                tr.querySelector('.item-price').value = selectedItem.price;
                tr.querySelector('.item-cgst').value = selectedItem.cgst;
                tr.querySelector('.item-sgst').value = selectedItem.sgst;
                calculateTotals();
            }
        });

        const inputs = tr.querySelectorAll('.item-qty, .item-price, .item-discount');
        inputs.forEach(input => {
            input.addEventListener('input', calculateTotals);
        });

        tr.querySelector('.remove-row').addEventListener('click', function() {
            tr.remove();
            calculateTotals();
        });
    }

    function calculateTotals() {
        let totalUnits = 0;
        let grandTotal = 0;

        document.querySelectorAll('#itemsBody tr').forEach(tr => {
            const qty = parseFloat(tr.querySelector('.item-qty').value) || 0;
            const price = parseFloat(tr.querySelector('.item-price').value) || 0;
            const discount = parseFloat(tr.querySelector('.item-discount').value) || 0;
            const cgstRate = parseFloat(tr.querySelector('.item-cgst').value) || 0;
            const sgstRate = parseFloat(tr.querySelector('.item-sgst').value) || 0;

            let baseAmount = qty * price;
            // discount usually applied on base amount if it's percentage, but here assuming 0% mostly
            let taxableAmount = baseAmount - (baseAmount * discount / 100);
            let cgstAmt = taxableAmount * (cgstRate / 100);
            let sgstAmt = taxableAmount * (sgstRate / 100);
            
            let rowAmount = taxableAmount + cgstAmt + sgstAmt;
            
            tr.querySelector('.row-amount').textContent = rowAmount.toFixed(2);
            tr.querySelector('.item-amount-hidden').value = rowAmount.toFixed(2);

            totalUnits += qty;
            grandTotal += rowAmount;
        });

        document.getElementById('totalUnits').textContent = totalUnits.toFixed(2);
        document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
    }

    addRowBtn.addEventListener('click', createRow);

    // Initialize with one row
    createRow();
});
