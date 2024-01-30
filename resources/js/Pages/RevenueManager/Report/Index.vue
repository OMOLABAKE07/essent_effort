<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="pt-4">
            <div>
                <tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'" :tab-class="'tab-item'"
                    :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'" @onClick="handleClick" />

            </div>
            <div class="card">
                <div class="card-body">
                    <div class="col-md-12" v-if="currentTab === 'tab1'">
                        <Transaction />
                    </div>
                    <div class="col-md-12" v-if="currentTab === 'tab2'">
                        <Revenue />
                    </div>
                    <div class="col-md-12" v-if="currentTab === 'tab3'">
                        <PayHead />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/Layout/Components/Pagination";
import vSelect from 'vue-select'
import Tabs from 'vue-tabs-with-active-line';
import Transaction from './Transaction/Index.vue'
import Revenue from './Revenue/Index.vue'
import PayHead from './Payhead/Index.vue'
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i> Transaction Report.',
    value: 'tab1',
    disabled: false,
},
{
    title: '<i class="badge badge-pill badge-primary">2</i> Revenue Report.',
    value: 'tab2',
    disabled: false,
},
{
    title: '<i class="badge badge-pill badge-primary">3</i> PayHead Report.',
    value: 'tab3',
    disabled: false,
},
];
library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode,
)

export default {
    components: {
        PageTitle,
        Pagination,
        Tabs,
        'font-awesome-icon': FontAwesomeIcon,
        VueElementLoading,
        'v-select': vSelect,
        Transaction,
        Revenue,
        PayHead
    },
    data() {
        return {
            currentTab: 'tab1',
            tabs: TABS,
            heading: 'Finacial Report',
            subheading: 'This page show all transaction report',
            icon: 'fa fa-money icon-gradient bg-tempting-azure',

        }
    },
    methods: {
        handleClick(newTab) {
            var tab = newTab.replace('tab', '')
            if (tab == '1') {
                this.currentTab = newTab;
            }
            if (tab == '2') {
                this.currentTab = newTab;
            }
            if (tab == '3') {
                this.currentTab = newTab;
            }
        },

        getCurrent(data) {
            this.current = data
        },


        // method to get the next page of items
        getNextPage(k) {
            this.currentLink = k;
            this.getPaginatedSchoolTRansfer(this.filter, k)
        },

        setCurrentUser(user) {
            this.current_min_staff = user
        },
    },
    computed: {},
    mounted() {

    },
    layout: (h, page) => h(Main, [page]),
}
</script>

