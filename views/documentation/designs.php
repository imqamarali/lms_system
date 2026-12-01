<style>
    .design-section h5[data-toggle="collapse"] {
        transition: all 0.3s ease;
    }

    .design-section h5[data-toggle="collapse"]:hover {
        background-color: #f0f0f0;
        padding: 5px;
        margin: -5px;
        border-radius: 3px;
    }

    .design-section h5[data-toggle="collapse"] .fa-angle-down {
        transition: transform 0.3s ease;
    }

    .design-section h5[data-toggle="collapse"].collapsed .fa-angle-down {
        transform: rotate(-90deg);
    }

    .design-section .collapse {
        transition: height 0.3s ease;
    }
</style>

<script>
    $(document).ready(function() {
        // Add collapsed class to initially collapsed sections
        $('h5[data-toggle="collapse"]').each(function() {
            var target = $(this).attr('data-target');
            if (!$(target).hasClass('in')) {
                $(this).addClass('collapsed');
            }
        });

        // Toggle collapsed class on click
        $('h5[data-toggle="collapse"]').on('click', function() {
            $(this).toggleClass('collapsed');
        });

        // Initialize Tree View
        $('#design-tree').on('click', '.tree-branch-header, .tree-plus, .tree-minus', function(e) {
            e.preventDefault();
            var $branch = $(this).closest('.tree-branch');
            var $children = $branch.children('.tree-branch-children');
            var $icon = $branch.children('.tree-plus, .tree-minus');

            if ($children.hasClass('hidden')) {
                // Expand
                $children.removeClass('hidden');
                $icon.removeClass('tree-plus fa-caret-right').addClass('tree-minus fa-caret-down');
                $branch.attr('aria-expanded', 'true');
            } else {
                // Collapse
                $children.addClass('hidden');
                $icon.removeClass('tree-minus fa-caret-down').addClass('tree-plus fa-caret-right');
                $branch.attr('aria-expanded', 'false');
            }
        });

        // Handle tree item clicks
        $('#design-tree').on('click', '.tree-item', function(e) {
            e.stopPropagation();

            // Remove previous selection
            $('#design-tree .tree-item').removeClass('tree-selected');
            $(this).addClass('tree-selected');

            var action = $(this).data('action');
            var field = $(this).data('field');

            if (action) {
                console.log('Action triggered:', action);
                // Show notification
                showNotification('Element Selected', 'You selected: ' + $(this).find('.tree-label').text(),
                    'info');

                // You can add your custom logic here based on the action
                handleDesignAction(action);
            }

            if (field) {
                console.log('Field selected:', field);
                // Show notification
                showNotification('Field Selected', 'Field: ' + field, 'success');

                // You can add your custom logic here to insert the field
                insertDynamicField(field, $(this).find('.tree-label').text());
            }
        });

        // Global variables
        var selectedElement = null;
        var elementCounter = 0;
        var zoomLevel = 1;
        var hasUnsavedChanges = false;
        var isSaving = false;

        // Function to handle design actions
        function handleDesignAction(action) {
            var canvas = $('#design-canvas');

            // Remove placeholder if exists
            $('#canvas-placeholder').remove();

            switch (action) {
                case 'add-text':
                case 'add-heading':
                case 'add-paragraph':
                    addTextElement(action);
                    break;
                case 'add-image':
                case 'add-logo':
                case 'add-icon':
                    addImageElement(action);
                    break;
                case 'add-rectangle':
                    addShape('rectangle');
                    break;
                case 'add-circle':
                    addShape('circle');
                    break;
                case 'add-line':
                    addShape('line');
                    break;
                case 'add-arrow':
                    addShape('arrow');
                    break;
                case 'add-table':
                    addTable();
                    break;
                case 'add-list':
                    addList();
                    break;
                case 'add-qrcode':
                    addQRCode();
                    break;
                case 'add-barcode':
                    addBarcode();
                    break;
                default:
                    console.log('Action: ' + action);
            }
        }

        // Add text element
        function addTextElement(type) {
            elementCounter++;
            var fontSize = type === 'add-heading' ? '24px' : '14px';
            var fontWeight = type === 'add-heading' ? 'bold' : 'normal';
            var text = type === 'add-heading' ? 'Heading Text' : type === 'add-paragraph' ?
                'Paragraph text. Click to edit.' : 'Text';

            var element = $('<div>', {
                class: 'canvas-element text-element',
                'data-id': 'text-' + elementCounter,
                html: '<span contenteditable="true" style="outline: none; display: inline-block; min-width: 20px;">' +
                    text + '</span>',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    fontSize: fontSize,
                    fontWeight: fontWeight,
                    padding: '10px',
                    border: '1px dashed #999',
                    cursor: 'move',
                    backgroundColor: 'rgba(255,255,255,0.9)',
                    minWidth: '100px'
                }
            });

            // Make text editable on double click
            element.on('dblclick', function(e) {
                e.stopPropagation();
                $(this).find('[contenteditable]').focus();
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Add image element
        function addImageElement(type) {
            elementCounter++;
            var iconClass = type === 'add-logo' ? 'fa-certificate' : type === 'add-icon' ? 'fa-star' :
                'fa-picture-o';

            var element = $('<div>', {
                class: 'canvas-element image-element',
                'data-id': 'image-' + elementCounter,
                html: '<i class="ace-icon fa ' + iconClass +
                    ' fa-5x" style="color: #999;"></i><br><small>Click to upload image</small>',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    padding: '20px',
                    border: '2px dashed #999',
                    cursor: 'move',
                    backgroundColor: 'rgba(240,240,240,0.9)',
                    textAlign: 'center',
                    minWidth: '150px'
                }
            });

            element.on('dblclick', function() {
                alert('Image upload dialog would open here');
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Add shape
        function addShape(type) {
            elementCounter++;
            var shapeHtml = '';
            var styles = {
                position: 'absolute',
                top: '100px',
                left: '100px',
                cursor: 'move',
                border: '2px solid #333'
            };

            switch (type) {
                case 'rectangle':
                    styles.width = '150px';
                    styles.height = '100px';
                    styles.backgroundColor = 'rgba(100,150,200,0.3)';
                    break;
                case 'circle':
                    styles.width = '100px';
                    styles.height = '100px';
                    styles.borderRadius = '50%';
                    styles.backgroundColor = 'rgba(200,100,150,0.3)';
                    break;
                case 'line':
                    styles.width = '200px';
                    styles.height = '2px';
                    styles.backgroundColor = '#333';
                    break;
                case 'arrow':
                    shapeHtml = '<i class="ace-icon fa fa-arrow-right fa-3x"></i>';
                    styles.border = 'none';
                    styles.fontSize = '40px';
                    break;
            }

            var element = $('<div>', {
                class: 'canvas-element shape-element',
                'data-id': 'shape-' + elementCounter,
                html: shapeHtml,
                css: styles
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Add table
        function addTable() {
            elementCounter++;
            var tableHtml = '<table class="table table-bordered" style="margin:0; background: white;">' +
                '<tr><th>Header 1</th><th>Header 2</th><th>Header 3</th></tr>' +
                '<tr><td>Cell 1</td><td>Cell 2</td><td>Cell 3</td></tr>' +
                '<tr><td>Cell 4</td><td>Cell 5</td><td>Cell 6</td></tr>' +
                '</table>';

            var element = $('<div>', {
                class: 'canvas-element table-element',
                'data-id': 'table-' + elementCounter,
                html: tableHtml,
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    cursor: 'move',
                    border: '1px dashed #999'
                }
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Add list
        function addList() {
            elementCounter++;
            var listHtml = '<ul style="margin:0; padding-left: 20px;">' +
                '<li>List item 1</li>' +
                '<li>List item 2</li>' +
                '<li>List item 3</li>' +
                '</ul>';

            var element = $('<div>', {
                class: 'canvas-element list-element',
                'data-id': 'list-' + elementCounter,
                html: listHtml,
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    padding: '10px',
                    cursor: 'move',
                    border: '1px dashed #999',
                    backgroundColor: 'white'
                }
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Add QR Code
        function addQRCode() {
            elementCounter++;
            var element = $('<div>', {
                class: 'canvas-element qrcode-element',
                'data-id': 'qrcode-' + elementCounter,
                html: '<i class="ace-icon fa fa-qrcode fa-5x"></i><br><small>QR Code<br>[Placeholder]</small>',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    padding: '15px',
                    cursor: 'move',
                    border: '2px dashed #999',
                    textAlign: 'center',
                    backgroundColor: 'white'
                }
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Add Barcode
        function addBarcode() {
            elementCounter++;
            var element = $('<div>', {
                class: 'canvas-element barcode-element',
                'data-id': 'barcode-' + elementCounter,
                html: '<i class="ace-icon fa fa-barcode fa-5x"></i><br><small>Barcode<br>[Placeholder]</small>',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    padding: '15px',
                    cursor: 'move',
                    border: '2px dashed #999',
                    textAlign: 'center',
                    backgroundColor: 'white'
                }
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Function to insert dynamic field
        function insertDynamicField(field, label) {
            elementCounter++;
            $('#canvas-placeholder').remove();

            var element = $('<div>', {
                class: 'canvas-element field-element',
                'data-id': 'field-' + elementCounter,
                'data-field': field,
                html: '<div contenteditable="true" style="background: #e8f4f8; padding: 5px 10px; border-radius: 3px; font-family: monospace; outline: none; display: inline-block; min-width: 50px;">' +
                    field + '</div><br><small style="color: #666;">' + label + '</small>',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    padding: '10px',
                    border: '2px dashed #4a9fd8',
                    cursor: 'move',
                    backgroundColor: 'rgba(255,255,255,0.9)',
                    fontSize: '12px'
                }
            });

            // Make field editable on double click
            element.on('dblclick', function(e) {
                e.stopPropagation();
                $(this).find('[contenteditable]').focus();
            });

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Make element draggable
        function makeElementDraggable(element) {
            var isDragging = false;
            var currentX;
            var currentY;
            var initialX;
            var initialY;
            var xOffset = 0;
            var yOffset = 0;

            element.on('mousedown', function(e) {
                if ($(e.target).attr('contenteditable') === 'true') {
                    return; // Don't drag when editing text
                }

                initialX = e.clientX - xOffset;
                initialY = e.clientY - yOffset;

                if (e.target === this || $(e.target).closest('.canvas-element')[0] === this) {
                    isDragging = true;
                }
            });

            $(document).on('mousemove', function(e) {
                if (isDragging && element[0]) {
                    e.preventDefault();
                    currentX = e.clientX - initialX;
                    currentY = e.clientY - initialY;
                    xOffset = currentX;
                    yOffset = currentY;

                    var canvasOffset = $('#design-canvas').offset();
                    var newLeft = e.clientX - canvasOffset.left;
                    var newTop = e.clientY - canvasOffset.top;

                    element.css({
                        top: newTop + 'px',
                        left: newLeft + 'px'
                    });
                }
            });

            $(document).on('mouseup', function(e) {
                initialX = currentX;
                initialY = currentY;
                isDragging = false;
            });
        }

        // Make element selectable
        function makeElementSelectable(element) {
            element.on('click', function(e) {
                e.stopPropagation();

                // Remove selection from other elements
                $('.canvas-element').removeClass('element-selected');
                $('.canvas-element').css('outline', '');

                // Select this element
                $(this).addClass('element-selected');
                $(this).css('outline', '2px solid #4a9fd8');
                selectedElement = $(this);

                // Update properties panel
                updatePropertiesPanel($(this));
            });
        }

        // Update properties panel based on selected element
        function updatePropertiesPanel(element) {
            $('#no-selection').hide();
            $('#element-properties').show();

            // Show/hide relevant property sections
            var isText = element.hasClass('text-element') || element.hasClass('field-element');
            var isImage = element.hasClass('image-element');

            $('.text-properties').toggle(isText);
            $('.image-properties').toggle(isImage);

            // Load current values
            var position = element.position();
            $('#prop-x').val(Math.round(position.left));
            $('#prop-y').val(Math.round(position.top));
            $('#prop-width').val(element.outerWidth());
            $('#prop-height').val(element.outerHeight());

            // Text properties
            if (isText) {
                var textSpan = element.find('span').first();
                $('#prop-font-family').val(element.css('font-family').replace(/['"]/g, '').split(',')[0]);
                $('#prop-font-size').val(parseInt(element.css('font-size')));
                $('#prop-font-weight').val(element.css('font-weight'));
                $('#prop-font-style').val(element.css('font-style'));
                $('#prop-text-color').val(rgbToHex(element.css('color')));
                $('#prop-text-color').closest('.form-group').find('label').text('Text Color: ' + rgbToHex(element
                    .css('color')));

                var textAlign = element.css('text-align') || 'left';
                $('[data-align]').removeClass('active');
                $('[data-align="' + textAlign + '"]').addClass('active');
            }

            // Background & Border
            var bgColor = element.css('background-color');
            $('#prop-bg-color').val(rgbToHex(bgColor));

            var borderWidth = parseInt(element.css('border-width')) || 0;
            $('#prop-border-width').val(borderWidth);
            $('#prop-border-style').val(element.css('border-style') || 'none');
            $('#prop-border-color').val(rgbToHex(element.css('border-color') || '#000000'));
            $('#prop-border-radius').val(parseInt(element.css('border-radius')) || 0);

            // Spacing
            $('#prop-padding').val(parseInt(element.css('padding')) || 0);
            var opacity = parseFloat(element.css('opacity')) || 1;
            $('#prop-opacity').val(opacity);
            $('#opacity-value').text(opacity.toFixed(1));
        }

        // RGB to Hex converter
        function rgbToHex(rgb) {
            if (!rgb || rgb === 'transparent' || rgb === 'rgba(0, 0, 0, 0)') return '#ffffff';
            if (rgb.indexOf('#') === 0) return rgb;

            var parts = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
            if (!parts) {
                parts = rgb.match(/^rgba\((\d+),\s*(\d+),\s*(\d+),\s*[\d.]+\)$/);
            }
            if (!parts) return '#000000';

            function hex(x) {
                return ("0" + parseInt(x).toString(16)).slice(-2);
            }
            return "#" + hex(parts[1]) + hex(parts[2]) + hex(parts[3]);
        }

        // Deselect elements when clicking on canvas
        $('#design-canvas').on('click', function(e) {
            if (e.target === this) {
                $('.canvas-element').removeClass('element-selected');
                $('.canvas-element').css('outline', '');
                selectedElement = null;
                $('#no-selection').show();
                $('#element-properties').hide();
            }
        });

        // Toolbar button handlers
        $('#btn-delete-selected').on('click', function() {
            if (selectedElement) {
                selectedElement.remove();
                selectedElement = null;
                showNotification('Deleted', 'Element deleted successfully', 'success');
            } else {
                showNotification('No Selection', 'Please select an element first', 'warning');
            }
        });

        $('#btn-zoom-in').on('click', function() {
            zoomLevel += 0.1;
            $('#design-canvas').css('transform', 'scale(' + zoomLevel + ')');
        });

        $('#btn-zoom-out').on('click', function() {
            if (zoomLevel > 0.3) {
                zoomLevel -= 0.1;
                $('#design-canvas').css('transform', 'scale(' + zoomLevel + ')');
            }
        });

        $('#btn-fit-screen').on('click', function() {
            zoomLevel = 1;
            $('#design-canvas').css('transform', 'scale(1)');
        });

        $('#btn-save-design').on('click', function() {
            <?php if (isset($editDesign) && $editDesign): ?>
                var editingId = <?= $editDesign['id'] ?>;
                var defaultTitle = '<?= addslashes($editDesign['title']) ?>';
                var defaultDesc = '<?= addslashes($editDesign['description'] ?? '') ?>';
            <?php else: ?>
                var editingId = null;
                var defaultTitle = 'Student Profile';
                var defaultDesc = 'Student profile card template';
            <?php endif; ?>

            var title = prompt('Enter a name for this design:', defaultTitle);
            if (!title) return;

            var description = prompt('Enter a description (optional):', defaultDesc);

            var elements = [];
            $('.canvas-element').each(function() {
                var elem = $(this);
                var allStyles = {};
                var cssProps = [
                    'position', 'top', 'left', 'width', 'height', 'fontSize', 'fontWeight',
                    'fontFamily', 'color', 'backgroundColor', 'border', 'borderWidth',
                    'borderStyle', 'borderColor', 'borderRadius', 'padding', 'textAlign',
                    'lineHeight', 'fontStyle', 'opacity', 'boxShadow', 'letterSpacing',
                    'textShadow', 'minWidth', 'minHeight'
                ];

                cssProps.forEach(function(prop) {
                    var val = elem.css(prop);
                    if (val && val !== 'none' && val !== 'normal') {
                        allStyles[prop] = val;
                    }
                });

                elements.push({
                    id: elem.data('id'),
                    field: elem.data('field') || '',
                    type: elem.attr('class').split(' ')[1],
                    html: elem.html(),
                    css: allStyles
                });
            });

            var designData = {
                canvas: {
                    width: '210mm',
                    height: '297mm',
                    backgroundColor: $('#design-canvas').css('background-color') || '#ffffff'
                },
                elements: elements
            };

            console.log('Saving design:', designData);

            var postData = {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                title: title,
                description: description || '',
                design_data: JSON.stringify(designData)
            };

            // If editing, add the ID
            if (editingId) {
                postData.id = editingId;
            }

            // Show loading state
            isSaving = true;
            $('#btn-save-design').prop('disabled', true).html(
                '<i class="ace-icon fa fa-spinner fa-spin"></i> Saving...');

            // Send to server
            $.ajax({
                url: 'index.php?r=documentation/save-design',
                method: 'POST',
                data: postData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        var actionText = response.action === 'update' ? 'updated' : 'created';
                        showNotification('Success', 'Design ' + actionText + ' successfully!',
                            'success');

                        // Trigger event to reset unsaved changes
                        $(document).trigger('designSaved');

                        // Redirect after short delay
                        setTimeout(function() {
                            window.location.href = 'index.php?r=documentation/designs';
                        }, 1000);
                    } else {
                        isSaving = false;
                        showNotification('Error', response.message, 'error');
                        $('#btn-save-design').prop('disabled', false).html(
                            '<i class="ace-icon fa fa-save"></i> Save');
                    }
                },
                error: function(xhr, status, error) {
                    isSaving = false;
                    console.error('Save error:', error);
                    showNotification('Error', 'Failed to save design. Please try again.',
                        'error');
                    $('#btn-save-design').prop('disabled', false).html(
                        '<i class="ace-icon fa fa-save"></i> Save');
                }
            });
        });

        // Print Design
        $('#btn-print-design').on('click', function() {
            // Remove all selection and editing states
            $('.canvas-element').removeClass('element-selected');
            $('.canvas-element').css('outline', '');
            selectedElement = null;

            // Hide placeholder if visible
            $('#canvas-placeholder').hide();

            // Get the canvas content
            var printContents = $('#design-canvas').clone();

            // Clean up the cloned content for printing
            printContents.find('.canvas-element').each(function() {
                $(this).css({
                    'outline': 'none',
                    'border': 'none',
                    'cursor': 'default'
                });
                // Remove contenteditable to prevent editing indicators
                $(this).find('[contenteditable]').removeAttr('contenteditable');
            });

            // Create print window
            var printWindow = window.open('', 'PRINT', 'height=800,width=800');

            printWindow.document.write('<html><head><title>Print Design</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('* { box-sizing: border-box; }');
            printWindow.document.write('@page { size: A4; margin: 0; }');
            printWindow.document.write('@media print { @page { margin: 0; } body { margin: 0; } }');
            printWindow.document.write('body { margin: 0; padding: 0; font-family: Arial, sans-serif; }');
            printWindow.document.write(
                '#print-canvas { width: 210mm; height: 297mm; background: white; position: relative; }');
            printWindow.document.write(
                '.canvas-element { border: none !important; outline: none !important; }');
            printWindow.document.write(
                '[contenteditable] { border: none !important; outline: none !important; }');
            printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
            printWindow.document.write('table.table-bordered { border: 1px solid #ddd; }');
            printWindow.document.write(
                'table.table-bordered th, table.table-bordered td { border: 1px solid #ddd; padding: 8px; }'
            );
            printWindow.document.write('thead { background-color: #f5f5f5; }');
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');
            printWindow.document.write('<div id="print-canvas">' + printContents.html() + '</div>');
            printWindow.document.write('</body></html>');

            printWindow.document.close();
            printWindow.focus();

            // Small delay to ensure content is rendered
            setTimeout(function() {
                printWindow.print();
                printWindow.close();
            }, 250);

            showNotification('Print', 'Opening print dialog...', 'info');
        });

        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            // Delete key - delete selected element
            if (e.key === 'Delete' && selectedElement) {
                selectedElement.remove();
                selectedElement = null;
                $('#no-selection').show();
                $('#element-properties').hide();
                showNotification('Deleted', 'Element deleted', 'success');
                hasUnsavedChanges = true;
            }

            // Ctrl+S or Cmd+S - Save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                $('#btn-save-design').trigger('click');
            }

            // Ctrl+Z or Cmd+Z - would be undo (future feature)
            // Ctrl+Y or Cmd+Y - would be redo (future feature)

            // Escape - deselect element
            if (e.key === 'Escape' && selectedElement) {
                $('.canvas-element').removeClass('element-selected');
                $('.canvas-element').css('outline', '');
                selectedElement = null;
                $('#no-selection').show();
                $('#element-properties').hide();
            }
        });

        // ========== PROPERTY CONTROL HANDLERS ==========

        // Text Properties
        $('#prop-font-family').on('change', function() {
            if (selectedElement) {
                selectedElement.css('font-family', $(this).val());
            }
        });

        $('#prop-font-size').on('input', function() {
            if (selectedElement) {
                selectedElement.css('font-size', $(this).val() + 'px');
            }
        });

        $('#prop-font-weight').on('change', function() {
            if (selectedElement) {
                selectedElement.css('font-weight', $(this).val());
            }
        });

        $('#prop-font-style').on('change', function() {
            if (selectedElement) {
                selectedElement.css('font-style', $(this).val());
            }
        });

        $('#prop-text-color').on('input', function() {
            if (selectedElement) {
                selectedElement.css('color', $(this).val());
                $(this).closest('.form-group').find('label').text('Text Color: ' + $(this).val());
            }
        });

        // Text Alignment
        $('[data-align]').on('click', function() {
            if (selectedElement) {
                var align = $(this).data('align');
                selectedElement.css('text-align', align);
                $('[data-align]').removeClass('active');
                $(this).addClass('active');
            }
        });

        // Position & Size
        $('#prop-x').on('input', function() {
            if (selectedElement) {
                selectedElement.css('left', $(this).val() + 'px');
            }
        });

        $('#prop-y').on('input', function() {
            if (selectedElement) {
                selectedElement.css('top', $(this).val() + 'px');
            }
        });

        $('#prop-width').on('input', function() {
            if (selectedElement) {
                selectedElement.css('width', $(this).val() + 'px');
            }
        });

        $('#prop-height').on('input', function() {
            if (selectedElement) {
                selectedElement.css('height', $(this).val() + 'px');
            }
        });

        // Background & Border
        $('#prop-bg-color').on('input', function() {
            if (selectedElement) {
                selectedElement.css('background-color', $(this).val());
            }
        });

        $('#prop-border-width').on('input', function() {
            if (selectedElement) {
                selectedElement.css('border-width', $(this).val() + 'px');
            }
        });

        $('#prop-border-style').on('change', function() {
            if (selectedElement) {
                selectedElement.css('border-style', $(this).val());
            }
        });

        $('#prop-border-color').on('input', function() {
            if (selectedElement) {
                selectedElement.css('border-color', $(this).val());
            }
        });

        $('#prop-border-radius').on('input', function() {
            if (selectedElement) {
                selectedElement.css('border-radius', $(this).val() + 'px');
            }
        });

        // Spacing
        $('#prop-padding').on('input', function() {
            if (selectedElement) {
                selectedElement.css('padding', $(this).val() + 'px');
            }
        });

        $('#prop-opacity').on('input', function() {
            var val = $(this).val();
            $('#opacity-value').text(parseFloat(val).toFixed(1));
            if (selectedElement) {
                selectedElement.css('opacity', val);
            }
        });

        // Image Upload
        $('#prop-image-upload').on('change', function(e) {
            var file = e.target.files[0];
            if (file && selectedElement) {
                var reader = new FileReader();
                reader.onload = function(event) {
                    selectedElement.html('<img src="' + event.target.result +
                        '" style="max-width: 100%; height: auto;">');
                    showNotification('Image Uploaded', 'Image has been added to the element',
                        'success');
                };
                reader.readAsDataURL(file);
            }
        });

        // Image URL
        $('#btn-apply-image').on('click', function() {
            var url = $('#prop-image-url').val();
            if (url && selectedElement) {
                selectedElement.html('<img src="' + url + '" style="max-width: 100%; height: auto;">');
                showNotification('Image Applied', 'Image has been added to the element', 'success');
            }
        });

        // Make table cells editable
        $(document).on('click', '.table-element td, .table-element th', function(e) {
            e.stopPropagation();
            $(this).attr('contenteditable', 'true');
            $(this).focus();
        });

        // Make list items editable
        $(document).on('click', '.list-element li', function(e) {
            e.stopPropagation();
            $(this).attr('contenteditable', 'true');
            $(this).focus();
        });

        // Load Student Profile Template
        $('#btn-load-student-profile').on('click', function() {
            if (hasUnsavedChanges && !confirm(
                    'Loading a template will discard unsaved changes. Continue?')) {
                return;
            }
            loadStudentProfileTemplate();
            hasUnsavedChanges = true; // Mark as changed after loading template
        });

        // Load Invoice Template
        $('#btn-load-invoice').on('click', function() {
            if (hasUnsavedChanges && !confirm(
                    'Loading a template will discard unsaved changes. Continue?')) {
                return;
            }
            loadInvoiceTemplate();
            hasUnsavedChanges = true; // Mark as changed after loading template
        });

        // Clear Canvas
        $('#btn-clear-canvas').on('click', function() {
            if (confirm('Are you sure you want to clear the canvas? This cannot be undone.')) {
                $('.canvas-element').remove();
                $('#canvas-placeholder').show();
                selectedElement = null;
                $('#no-selection').show();
                $('#element-properties').hide();
                elementCounter = 0;
                hasUnsavedChanges = true;
                showNotification('Canvas Cleared', 'All elements have been removed', 'info');
            }
        });

        // Load Student Profile Template Function
        function loadStudentProfileTemplate() {
            // Clear existing elements
            $('.canvas-element').remove();
            $('#canvas-placeholder').hide();

            // Background Card
            createTemplateElement('shape-element', {
                html: '',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    width: '700px',
                    height: '900px',
                    backgroundColor: '#f8f9fa',
                    border: '3px solid #4a9fd8',
                    borderRadius: '15px',
                    boxShadow: '0 4px 6px rgba(0,0,0,0.1)'
                }
            });

            // School Header Background
            createTemplateElement('shape-element', {
                html: '',
                css: {
                    position: 'absolute',
                    top: '50px',
                    left: '50px',
                    width: '700px',
                    height: '120px',
                    backgroundColor: '#4a9fd8',
                    border: 'none',
                    borderRadius: '15px 15px 0 0'
                }
            });

            // School Logo Placeholder
            createTemplateElement('image-element', {
                html: '<i class="ace-icon fa fa-graduation-cap fa-5x" style="color: white;"></i>',
                css: {
                    position: 'absolute',
                    top: '65px',
                    left: '80px',
                    padding: '15px',
                    border: '3px solid white',
                    cursor: 'move',
                    backgroundColor: '#4a9fd8',
                    textAlign: 'center',
                    borderRadius: '50%',
                    width: '90px',
                    height: '90px'
                }
            });

            // School Name
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="outline: none; display: inline-block; color: white; font-size: 28px; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">{{school_name}}</div>',
                css: {
                    position: 'absolute',
                    top: '70px',
                    left: '190px',
                    padding: '10px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // School Address
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="outline: none; display: inline-block; color: white; font-size: 14px;">{{school_address}}</div>',
                css: {
                    position: 'absolute',
                    top: '115px',
                    left: '190px',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Profile Picture Placeholder
            createTemplateElement('image-element', {
                html: '<i class="ace-icon fa fa-user fa-5x" style="color: #999;"></i><br><small style="color: #666;">Student Photo</small>',
                css: {
                    position: 'absolute',
                    top: '200px',
                    left: '300px',
                    padding: '30px',
                    border: '4px solid #4a9fd8',
                    cursor: 'move',
                    backgroundColor: 'white',
                    textAlign: 'center',
                    width: '200px',
                    height: '250px',
                    borderRadius: '10px'
                }
            });

            // Student Profile Title
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">STUDENT PROFILE</span>',
                css: {
                    position: 'absolute',
                    top: '480px',
                    left: '260px',
                    fontSize: '28px',
                    fontWeight: 'bold',
                    color: '#2c5282',
                    padding: '10px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    textAlign: 'center',
                    letterSpacing: '2px'
                }
            });

            // Student Information Table
            var studentInfoY = 540;
            var labelX = 120;
            var valueX = 350;
            var rowHeight = 45;

            // Student Name Label
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Student Name:</span>',
                css: {
                    position: 'absolute',
                    top: studentInfoY + 'px',
                    left: labelX + 'px',
                    fontSize: '16px',
                    fontWeight: 'bold',
                    color: '#333',
                    padding: '8px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Student Name Value
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="background: white; padding: 8px 15px; border-radius: 5px; outline: none; display: inline-block; min-width: 300px; border: 2px solid #e0e0e0;">{{student_name}}</div>',
                css: {
                    position: 'absolute',
                    top: studentInfoY + 'px',
                    left: valueX + 'px',
                    fontSize: '16px',
                    color: '#2c5282',
                    padding: '0',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Student ID Label
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Student ID:</span>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight) + 'px',
                    left: labelX + 'px',
                    fontSize: '16px',
                    fontWeight: 'bold',
                    color: '#333',
                    padding: '8px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Student ID Value
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="background: white; padding: 8px 15px; border-radius: 5px; outline: none; display: inline-block; min-width: 300px; border: 2px solid #e0e0e0;">{{student_id}}</div>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight) + 'px',
                    left: valueX + 'px',
                    fontSize: '16px',
                    color: '#2c5282',
                    padding: '0',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Class Label
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Class:</span>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight * 2) + 'px',
                    left: labelX + 'px',
                    fontSize: '16px',
                    fontWeight: 'bold',
                    color: '#333',
                    padding: '8px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Class Value
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="background: white; padding: 8px 15px; border-radius: 5px; outline: none; display: inline-block; min-width: 300px; border: 2px solid #e0e0e0;">{{class}}</div>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight * 2) + 'px',
                    left: valueX + 'px',
                    fontSize: '16px',
                    color: '#2c5282',
                    padding: '0',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Roll Number Label
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Roll Number:</span>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight * 3) + 'px',
                    left: labelX + 'px',
                    fontSize: '16px',
                    fontWeight: 'bold',
                    color: '#333',
                    padding: '8px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Roll Number Value
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="background: white; padding: 8px 15px; border-radius: 5px; outline: none; display: inline-block; min-width: 300px; border: 2px solid #e0e0e0;">{{roll_no}}</div>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight * 3) + 'px',
                    left: valueX + 'px',
                    fontSize: '16px',
                    color: '#2c5282',
                    padding: '0',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Date of Birth Label
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Date of Birth:</span>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight * 4) + 'px',
                    left: labelX + 'px',
                    fontSize: '16px',
                    fontWeight: 'bold',
                    color: '#333',
                    padding: '8px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Date of Birth Value
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="background: white; padding: 8px 15px; border-radius: 5px; outline: none; display: inline-block; min-width: 300px; border: 2px solid #e0e0e0;">{{dob}}</div>',
                css: {
                    position: 'absolute',
                    top: (studentInfoY + rowHeight * 4) + 'px',
                    left: valueX + 'px',
                    fontSize: '16px',
                    color: '#2c5282',
                    padding: '0',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Footer Line
            createTemplateElement('shape-element', {
                html: '',
                css: {
                    position: 'absolute',
                    top: '880px',
                    left: '80px',
                    width: '640px',
                    height: '3px',
                    backgroundColor: '#4a9fd8',
                    border: 'none'
                }
            });

            // Footer Text
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Issued on {{current_date}}</span>',
                css: {
                    position: 'absolute',
                    top: '900px',
                    left: '280px',
                    fontSize: '12px',
                    fontStyle: 'italic',
                    color: '#666',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            showNotification('Template Loaded', 'Student Profile template has been loaded successfully!',
                'success');
        }

        // Load Invoice Template Function
        function loadInvoiceTemplate() {
            // Clear existing elements
            $('.canvas-element').remove();
            $('#canvas-placeholder').hide();

            // Company Header
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">COMPANY NAME</span>',
                css: {
                    position: 'absolute',
                    top: '30px',
                    left: '30px',
                    fontSize: '28px',
                    fontWeight: 'bold',
                    color: '#2c5282',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Company Details
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">123 Business Street, City, State 12345<br>Phone: (123) 456-7890 | Email: info@company.com</span>',
                css: {
                    position: 'absolute',
                    top: '75px',
                    left: '30px',
                    fontSize: '11px',
                    color: '#666',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    lineHeight: '1.6'
                }
            });

            // INVOICE Title
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">INVOICE</span>',
                css: {
                    position: 'absolute',
                    top: '30px',
                    left: '550px',
                    fontSize: '32px',
                    fontWeight: 'bold',
                    color: '#2c5282',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Invoice Number
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="background: #e8f4f8; padding: 5px 10px; border-radius: 3px; font-family: monospace; outline: none; display: inline-block;">{{invoice_no}}</div>',
                css: {
                    position: 'absolute',
                    top: '80px',
                    left: '550px',
                    fontSize: '12px',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Date
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="outline: none; display: inline-block;">Date: {{current_date}}</div>',
                css: {
                    position: 'absolute',
                    top: '110px',
                    left: '550px',
                    fontSize: '12px',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Bill To Section
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">BILL TO:</span>',
                css: {
                    position: 'absolute',
                    top: '150px',
                    left: '30px',
                    fontSize: '12px',
                    fontWeight: 'bold',
                    color: '#2c5282',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            // Customer Info
            createTemplateElement('field-element', {
                html: '<div contenteditable="true" style="outline: none; display: inline-block;">{{student_name}}<br>{{class}} - {{section}}<br>Roll No: {{roll_no}}</div>',
                css: {
                    position: 'absolute',
                    top: '175px',
                    left: '30px',
                    fontSize: '12px',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    lineHeight: '1.6'
                }
            });

            // Invoice Table
            createTemplateElement('table-element', {
                html: '<table class="table table-bordered" style="margin:0; background: white; width: 100%;">' +
                    '<thead style="background: #2c5282; color: white;">' +
                    '<tr>' +
                    '<th style="padding: 10px; width: 50px;">#</th>' +
                    '<th style="padding: 10px;">Description</th>' +
                    '<th style="padding: 10px; width: 120px; text-align: right;">Amount</th>' +
                    '</tr>' +
                    '</thead>' +
                    '<tbody>' +
                    '<tr><td contenteditable="true" style="padding: 8px;">1</td><td contenteditable="true" style="padding: 8px;">Tuition Fee - Monthly</td><td contenteditable="true" style="padding: 8px; text-align: right;">$500.00</td></tr>' +
                    '<tr><td contenteditable="true" style="padding: 8px;">2</td><td contenteditable="true" style="padding: 8px;">Books & Materials</td><td contenteditable="true" style="padding: 8px; text-align: right;">$150.00</td></tr>' +
                    '<tr><td contenteditable="true" style="padding: 8px;">3</td><td contenteditable="true" style="padding: 8px;">Laboratory Fee</td><td contenteditable="true" style="padding: 8px; text-align: right;">$100.00</td></tr>' +
                    '<tr><td contenteditable="true" style="padding: 8px;">4</td><td contenteditable="true" style="padding: 8px;">Sports Fee</td><td contenteditable="true" style="padding: 8px; text-align: right;">$50.00</td></tr>' +
                    '</tbody>' +
                    '</table>',
                css: {
                    position: 'absolute',
                    top: '260px',
                    left: '30px',
                    width: '730px',
                    border: 'none',
                    padding: '0'
                }
            });

            // Totals Section
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Subtotal:<br>Tax (10%):<br><strong>Total:</strong></span>',
                css: {
                    position: 'absolute',
                    top: '460px',
                    left: '550px',
                    fontSize: '13px',
                    textAlign: 'right',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    lineHeight: '2'
                }
            });

            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">$800.00<br>$80.00<br><strong>$880.00</strong></span>',
                css: {
                    position: 'absolute',
                    top: '460px',
                    left: '680px',
                    fontSize: '13px',
                    textAlign: 'right',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    lineHeight: '2'
                }
            });

            // Payment Terms
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;"><strong>Payment Terms:</strong> Due within 30 days<br><strong>Payment Method:</strong> Cash, Check, or Online Transfer</span>',
                css: {
                    position: 'absolute',
                    top: '580px',
                    left: '30px',
                    fontSize: '11px',
                    color: '#666',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    lineHeight: '1.8'
                }
            });

            // Footer
            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Thank you for your business!</span>',
                css: {
                    position: 'absolute',
                    top: '680px',
                    left: '30px',
                    fontSize: '12px',
                    fontStyle: 'italic',
                    color: '#2c5282',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent',
                    width: '730px',
                    textAlign: 'center'
                }
            });

            // Signature Line
            createTemplateElement('shape-element', {
                html: '',
                css: {
                    position: 'absolute',
                    top: '640px',
                    left: '550px',
                    width: '200px',
                    height: '2px',
                    backgroundColor: '#333',
                    border: 'none'
                }
            });

            createTemplateElement('text-element', {
                html: '<span contenteditable="true" style="outline: none; display: inline-block;">Authorized Signature</span>',
                css: {
                    position: 'absolute',
                    top: '650px',
                    left: '580px',
                    fontSize: '10px',
                    color: '#666',
                    padding: '5px',
                    border: 'none',
                    backgroundColor: 'transparent'
                }
            });

            showNotification('Template Loaded', 'Invoice template has been loaded successfully!', 'success');
        }

        // Helper function to create template elements
        function createTemplateElement(type, options) {
            elementCounter++;
            var element = $('<div>', {
                class: 'canvas-element ' + type,
                'data-id': type + '-' + elementCounter,
                html: options.html || '',
                css: options.css || {}
            });

            // Add double-click for text elements
            if (type === 'text-element' || type === 'field-element') {
                element.on('dblclick', function(e) {
                    e.stopPropagation();
                    $(this).find('[contenteditable]').focus();
                });
            }

            $('#design-canvas').append(element);
            makeElementDraggable(element);
            makeElementSelectable(element);
        }

        // Load existing design if editing
        <?php if (isset($editDesign) && $editDesign && $editDesign['design_data']): ?>
            $(window).on('load', function() {
                setTimeout(function() {
                    loadExistingDesign();
                }, 500);
            });

            function loadExistingDesign() {
                try {
                    var designDataStr = <?= json_encode($editDesign['design_data']) ?>;
                    var designId = <?= $editDesign['id'] ?>;
                    var designTitle = '<?= addslashes($editDesign['title']) ?>';

                    // Parse the JSON data
                    var designData;
                    try {
                        designData = typeof designDataStr === 'string' ? JSON.parse(designDataStr) : designDataStr;
                    } catch (parseError) {
                        console.error('Failed to parse design data:', parseError);
                        showNotification('Error', 'This design has corrupted data. Please start with a template.',
                            'error');
                        $('#canvas-placeholder').show();
                        $('#canvas-placeholder').html(
                            '<div style="padding: 40px; text-align: center;">' +
                            '<i class="ace-icon fa fa-exclamation-triangle fa-4x" style="color: #f89406;"></i>' +
                            '<h3 style="margin-top: 20px; color: #f89406;">Design Data Corrupted</h3>' +
                            '<p>The design data for "' + designTitle + '" could not be loaded.</p>' +
                            '<p>This may happen if the design was not saved properly.</p>' +
                            '<div style="margin-top: 20px;">' +
                            '<button type="button" class="btn btn-primary btn-sm" onclick="$(\'#btn-load-student-profile\').click()">Load Student Profile Template</button> ' +
                            '<button type="button" class="btn btn-success btn-sm" onclick="$(\'#btn-load-invoice\').click()">Load Invoice Template</button>' +
                            '</div>' +
                            '</div>'
                        );
                        return;
                    }

                    // Clear existing elements
                    $('.canvas-element').remove();
                    $('#canvas-placeholder').hide();

                    if (designData && designData.elements && Array.isArray(designData.elements)) {
                        // Apply canvas settings
                        if (designData.canvas && designData.canvas.backgroundColor) {
                            $('#design-canvas').css('background-color', designData.canvas.backgroundColor);
                        }

                        // Render elements
                        designData.elements.forEach(function(elemData) {
                            elementCounter++;
                            var element = $('<div>', {
                                class: 'canvas-element ' + elemData.type,
                                'data-id': elemData.id || (elemData.type + '-' + elementCounter),
                                'data-field': elemData.field || '',
                                html: elemData.html || '',
                                css: elemData.css || {}
                            });

                            // Add event handlers based on element type
                            if (elemData.type === 'text-element' || elemData.type === 'field-element') {
                                element.on('dblclick', function(e) {
                                    e.stopPropagation();
                                    $(this).find('[contenteditable]').focus();
                                });
                            }

                            $('#design-canvas').append(element);
                            makeElementDraggable(element);
                            makeElementSelectable(element);
                        });

                        showNotification('Design Loaded', 'Design "' + designTitle + '" loaded for editing', 'success');
                    } else {
                        // Invalid data structure
                        showNotification('Warning', 'Design data is empty or invalid. Starting with blank canvas.',
                            'warning');
                        $('#canvas-placeholder').show();
                    }
                } catch (error) {
                    console.error('Error loading design:', error);
                    showNotification('Error', 'Failed to load design. Please try again or start with a template.',
                        'error');
                    $('#canvas-placeholder').show();
                }
            }
        <?php else: ?>
            // Auto-load Student Profile template on page load
            $(window).on('load', function() {
                setTimeout(function() {
                    loadStudentProfileTemplate();
                }, 500);
            });
        <?php endif; ?>

        // Notification function with fallback
        function showNotification(title, text, type) {
            if (typeof $.gritter !== 'undefined') {
                $.gritter.add({
                    title: title,
                    text: text,
                    class_name: 'gritter-' + type,
                    time: 2000
                });
            } else {
                // Fallback to alert or console
                console.log(title + ': ' + text);
                // Or you can use a simple alert
                // alert(title + '\n' + text);
            }
        }

        // Track changes
        $(document).on('input change',
            '.canvas-element [contenteditable], #properties-panel input, #properties-panel select',
            function() {
                if (!isSaving) {
                    hasUnsavedChanges = true;
                    $('#unsaved-indicator').fadeIn();
                }
            });

        // Track when elements are added or removed
        var originalAddElement = addTextElement;
        $(document).on('DOMNodeInserted DOMNodeRemoved', '#design-canvas', function() {
            if (!isSaving) {
                hasUnsavedChanges = true;
                $('#unsaved-indicator').fadeIn();
            }
        });

        // Warn before leaving with unsaved changes
        $(window).on('beforeunload', function(e) {
            if (hasUnsavedChanges && !isSaving) {
                var message = 'You have unsaved changes. Are you sure you want to leave?';
                e.returnValue = message;
                return message;
            }
        });

        // Handle back button click
        $('#btn-back').on('click', function(e) {
            if (hasUnsavedChanges && !isSaving) {
                if (!confirm('You have unsaved changes. Are you sure you want to leave?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Reset unsaved changes flag on successful save
        $(document).on('designSaved', function() {
            hasUnsavedChanges = false;
            isSaving = false;
            $('#unsaved-indicator').fadeOut();
        });

        // Help button - show keyboard shortcuts
        $('#btn-help').on('click', function() {
            var helpHtml = '<div style="text-align: left;">' +
                '<h4><i class="fa fa-keyboard-o"></i> Keyboard Shortcuts</h4>' +
                '<table class="table table-condensed" style="margin-top: 15px;">' +
                '<tr><td><kbd>Ctrl/Cmd + S</kbd></td><td>Save Design</td></tr>' +
                '<tr><td><kbd>Delete</kbd></td><td>Delete Selected Element</td></tr>' +
                '<tr><td><kbd>Esc</kbd></td><td>Deselect Element</td></tr>' +
                '<tr><td><kbd>Double Click</kbd></td><td>Edit Text/Field</td></tr>' +
                '<tr><td><kbd>Click + Drag</kbd></td><td>Move Element</td></tr>' +
                '</table>' +
                '<h5 style="margin-top: 20px;"><i class="fa fa-mouse-pointer"></i> Mouse Actions</h5>' +
                '<ul style="list-style: none; padding-left: 0;">' +
                '<li>• <strong>Single Click</strong> - Select element to edit properties</li>' +
                '<li>• <strong>Double Click</strong> - Edit text content directly</li>' +
                '<li>• <strong>Drag</strong> - Move element position</li>' +
                '</ul>' +
                '</div>';

            bootbox.dialog({
                title: 'Help & Shortcuts',
                message: helpHtml,
                buttons: {
                    ok: {
                        label: 'Got it!',
                        className: 'btn-primary btn-sm'
                    }
                }
            });
        });

        // Add hover effect for tree items
        $('#design-tree').on('mouseenter', '.tree-item', function() {
            $(this).css('background-color', '#f0f0f0');
        }).on('mouseleave', '.tree-item', function() {
            if (!$(this).hasClass('tree-selected')) {
                $(this).css('background-color', '');
            }
        });
    });
</script>

<style>
    .tree-selected {
        background-color: #e8f4f8 !important;
        font-weight: bold;
    }

    .tree-item {
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .tree-branch-header {
        cursor: pointer;
    }

    .tree-plus,
    .tree-minus {
        cursor: pointer;
    }

    .tree-plus:before {
        content: "\f0da";
        /* fa-caret-right */
    }

    .tree-minus:before {
        content: "\f0d7";
        /* fa-caret-down */
    }

    .tree-branch-children {
        padding-left: 20px;
    }

    #design-tree {
        margin: 0;
        padding: 10px;
    }

    #design-tree li {
        padding: 5px 0;
    }

    #design-tree .tree-label {
        padding: 3px 5px;
        border-radius: 3px;
        display: inline-block;
    }

    #design-tree .tree-item:hover .tree-label {
        background-color: #f5f5f5;
    }

    #design-tree .tree-selected .tree-label {
        background-color: #d4e9f7;
        font-weight: 500;
    }

    #design-tree .ace-icon {
        margin-right: 5px;
    }

    /* Canvas Element Styles */
    .canvas-element {
        user-select: none;
        transition: outline 0.2s;
        z-index: 1;
    }

    .canvas-element:hover {
        outline: 1px solid #ccc !important;
    }

    .canvas-element.element-selected {
        outline: 2px solid #4a9fd8 !important;
        z-index: 999;
    }

    .canvas-element [contenteditable="true"] {
        outline: none;
        cursor: text;
    }

    .canvas-element [contenteditable="true"]:focus {
        background-color: #fffef0;
    }

    #design-canvas {
        transform-origin: top center;
        transition: transform 0.2s ease;
    }

    .widget-toolbar .btn {
        margin-left: 5px;
    }

    /* Properties Panel */
    #properties-panel {
        max-height: 750px;
        overflow-y: auto;
    }

    #properties-panel::-webkit-scrollbar {
        width: 8px;
    }

    #properties-panel::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    #properties-panel::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    #properties-panel::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    #properties-panel .form-group {
        margin-bottom: 12px;
    }

    #properties-panel label {
        font-size: 11px;
        font-weight: 600;
        color: #555;
        margin-bottom: 4px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    #properties-panel hr {
        margin: 15px 0;
        border-color: #e5e5e5;
    }

    #properties-panel .properties-section h5 {
        margin-top: 0;
        margin-bottom: 12px;
        padding: 8px;
        background: linear-gradient(to right, #f0f7ff, transparent);
        border-left: 3px solid #4a9fd8;
    }

    .btn-group label.active {
        background-color: #5090c1 !important;
        color: white !important;
    }

    /* Make contenteditable more visible */
    [contenteditable="true"]:focus {
        background-color: #fffef0 !important;
        outline: 2px solid #4a9fd8 !important;
        outline-offset: 2px;
    }

    /* Improve color inputs */
    input[type="color"] {
        height: 34px;
        padding: 2px;
    }

    /* Table styles in canvas */
    .table-element table {
        font-size: 12px;
    }

    .table-element td,
    .table-element th {
        min-width: 50px;
        padding: 8px;
    }

    .table-element td[contenteditable="true"]:focus,
    .table-element th[contenteditable="true"]:focus {
        background-color: #fffef0;
        outline: 2px solid #4a9fd8;
    }

    /* List element styles */
    .list-element li[contenteditable="true"]:focus {
        background-color: #fffef0;
        outline: 1px solid #4a9fd8;
    }

    /* Tree view improvements */
    #design-tree .tree-branch-header:hover {
        background-color: #f5f5f5;
        border-radius: 3px;
    }

    /* Canvas improvements */
    #design-canvas {
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.15) !important;
    }

    .canvas-element {
        transition: all 0.2s ease;
    }

    /* Toolbar improvements */
    .widget-toolbar .btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .widget-toolbar .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    /* Loading template button */
    .template-actions {
        margin-bottom: 15px;
        padding: 10px;
        background: #f9f9f9;
        border-radius: 4px;
    }

    /* Better form controls */
    #properties-panel .form-control:focus {
        border-color: #4a9fd8;
        box-shadow: 0 0 0 0.2rem rgba(74, 159, 216, 0.25);
    }

    #properties-panel input[type="color"]:hover {
        cursor: pointer;
        transform: scale(1.05);
    }

    /* Print Styles */
    @media print {

        .main-container,
        .breadcrumbs,
        .widget-header,
        .widget-toolbar,
        #properties-panel,
        .design-options {
            display: none !important;
        }

        #design-canvas {
            width: 210mm !important;
            height: 297mm !important;
            box-shadow: none !important;
            transform: none !important;
        }

        .canvas-element {
            border: none !important;
            outline: none !important;
        }

        [contenteditable] {
            border: none !important;
            outline: none !important;
        }

        body {
            margin: 0;
            padding: 0;
        }

        @page {
            size: A4;
            margin: 0;
        }
    }
