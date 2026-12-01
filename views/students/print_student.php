<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($document['title'] ?? 'Print Student Record') ?> -
        <?= htmlspecialchars($student['std_name'] ?? $student['student_name'] ?? 'Student') ?></title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }

    .no-print {
        background: white;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
    }

    .print-container {
        background: white;
        padding: 30px;
        max-width: 210mm;
        margin: 0 auto;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .print-canvas {
        width: 210mm;
        height: 297mm;
        background: white;
        position: relative;
        overflow: hidden;
    }

    .canvas-element {
        user-select: none;
    }

    .canvas-element [contenteditable] {
        outline: none !important;
        border: none !important;
    }

    /* Print styles */
    @media print {
        body {
            background: white;
            margin: 0;
            padding: 0;
        }

        .no-print {
            display: none !important;
        }

        .print-container {
            box-shadow: none;
            padding: 0;
            max-width: none;
            margin: 0;
        }

        .print-canvas {
            width: 210mm;
            height: 297mm;
            box-shadow: none;
        }

        .canvas-element {
            border: none !important;
            outline: none !important;
        }

        @page {
            size: A4;
            margin: 0;
        }
    }

    .btn {
        display: inline-block;
        padding: 8px 16px;
        margin: 0 5px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-primary {
        background-color: #337ab7;
        color: white;
    }

    .btn-primary:hover {
        background-color: #286090;
    }

    .btn-default {
        background-color: #6c757d;
        color: white;
    }

    .btn-default:hover {
        background-color: #5a6268;
    }

    .btn i {
        margin-right: 5px;
    }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <!-- Print Actions (Hidden when printing) -->
    <div class="no-print">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0;">
                    <i class="fa fa-print"></i> Print Preview: <?= htmlspecialchars($document['title']) ?>
                </h3>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                    Student: <strong><?= htmlspecialchars($student['std_name']) ?></strong>
                    <?php if (!empty($document['design_title'])): ?>
                    | Design: <strong><?= htmlspecialchars($document['design_title']) ?></strong>
                    <?php endif; ?>
                </p>
            </div>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="fa fa-print"></i> Print
                </button>
                <button onclick="window.close()" class="btn btn-default btn-sm">
                    <i class="fa fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <!-- Print Container -->
    <div class="print-container">
        <?php if ($document['design_data']): ?>
        <div class="print-canvas" id="print-canvas">
            <!-- Design will be rendered here -->
        </div>
        <?php else: ?>
        <div style="padding: 40px; text-align: center;">
            <i class="fa fa-exclamation-triangle fa-4x" style="color: #f0ad4e;"></i>
            <h3 style="margin-top: 20px;">No Print Design Assigned</h3>
            <p>This document doesn't have a print design. Please assign one from the documentation list.</p>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <?php if ($document['design_data']): ?>
    <script>
    $(document).ready(function() {
        try {
            var designDataStr = <?= json_encode($document['design_data']) ?>;

            // Parse the JSON data
            var designData;
            try {
                designData = typeof designDataStr === 'string' ? JSON.parse(designDataStr) : designDataStr;
            } catch (parseError) {
                console.error('Failed to parse design data:', parseError);
                $('#print-canvas').html(
                    '<div style="padding: 40px; text-align: center;">' +
                    '<i class="fa fa-exclamation-triangle fa-4x" style="color: #d9534f;"></i>' +
                    '<h3 style="margin-top: 20px; color: #d9534f;">Design Data Error</h3>' +
                    '<p>The print design data is corrupted and cannot be rendered.</p>' +
                    '</div>'
                );
                return;
            }

            if (designData && designData.elements && Array.isArray(designData.elements)) {
                var canvas = $('#print-canvas');

                // Apply canvas settings
                if (designData.canvas) {
                    if (designData.canvas.backgroundColor) {
                        canvas.css('background-color', designData.canvas.backgroundColor);
                    }
                    if (designData.canvas.width) {
                        canvas.css('width', designData.canvas.width);
                    }
                    if (designData.canvas.height) {
                        canvas.css('height', designData.canvas.height);
                    }
                }

                // Render elements
                designData.elements.forEach(function(elemData) {
                    var element = $('<div>', {
                        class: 'canvas-element ' + (elemData.type || ''),
                        html: elemData.html || '',
                        css: elemData.css || {}
                    });

                    // Remove contenteditable attributes for printing
                    element.find('[contenteditable]').removeAttr('contenteditable');

                    canvas.append(element);
                });

                // Auto-print after rendering
                setTimeout(function() {
                    window.print();
                }, 800);
            } else {
                $('#print-canvas').html(
                    '<div style="padding: 40px; text-align: center;">' +
                    '<i class="fa fa-info-circle fa-4x" style="color: #5bc0de;"></i>' +
                    '<h3 style="margin-top: 20px;">Empty Design</h3>' +
                    '<p>This design has no elements. Please edit the design in Documentation module.</p>' +
                    '</div>'
                );
            }
        } catch (error) {
            console.error('Error rendering design:', error);
            $('#print-canvas').html(
                '<div style="padding: 40px; text-align: center;">' +
                '<i class="fa fa-exclamation-circle fa-4x" style="color: #d9534f;"></i>' +
                '<h3 style="margin-top: 20px;">Rendering Error</h3>' +
                '<p>Failed to render the print design: ' + error.message + '</p>' +
                '</div>'
            );
        }
    });
    </script>
    <?php endif; ?>
</body>

</html>