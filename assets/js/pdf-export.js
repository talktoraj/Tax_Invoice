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
            const containers = document.querySelectorAll('.invoice-container');

            // A4 page dimensions in mm
            const PAGE_W_MM = 210;
            const PAGE_H_MM = 297;
            const MARGIN_MM = 6; // 6 mm margin on all sides

            // jsPDF — load from global (already included via html2pdf bundle which bundles jsPDF)
            // Use jsPDF directly
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                unit:        'mm',
                format:      'a4',
                orientation: 'portrait'
            });

            const printW = PAGE_W_MM - MARGIN_MM * 2; // usable width in mm
            const printH = PAGE_H_MM - MARGIN_MM * 2; // usable height in mm

            for (let i = 0; i < containers.length; i++) {
                const container = containers[i];

                // Capture this container as a canvas
                const canvas = await html2canvas(container, {
                    scale:       3,          // high resolution
                    useCORS:     true,
                    logging:     false,
                    scrollX:     0,
                    scrollY:     0,
                    windowWidth: container.scrollWidth + 2,
                    width:       container.scrollWidth,
                    height:      container.scrollHeight,
                    backgroundColor: '#ffffff'
                });

                const imgData   = canvas.toDataURL('image/jpeg', 0.98);
                const imgW      = canvas.width;
                const imgH      = canvas.height;

                // Scale image to fit within the printable area, preserving aspect ratio
                const ratio     = imgW / imgH;
                let destW       = printW;
                let destH       = destW / ratio;

                // If it still overflows height, scale down further
                if (destH > printH) {
                    destH = printH;
                    destW = destH * ratio;
                }

                // Centre horizontally on the page
                const xOffset = MARGIN_MM + (printW - destW) / 2;
                const yOffset = MARGIN_MM;

                if (i > 0) {
                    pdf.addPage();
                }

                pdf.addImage(imgData, 'JPEG', xOffset, yOffset, destW, destH);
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
