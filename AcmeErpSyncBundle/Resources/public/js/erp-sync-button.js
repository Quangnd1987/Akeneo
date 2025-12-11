define([
    'pim/form',
    'jquery',
    'oro/mediator'
], function (BaseForm, $, mediator) {

    return BaseForm.extend({
        className: 'AknButton AknButton--apply AknButton--small akeneo-sync-erp-btn',

        render: function () {
            this.$el.text('Đồng bộ sản phẩm từ ERP');

            this.$el.off('click').on('click', function () {
                mediator.trigger('pim:notification:show', {
                    type: 'info',
                    message: 'Đang đồng bộ sản phẩm từ ERP…'
                });

                $.ajax({
                    url: '/erp-sync/pull-products',
                    method: 'GET',
                    success: function () {
                        mediator.trigger('pim:notification:show', {
                            type: 'success',
                            message: 'Đồng bộ hoàn tất!'
                        });
                    },
                    error: function () {
                        mediator.trigger('pim:notification:show', {
                            type: 'error',
                            message: 'Đồng bộ thất bại!'
                        });
                    }
                });
            });

            return this;
        }
    });
});
