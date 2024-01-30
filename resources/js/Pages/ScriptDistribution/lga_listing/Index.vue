<template>
    <div>
        <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
        <div class="content">
            <div class="main-card mb-3 card">
                <div class="card-header">
                    <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
                    LGA Mapping &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question"
                            aria-hidden="true"></i></b-badge>
                </div>
                <b-popover :target="'subTchManager'" :placement="'right'" title="Map Local Governments"
                    triggers="hover focus"
                    :content="'Kindly assign local governments to their respective local governments e.g Ijebu-Ode - Abeokuta North then click on save all.'">
                </b-popover>
                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-md-12">

                            <lga_mapping />

                        </div>
                    </div>
                </div>
                <div class="card-footer"></div>
            </div>
        </div>
    </div>
</template>

<script>
// import Main from '@/Layout/Wrappers/baseLayout'
// import PageTitle from '@/Layout/Components/PageTitle'
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import lga_mapping from './lga_mapping';


library.add(faTh);

export default {
    components: {
        // Main,
        // PageTitle,
        "font-awesome-icon": FontAwesomeIcon,
        "lga_mapping": lga_mapping
    },
    // layout: (h, page) => h(Main, [page]),
    data: () => ({
        // heading: "Local Government Mapping",
        // subheading: "Map local governments for script marking",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        loading: false,

        my_modal: Object,
    }),

    methods: {
        closeMe(param) {
            this.$bvModal.hide(param);
        },
    },
};
</script>
<style scoped></style>
