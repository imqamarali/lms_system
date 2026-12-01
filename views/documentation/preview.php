<style>
    .preview-container {
        background: #f5f5f5;
        padding: 30px;
        min-height: 100vh;
    }

    .preview-canvas {
        width: 210mm;
        height: 297mm;
        background: white;
        margin: 0 auto;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
    }

    .preview-header {
        background: white;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .canvas-element {
        user-select: none;
    }

    @media print {

        .preview-header,
        .no-print {
            display: none !important;
        }

        .preview-container {
            padding: 0;
            background: white;
        }

        .preview-canvas {
            box-shadow: none;
            margin: 0;
        }

        @page {
            size: A4;
            margin: 0;
        }
    }
</style>

<div class="preview-container">
    <div class="preview-header no-print">
        <div class="row">
            <div class="col-sm-6">
                <h3 style="margin: 0;">
                    <i class="ace-icon fa fa-eye"></i>
                    <?= $design ? 'Preview: ' . htmlspecialchars($design['title']) : 'Design Not Found' ?>
                </h3>
                <?php if ($design && $design['description']): ?>
                    <p style="margin: 5px 0 0 0; color: #666;">
                        <?= htmlspecialchars($design['description']) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="col-sm-6 text-right">
                <a href="javascript:window.print()" class="btn btn-primary btn-sm">
                    <i class="ace-icon fa fa-print"></i> Print
                </a>
                <a href="index.php?r=documentation/designs&id=<?= $design['id'] ?? '' ?>"
                    class="btn btn-success btn-sm">
                    <i class="ace-icon fa fa-edit"></i> Edit Design
                </a>
                <a href="index.php?r=documentation/index" class="btn btn-default btn-sm">
                    <i class="ace-icon fa fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <?php if ($design): ?>
        <div class="preview-canvas" id="preview-canvas">
            <!-- Canvas content will be rendered here -->
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            <i class="ace-icon fa fa-exclamation-triangle"></i>
            Design not found or you don't have permission to view it.
        </div>
    <?php endif; ?>
</div>

<?php if ($design && $design['design_data']): ?>
    <script>
        $(document).ready(function() {
            var designData = <?= $design['design_data'] ?>;

            if (designData && designData.elements) {
                var canvas = $('#preview-canvas');

                // Apply canvas settings
                if (designData.canvas) {
                    if (designData.canvas.backgroundColor) {
                        canvas.css('background-color', designData.canvas.backgroundColor);
                    }
                }

                // Render elements
                designData.elements.forEach(function(elem) {
                    var element = $('<div>', {
                        class: 'canvas-element ' + elem.type,
                        html: elem.html || '',
                        css: elem.css || {}
                    });

                    canvas.append(element);
                });
            }
        });
    </script>
<?php endif; ?>