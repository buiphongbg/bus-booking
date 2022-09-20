const { createApp } = Vue
createApp({
    data() {
        let floatingBannerSetting = SETTINGS.floating_banner || {};
        return {
            textSize: {
                min: 13,
                max: 20
            },
            floatingBanner: {
                backgroundColor: floatingBannerSetting.background_color || '#000000',
                bookedTextColor: floatingBannerSetting.booked_text_color || '#000000',
                reservedTextColor: floatingBannerSetting.reserved_text_color || '#000000',
                textColor: floatingBannerSetting.text_color || '#000000',
                freeTextColor: floatingBannerSetting.free_text_color || '#000000',
                routeTextColor: floatingBannerSetting.route_text_color || '#000000',
                dateTextColor: floatingBannerSetting.date_text_color || '#000000',
                startTimeTextColor: floatingBannerSetting.start_time_text_color || '#000000'
            },
            floatingBannerTextFontSize: floatingBannerSetting.text_font_size || 14,
            floatingBannerBookedTextFontSize: floatingBannerSetting.booked_text_font_size || 14,
            floatingBannerReservedTextFontSize: floatingBannerSetting.reserved_text_font_size || 14,
            floatingBannerFreeTextFontSize: floatingBannerSetting.free_text_font_size || 14,
            floatingBannerRouteTextFontSize: floatingBannerSetting.route_text_font_size || 14,
            floatingBannerDateTextFontSize: floatingBannerSetting.date_text_font_size || 14,
            floatingBannerStartTimeTextFontSize: floatingBannerSetting.start_time_text_font_size || 14,
            stopEarningPoint: SETTINGS.stop_earning_point_from ? 1 : 0,
            stopEarningFrom: ''
        }
    },
    watch: {
        stopEarningPoint() {
            if (this.stopEarningPoint === 1) {
                setTimeout(function () {
                    $('.input-datepicker').datepicker();
                }, 200);
            }
        }
    },
    methods: {

    }
}).mount('#settings-form');
