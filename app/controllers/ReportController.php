<?php

use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController {
    use Controller;

    public function downloadPdf()
    {
        if (isset($_GET['path'])) {// Setup DOMPDF
            $viewName = $_GET['path'];

        
        $basePath = 'http://localhost/Flexwell/public'; // XAMPP htdocs
        $basePath = str_replace('\\', '/', $basePath); // Normalize the path
        error_log("Base path: " . $basePath); // Log the base path for debugging
        $fullPath = $basePath . '/' . $viewName;
        error_log("Full path: " . $fullPath); // Log the full path for debugging

        ob_start();
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $dompdf = new Dompdf($options);

        // Load the HTML file content
        $htmlContent = file_get_contents($fullPath);

        if ($htmlContent === false) {
            die('Error loading HTML file.');
        }
        $html = '
        <html>
        <head>
            <style>
                @page {
                    margin: 50px 25px; /* Top, Right, Bottom, Left */
                }
                header {
                    position: fixed;
                    top: -40px;
                    left: 0;
                    right: 0;
                    height: 50px;
                    text-align: center;
                    font-size: 14px;
                    line-height: 35px;
                    border-bottom: 1px solid #ccc;
                }
                footer {
                    position: fixed;
                    bottom: -40px;
                    left: 0;
                    right: 0;
                    height: 50px;
                    text-align: center;
                    font-size: 12px;
                    line-height: 35px;
                    border-top: 1px solid #ccc;
                }
                body {
                    margin: 0;
                    padding: 0;
                    font-family: Arial, sans-serif;
                }
            </style>
        </head>
        <body>
            <header>
                Flexwell 
            </header>
            ' . $htmlContent . '
            <footer>
            </footer>
        </body>
        </html>';

        // Load HTML to dompdf
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF
        $dompdf->render();
        $canvas = $dompdf->getCanvas();

$canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
    $font = $fontMetrics->getFont('Helvetica', 'normal');

    $canvas->text(
        $canvas->get_width() / 2,
        $canvas->get_height() - 30,
        "Page $pageNumber of $pageCount",
        $font,
        10,
        array(0, 0, 0),
        'center'
    );
});

        // Output the generated PDF (force download)
        $dompdf->stream('report.pdf', ['Attachment' => true]);
    }else{
        echo "Path not specified.";
    }
    }
}