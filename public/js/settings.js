const { createApp } = Vue
createApp({
    data() {
        return {
            textSize: {
                min: 13,
                max: 20
            },
            floatingBanner: {
                backgroundColor: SETTINGS.floating_banner.background_color || '#000000',
                bookedTextColor: SETTINGS.floating_banner.booked_text_color || '#000000',
                reservedTextColor: SETTINGS.floating_banner.reserved_text_color || '#000000',
                textColor: SETTINGS.floating_banner.text_color || '#000000',
                freeTextColor: SETTINGS.floating_banner.free_text_color || '#000000',
                routeTextColor: SETTINGS.floating_banner.route_text_color || '#000000',
                dateTextColor: SETTINGS.floating_banner.date_text_color || '#000000',
                startTimeTextColor: SETTINGS.floating_banner.start_time_text_color || '#000000'
            },
            floatingBannerTextFontSize: SETTINGS.floating_banner.text_font_size || 14,
            floatingBannerBookedTextFontSize: SETTINGS.floating_banner.booked_text_font_size || 14,
            floatingBannerReservedTextFontSize: SETTINGS.floating_banner.reserved_text_font_size || 14,
            floatingBannerFreeTextFontSize: SETTINGS.floating_banner.free_text_font_size || 14,
            floatingBannerRouteTextFontSize: SETTINGS.floating_banner.route_text_font_size || 14,
            floatingBannerDateTextFontSize: SETTINGS.floating_banner.date_text_font_size || 14,
            floatingBannerStartTimeTextFontSize: SETTINGS.floating_banner.start_time_text_font_size || 14
        }
    },
    mounted() {
        console.log(SETTINGS);
    },
    methods: {

    }
}).mount('#settings-form');
