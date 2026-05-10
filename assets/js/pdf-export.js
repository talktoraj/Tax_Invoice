document.addEventListener('DOMContentLoaded', () => {
    const downloadBtn = document.getElementById('downloadPdf');
    if (!downloadBtn) return;

    downloadBtn.addEventListener('click', async () => {
        // Do not hide the actions container. html2canvas only captures the invoice containers.
        downloadBtn.textContent = 'Generating PDF... Please wait.';
        downloadBtn.disabled = true;

        // Small delay to allow the browser to render the "Generating..." text
        await new Promise(resolve => setTimeout(resolve, 100));

        try {
            const containers = Array.from(document.querySelectorAll('.invoice-container'))
                .filter((el) => {
                    if (!el || el.offsetParent === null) return false; // hidden
                    if (el.offsetHeight < 50 || el.offsetWidth < 50) return false;
                    const text = (el.textContent || '').replace(/\s+/g, ' ').trim();
                    return text.length > 0;
                });

            // A4 page dimensions in mm
            const PAGE_W_MM = 210;
            const PAGE_H_MM = 297;
            const MARGIN_MM = 4; // margin on all sides (smaller = larger content)

            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                unit:        'mm',
                format:      'a4',
                orientation: 'portrait'
            });

            const printW = PAGE_W_MM - MARGIN_MM * 2; // usable width in mm
            const printH = PAGE_H_MM - MARGIN_MM * 2; // usable height in mm

            let pagesAdded = 0;

            for (let i = 0; i < containers.length; i++) {
                const container = containers[i];

                const canvas = await html2canvas(container, {
                    scale:       3,
                    useCORS:     true,
                    logging:     false,
                    scrollX:     0,
                    scrollY:     0,
                    windowWidth: container.scrollWidth + 2,
                    width:       container.scrollWidth,
                    height:      container.scrollHeight,
                    backgroundColor: '#ffffff'
                });

                const imgW = canvas.width;
                const imgH = canvas.height;
                if (!imgW || !imgH) continue;

                const imgData = canvas.toDataURL('image/jpeg', 0.98);

                const ratio = imgW / imgH;
                let destW = printW;
                let destH = destW / ratio;

                if (destH > printH) {
                    destH = printH;
                    destW = destH * ratio;
                }

                const xOffset = MARGIN_MM + (printW - destW) / 2 + 1;
                const yOffset = MARGIN_MM;

                if (pagesAdded > 0) {
                    pdf.addPage();
                }

                pdf.addImage(imgData, 'JPEG', xOffset, yOffset, destW, destH);
                pagesAdded++;
            }

            if (pagesAdded === 0) {
                throw new Error('No invoice pages found to export.');
            }

            pdf.save('Tax_Invoice.pdf');

        } catch (err) {
            console.error('PDF generation error:', err);
            alert('PDF generation failed: ' + err.message);
        }

        downloadBtn.textContent = '↓ Download PDF';
        downloadBtn.disabled = false;
    });
});