</style>

<div class="main-container ace-save-state" id="main-container">
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="index.php?r=site/index">Home</a>
                    </li>
                    <li>
                        <a href="index.php?r=documentation/index">Documentation</a>
                    </li>
                    <li class="active">Print Design Editor</li>
                </ul>
            </div>
            <div class="page-content">
                <div class="row">
                    <!-- Left Sidebar - Design Options -->
                    <div class="col-md-3">
                        <div class="widget-box">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title smaller">
                                    <i class="ace-icon fa fa-paint-brush"></i>
                                    Design Options
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-box widget-color-green2">


                                    <div class="widget-body">
                                        <div class="widget-main padding-8">
                                            <!-- Template Actions -->
                                            <div class="template-actions">
                                                <button type="button" class="btn btn-sm btn-primary btn-block"
                                                    id="btn-load-student-profile">
                                                    <i class="ace-icon fa fa-user"></i> Student Profile Template
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success btn-block"
                                                    id="btn-load-invoice" style="margin-top: 5px;">
                                                    <i class="ace-icon fa fa-file-text-o"></i> Invoice Template
                                                </button>
                                                <button type="button" class="btn btn-sm btn-warning btn-block"
                                                    id="btn-clear-canvas" style="margin-top: 5px;">
                                                    <i class="ace-icon fa fa-refresh"></i> Clear Canvas
                                                </button>
                                            </div>

                                            <ul id="design-tree" class="tree tree-unselectable" role="tree">

                                                <!-- Document Setup -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-file blue"></i>
                                                            <span class="tree-label">Document Setup</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-item" role="treeitem" data-action="page-size">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-square-o grey"></i>
                                                                <span class="tree-label">Page Size</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="orientation">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-rotate-right grey"></i>
                                                                <span class="tree-label">Orientation</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="margins">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-arrows-alt grey"></i>
                                                                <span class="tree-label">Margins</span>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <!-- Text Elements -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-font orange"></i>
                                                            <span class="tree-label">Text Elements</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-item" role="treeitem" data-action="add-text">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-plus-circle green"></i>
                                                                <span class="tree-label">Add Text Box</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-heading">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-plus-circle green"></i>
                                                                <span class="tree-label">Add Heading</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem"
                                                            data-action="add-paragraph">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-plus-circle green"></i>
                                                                <span class="tree-label">Add Paragraph</span>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <!-- Shapes & Graphics -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-shapes red"></i>
                                                            <span class="tree-label">Shapes & Graphics</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-item" role="treeitem"
                                                            data-action="add-rectangle">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-square-o blue"></i>
                                                                <span class="tree-label">Rectangle</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-circle">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-circle-o blue"></i>
                                                                <span class="tree-label">Circle</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-line">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-minus blue"></i>
                                                                <span class="tree-label">Line</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-arrow">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-arrow-right blue"></i>
                                                                <span class="tree-label">Arrow</span>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <!-- Media -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-image purple"></i>
                                                            <span class="tree-label">Media</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-item" role="treeitem" data-action="add-image">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-picture-o purple"></i>
                                                                <span class="tree-label">Add Image</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-logo">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-certificate purple"></i>
                                                                <span class="tree-label">Add Logo</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-icon">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-star purple"></i>
                                                                <span class="tree-label">Add Icon</span>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <!-- Codes -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-qrcode green"></i>
                                                            <span class="tree-label">Codes</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-item" role="treeitem" data-action="add-qrcode">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-qrcode grey"></i>
                                                                <span class="tree-label">QR Code</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-barcode">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-barcode grey"></i>
                                                                <span class="tree-label">Barcode</span>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <!-- Tables & Lists -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-table brown"></i>
                                                            <span class="tree-label">Tables & Lists</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-item" role="treeitem" data-action="add-table">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-table grey"></i>
                                                                <span class="tree-label">Add Table</span>
                                                            </span>
                                                        </li>
                                                        <li class="tree-item" role="treeitem" data-action="add-list">
                                                            <span class="tree-item-name">
                                                                <i class="ace-icon fa fa-list grey"></i>
                                                                <span class="tree-label">Add List</span>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <!-- Dynamic Fields -->
                                                <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                    <i class="icon-caret ace-icon tree-plus"></i>
                                                    <div class="tree-branch-header">
                                                        <span class="tree-branch-name">
                                                            <i class="ace-icon fa fa-database light-blue"></i>
                                                            <span class="tree-label">Dynamic Fields</span>
                                                        </span>
                                                    </div>
                                                    <ul class="tree-branch-children hidden" role="group">
                                                        <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                            <i class="icon-caret ace-icon tree-plus"></i>
                                                            <div class="tree-branch-header">
                                                                <span class="tree-branch-name">
                                                                    <i class="ace-icon fa fa-user blue"></i>
                                                                    <span class="tree-label">Student Info</span>
                                                                </span>
                                                            </div>
                                                            <ul class="tree-branch-children hidden" role="group">
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{student_name}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Student Name</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{student_id}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Student ID</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{class}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Class</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{roll_no}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Roll Number</span>
                                                                    </span>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                            <i class="icon-caret ace-icon tree-plus"></i>
                                                            <div class="tree-branch-header">
                                                                <span class="tree-branch-name">
                                                                    <i class="ace-icon fa fa-building blue"></i>
                                                                    <span class="tree-label">School Info</span>
                                                                </span>
                                                            </div>
                                                            <ul class="tree-branch-children hidden" role="group">
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{school_name}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">School Name</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{school_address}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">School
                                                                            Address</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{school_phone}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">School Phone</span>
                                                                    </span>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li class="tree-branch" role="treeitem" aria-expanded="false">
                                                            <i class="icon-caret ace-icon tree-plus"></i>
                                                            <div class="tree-branch-header">
                                                                <span class="tree-branch-name">
                                                                    <i class="ace-icon fa fa-dollar blue"></i>
                                                                    <span class="tree-label">Fee Info</span>
                                                                </span>
                                                            </div>
                                                            <ul class="tree-branch-children hidden" role="group">
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{fee_amount}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Fee Amount</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{receipt_no}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Receipt No</span>
                                                                    </span>
                                                                </li>
                                                                <li class="tree-item" role="treeitem"
                                                                    data-field="{{payment_date}}">
                                                                    <span class="tree-item-name">
                                                                        <span class="tree-label">Payment Date</span>
                                                                    </span>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Middle - Canvas Area -->
                    <div class="col-md-6">
                        <div class="widget-box">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-file-text-o"></i>
                                    Design Canvas
                                    <?php if (isset($editDesign) && $editDesign): ?>
                                        <span class="label label-warning" style="margin-left: 10px; font-size: 11px;">
                                            <i class="fa fa-edit"></i> Editing:
                                            <?= htmlspecialchars($editDesign['title']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="label label-success" style="margin-left: 10px; font-size: 11px;">
                                            <i class="fa fa-plus"></i> New Design
                                        </span>
                                    <?php endif; ?>
                                </h4>
                                <div class="widget-toolbar">
                                    <button type="button" class="btn btn-xs btn-info" id="btn-zoom-in">
                                        <i class="ace-icon fa fa-search-plus"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-info" id="btn-zoom-out">
                                        <i class="ace-icon fa fa-search-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-info" id="btn-fit-screen">
                                        <i class="ace-icon fa fa-expand"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-success" id="btn-save-design">
                                        <i class="ace-icon fa fa-save"></i> Save
                                    </button>
                                    <button type="button" class="btn btn-xs btn-primary" id="btn-print-design">
                                        <i class="ace-icon fa fa-print"></i> Print
                                    </button>
                                    <button type="button" class="btn btn-xs btn-danger" id="btn-delete-selected">
                                        <i class="ace-icon fa fa-trash"></i>
                                    </button>
                                    <a href="index.php?r=documentation/designs-list" class="btn btn-xs btn-purple"
                                        title="View all designs">
                                        <i class="ace-icon fa fa-th-large"></i> All Designs
                                    </a>
                                    <a href="index.php?r=documentation/index" class="btn btn-xs btn-default"
                                        id="btn-back">
                                        <i class="ace-icon fa fa-arrow-left"></i> Back
                                    </a>
                                    <button type="button" class="btn btn-xs btn-info" id="btn-help"
                                        title="Keyboard Shortcuts">
                                        <i class="ace-icon fa fa-question-circle"></i>
                                    </button>
                                    <span id="unsaved-indicator"
                                        style="display: none; margin-left: 10px; color: #f89406; font-size: 11px;">
                                        <i class="fa fa-circle"></i> Unsaved Changes
                                    </span>
                                </div>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main"
                                    style="min-height: 800px; background: #f5f5f5; overflow: auto;">
                                    <div id="design-canvas"
                                        style="width: 210mm; height: 297mm; background: white; margin: 20px auto; box-shadow: 0 0 10px rgba(0,0,0,0.2); position: relative;">
                                        <!-- Canvas content will be rendered here -->
                                        <div id="canvas-placeholder"
                                            style="padding: 20px; text-align: center; color: #999; padding-top: 140px;">
                                            <i class="ace-icon fa fa-paint-brush fa-5x"></i>
                                            <h3>Start designing by selecting elements from the left panel</h3>
                                            <p>Click on any element to add it to the canvas</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Properties Panel -->
                    <div class="col-md-3">
                        <div class="widget-box widget-color-blue2">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-sliders"></i> Element Properties
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-12">
                                    <div id="properties-panel">
                                        <div id="no-selection" class="alert alert-info" style="margin: 0;">
                                            <i class="ace-icon fa fa-info-circle"></i>
                                            Select an element to edit its properties
                                        </div>

                                        <div id="element-properties" style="display: none;">
                                            <!-- Text Properties -->
                                            <div class="properties-section text-properties">
                                                <h5 class="header blue bolder smaller">
                                                    <i class="ace-icon fa fa-font"></i> Text
                                                </h5>
                                                <div class="form-group">
                                                    <label>Font Family</label>
                                                    <select id="prop-font-family" class="form-control input-sm">
                                                        <option value="Arial">Arial</option>
                                                        <option value="Times New Roman">Times New Roman</option>
                                                        <option value="Courier New">Courier New</option>
                                                        <option value="Georgia">Georgia</option>
                                                        <option value="Verdana">Verdana</option>
                                                        <option value="Helvetica">Helvetica</option>
                                                        <option value="Calibri">Calibri</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Font Size (px)</label>
                                                    <input type="number" id="prop-font-size"
                                                        class="form-control input-sm" min="8" max="72" value="14">
                                                </div>
                                                <div class="form-group">
                                                    <label>Font Weight</label>
                                                    <select id="prop-font-weight" class="form-control input-sm">
                                                        <option value="normal">Normal</option>
                                                        <option value="bold">Bold</option>
                                                        <option value="lighter">Lighter</option>
                                                        <option value="bolder">Bolder</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Font Style</label>
                                                    <select id="prop-font-style" class="form-control input-sm">
                                                        <option value="normal">Normal</option>
                                                        <option value="italic">Italic</option>
                                                        <option value="oblique">Oblique</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Text Color</label>
                                                    <input type="color" id="prop-text-color"
                                                        class="form-control input-sm" value="#000000">
                                                </div>
                                                <div class="form-group">
                                                    <label>Text Align</label>
                                                    <div class="btn-group btn-group-sm" data-toggle="buttons">
                                                        <label class="btn btn-white btn-sm" data-align="left">
                                                            <input type="radio" name="text-align"> <i
                                                                class="ace-icon fa fa-align-left"></i>
                                                        </label>
                                                        <label class="btn btn-white btn-sm" data-align="center">
                                                            <input type="radio" name="text-align"> <i
                                                                class="ace-icon fa fa-align-center"></i>
                                                        </label>
                                                        <label class="btn btn-white btn-sm" data-align="right">
                                                            <input type="radio" name="text-align"> <i
                                                                class="ace-icon fa fa-align-right"></i>
                                                        </label>
                                                        <label class="btn btn-white btn-sm" data-align="justify">
                                                            <input type="radio" name="text-align"> <i
                                                                class="ace-icon fa fa-align-justify"></i>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>

                                            <!-- Image Properties -->
                                            <div class="properties-section image-properties" style="display: none;">
                                                <h5 class="header blue bolder smaller">
                                                    <i class="ace-icon fa fa-image"></i> Image
                                                </h5>
                                                <div class="form-group">
                                                    <label>Upload Image</label>
                                                    <input type="file" id="prop-image-upload"
                                                        class="form-control input-sm" accept="image/*">
                                                </div>
                                                <div class="form-group">
                                                    <label>Image URL</label>
                                                    <input type="text" id="prop-image-url" class="form-control input-sm"
                                                        placeholder="Or paste image URL">
                                                </div>
                                                <button type="button" id="btn-apply-image"
                                                    class="btn btn-sm btn-primary btn-block">
                                                    <i class="ace-icon fa fa-check"></i> Apply Image
                                                </button>
                                                <hr>
                                            </div>

                                            <!-- Position & Size -->
                                            <div class="properties-section">
                                                <h5 class="header blue bolder smaller">
                                                    <i class="ace-icon fa fa-arrows"></i> Position & Size
                                                </h5>
                                                <div class="row">
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>X (px)</label>
                                                            <input type="number" id="prop-x"
                                                                class="form-control input-sm" value="0">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>Y (px)</label>
                                                            <input type="number" id="prop-y"
                                                                class="form-control input-sm" value="0">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>Width (px)</label>
                                                            <input type="number" id="prop-width"
                                                                class="form-control input-sm" value="100">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>Height (px)</label>
                                                            <input type="number" id="prop-height"
                                                                class="form-control input-sm" value="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>

                                            <!-- Background & Border -->
                                            <div class="properties-section">
                                                <h5 class="header blue bolder smaller">
                                                    <i class="ace-icon fa fa-square"></i> Background & Border
                                                </h5>
                                                <div class="form-group">
                                                    <label>Background Color</label>
                                                    <input type="color" id="prop-bg-color" class="form-control input-sm"
                                                        value="#ffffff">
                                                </div>
                                                <div class="form-group">
                                                    <label>Border Width (px)</label>
                                                    <input type="number" id="prop-border-width"
                                                        class="form-control input-sm" min="0" max="20" value="1">
                                                </div>
                                                <div class="form-group">
                                                    <label>Border Style</label>
                                                    <select id="prop-border-style" class="form-control input-sm">
                                                        <option value="none">None</option>
                                                        <option value="solid">Solid</option>
                                                        <option value="dashed">Dashed</option>
                                                        <option value="dotted">Dotted</option>
                                                        <option value="double">Double</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Border Color</label>
                                                    <input type="color" id="prop-border-color"
                                                        class="form-control input-sm" value="#000000">
                                                </div>
                                                <div class="form-group">
                                                    <label>Border Radius (px)</label>
                                                    <input type="number" id="prop-border-radius"
                                                        class="form-control input-sm" min="0" max="100" value="0">
                                                </div>
                                            </div>

                                            <hr>

                                            <!-- Spacing -->
                                            <div class="properties-section">
                                                <h5 class="header blue bolder smaller">
                                                    <i class="ace-icon fa fa-th"></i> Spacing
                                                </h5>
                                                <div class="form-group">
                                                    <label>Padding (px)</label>
                                                    <input type="number" id="prop-padding" class="form-control input-sm"
                                                        min="0" max="50" value="10">
                                                </div>
                                                <div class="form-group">
                                                    <label>Opacity</label>
                                                    <input type="range" id="prop-opacity" class="form-control" min="0"
                                                        max="1" step="0.1" value="1">
                                                    <small class="text-muted">Value: <span
                                                            id="opacity-value">1.0</span></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>