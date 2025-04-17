<template>
    <div>
        <div class="mt-2">
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        </div>

        <div>

            <div class="card">
                <div class="card-body">
                    <div class="mb-2">
                        <b class="text-danger" style="font-weight: 800; font-size: 20px">Inactive Account</b>
                    </div>
                    <div class="row alert-warning pl-3 py-3">
                        <span class="mr-3">
                            <i class="fa fa-exclamation-circle" style="font-size: 3rem; color: red;"></i>
                        </span>

                        <div style="line-height: 3px;">
                            <h5><b>Your account is inactive</b></h5>
                            <p>Kindly contact your <b>ZEO</b> to restore your account</p>
                        </div>
                    </div>
                </div>
            </div>


        </div>

    </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);

export default {
    components: {
        PageTitle,
        "font-awesome-icon": FontAwesomeIcon,
        "v-select": vSelect,

    },
    data() {
        return {
            heading: "Teacher's Manager",
            subheading: ".",
            icon: "pe-7s-user icon-gradient bg-tempting-azure",
            current_users: null,

        };
    },
    methods: {

    },
    computed: {},
    mounted() {

    },
    layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>