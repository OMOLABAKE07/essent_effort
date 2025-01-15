require("./bootstrap");

import Vue from "vue";
import "./plugins/vuetify";
import { App, plugin } from "@inertiajs/inertia-vue";
import PortalVue from "portal-vue";
import { InertiaProgress } from "@inertiajs/progress";
import VueMeta from "vue-meta";
import BootstrapVue from "bootstrap-vue";
import VueSweetalert2 from "vue-sweetalert2";
import VueChatScroll from "vue-chat-scroll";
import VueMask from "v-mask";
import { Form, HasError, AlertError } from "vform";
import VueHtmlToPaper from "vue-html-to-paper";
import VueCookies from "vue-cookies";
import VueGeoLocation from "vue-browser-geolocation";
import * as VueGoogleMaps from "vue2-google-maps";
import VueClipboard from "vue-clipboard2";

VueClipboard.config.autoSetContainer = true;
Vue.use(VueClipboard);
Vue.use(VueGoogleMaps, {
    load: {
        key: "AIzaSyDxdNT8VPS-fU6UkAF4sW4ICsDKbex0o6g",
        // key: "AIzaSyBkeM7Jy4UgopcDfBtJ4YBpLF2zJZYyyfw"
        libraries: "places" // This is required if you use the Autocomplete plugin
        // OR: libraries: 'places,drawing'
        // OR: libraries: 'places,drawing,visualization'
        // (as you require)

        //// If you want to set the version, you can do so:
        // v: '3.26',
    }
});
export const bus = new Vue();

import VueCountdownTimer from "vuejs-countdown-timer";
Vue.use(VueCountdownTimer);
Vue.use(plugin);
Vue.use(VueMeta);
Vue.use(BootstrapVue);
Vue.use(VueSweetalert2);
Vue.use(VueChatScroll);
Vue.use(VueMask);
Vue.use(VueGeoLocation);
window.Form = Form;
Vue.component(HasError.name, HasError);
Vue.component(AlertError.name, AlertError);
Vue.use(VueCookies);
Vue.use(require("vue-moment"));
Vue.component("pagination", require("laravel-vue-pagination"));

window.eventBus = new Vue();

InertiaProgress.init({
    // The delay after which the progress bar will
    // appear during navigation, in milliseconds.
    delay: 250,

    // The color of the progress bar.
    color: "#fbc2eb", //'#29d',

    // Whether to include the default NProgress styles.
    includeCSS: true,

    // Whether the NProgress spinner will be shown.
    showSpinner: true
});

Vue.use(VueMeta, {
    refreshOnceOnNavigation: true
});

Vue.filter("capitalize", function(value) {
    if (!value) return "";
    value = value.toString();
    return value.toUpperCase();
});

Vue.filter("adenumberlize", function(value) {
    if (value) {
        return Number(value).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        // return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    return 0;
});

const el = document.getElementById("app");

const options = {
    name: "_blank",
    specs: ["titlebar=yes", "scrollbars=yes"],
    styles: [
        "https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css",
        "https://unpkg.com/kidlat-css/css/kidlat.css"
    ]
};

const paymentGateway = require('./paymentGateway');

Vue.use(VueHtmlToPaper, options);

Vue.mixin({
    methods: {
        userHasPermission(perm) {
            let status = false;

            window._.forEach(this.$page.props.auth.permissions, function(
                value
            ) {
                if (perm == value.name) {
                    status = true;
                }
            });
            return status;
        },
        userHasRole(role) {
            let status = false;
            window._.forEach(this.$page.props.auth.roles, function(value) {
                if (role == value) {
                    status = true;
                }
            });
            return status;
        },

        route: window.route,

        has_permission(perm_name) {
            var response = this.$page.props.auth.permissions.filter(ele => {
                return ele.name == perm_name;
            });
            if (response.length) return true;
            return false;
        },
        makeSkoolPayPayment(data) {
            paymentGateway.payWithSkoolPay(data)
        },
        
        getLocation() {
            if (navigator.geolocation) {
                this.loading = true;
                navigator.geolocation.getCurrentPosition(success, error);
            } else {
                alert("Geolocation not supported");
            }
    
            function success(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                alert(latitude, longitude); 
            }
    
            function error() {
                alert("Unable to retrieve your location");
            }
        }
    }
});

new Vue({
    metaInfo: {
        titleTemplate: title => (title ? `OGSERA - ${title}` : "OGSERA")
    },
    render: h =>
        h(App, {
            props: {
                initialPage: JSON.parse(el.dataset.page),
                resolveComponent: name =>
                    import(`./Pages/${name}`).then(module => module.default)
            }
        })
}).$mount(el);
