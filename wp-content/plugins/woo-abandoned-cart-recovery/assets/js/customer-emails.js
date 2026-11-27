jQuery(document).ready(function ($) {
    let modal = $('.vi-ui.modal'),
        exportPartBtn = $('.wacv-partial-export'),
        exportFullBtn = $('.wacv-full-export'),
        selectField = $('.wacv-select-export-field');

    const exportApp = {
        init() {
            this.exportPartial();
        },

        exportPartial() {
            let data = {action: 'wacv_export_customer_emails', nonce: wacvParams.nonce};

            exportPartBtn.on('click', () => {
                if (!confirm(wacvParams.confirmExport)) {
                    return;
                }
                data.type = 'partial';
                data.field = selectField.val();
                this.ajax(data);
            });
        },

        ajax(data) {
            $.ajax({
                url: wacvParams.ajaxURL,
                type: 'post',
                dataType: 'json',
                data: data,
                beforeSend(res) {
                },
                success(res) {
                    console.log(res);
                }
            });
        }

    };

    exportApp.init();
});