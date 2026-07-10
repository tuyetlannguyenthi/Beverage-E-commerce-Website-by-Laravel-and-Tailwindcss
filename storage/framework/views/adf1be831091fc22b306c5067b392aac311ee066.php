<link rel="stylesheet" href="<?php echo e(asset('css/product-rich-content.css')); ?>">
<style>
    .cke { box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important; }
    .cke_top { background: #f8f9fa !important; border-bottom: 2px solid #dee2e6 !important; }
    .cke_toolgroup { background: transparent !important; border: none !important; }
    .cke_button { background: white !important; border: 1px solid #dee2e6 !important; margin: 2px !important; }
    .cke_button:hover { background: #e7f3ff !important; border-color: #0d6efd !important; }
    .cke_button_on { background: #0d6efd !important; border-color: #0d6efd !important; }
    .cke_contents { border: 2px solid #dee2e6 !important; background: white !important; }
</style>

<script src="<?php echo e(asset('vendor/ckeditor/ckeditor.js')); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof CKEDITOR === 'undefined') {
        console.error('CKEditor not loaded');
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const uploadUrl = '<?php echo e(route("admin.upload.ckeditor")); ?>?_token=' + csrfToken;

    const toolbarConfig = [
        ['Source', '-', 'Preview'],
        ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'],
        '/',
        ['Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat'],
        ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote'],
        ['JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'],
        '/',
        ['Link', 'Unlink', 'Anchor'],
        ['Image', 'Table', 'HorizontalRule', 'SpecialChar'],
        ['Styles', 'Format', 'Font', 'FontSize'],
        ['TextColor', 'BGColor']
    ];

    const editorConfig = {
        toolbar: toolbarConfig,
        filebrowserUploadUrl: uploadUrl,
        filebrowserUploadMethod: 'form',
        language: 'vi',
        contentsCss: ['<?php echo e(asset("css/product-rich-content.css")); ?>'],
        height: 500,
        allowedContent: true,
        extraAllowedContent: 'img[*]{*}(*); table[*]{*}(*); tr td th[*]{*}(*); figure figcaption[*]{*}(*);',
        enterMode: 1,
        shiftEnterMode: 2,
        removePlugins: 'exportpdf,maximize'
    };

    // Initialize content editor
    if (document.getElementById('content')) {
        CKEDITOR.replace('content', editorConfig);
    }

    // Initialize description editor
    if (document.getElementById('description')) {
        const descConfig = Object.assign({}, editorConfig, { height: 200 });
        CKEDITOR.replace('description', descConfig);
    }

    // Sync before submit
    window.syncProductEditors = function() {
        if (typeof CKEDITOR !== 'undefined') {
            for (var i in CKEDITOR.instances) {
                CKEDITOR.instances[i].updateElement();
            }
        }
    };

    document.addEventListener('submit', function(e) {
        if (e.target && e.target.tagName === 'FORM') {
            window.syncProductEditors();
        }
    }, true);
});
</script>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/partials/product-ckeditor.blade.php ENDPATH**/ ?>