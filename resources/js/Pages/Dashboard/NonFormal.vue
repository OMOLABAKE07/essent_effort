<template>
    <div>

        <div class="pt-4">
            <tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'" :tab-class="'tab-item'"
                :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'" @onClick="handleClick" />
        </div>
        <Overview v-if="currentTab === 'tab1'" />
        <DistributionAnalysis v-if="currentTab === 'tab2'" />
    </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import Sparkline from "vue-sparklines";
import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import Tabs from 'vue-tabs-with-active-line'
import Overview from "./NonFormalPartials/Overview";
import DistributionAnalysis from "./NonFormalPartials/DistributionAnalysis";



import {
    faAngleDown,
    faArrowLeft,
    faArrowRight,
    faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
    components: {
        PageTitle,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        VueCircle,
        Sparkline,
        Tabs,
        Overview,
        DistributionAnalysis

    },
    data: () => ({
        heading: "",
        subheading: "",
        icon: "pe-7s-graph icon-gradient bg-ripe-malin",
        current: {},
        check_staff_transfer: {},
        currentTab: {},
        tabs: [
            {
                title:
                    '<i class="badge badge-pill badge-primary">1</i>  Overview.',
                value: 'tab1',
                disabled: false,
            },
            {
                title:
                    '<i class="badge badge-pill badge-primary">2</i> Distribution Analysis.',
                value: 'tab2',
                disabled: false,
            },

        ],
        currentTab: 'tab1',

    }),
    methods: {

        handleClick(newTab) {
            var tab = newTab.replace('tab', '')
            if (tab == '1') {
                this.currentTab = newTab
            }
            if (tab == '2') {
                this.currentTab = newTab
            };
        }
    }
}
</script>

<style scope>
.analytics-circle {
    width: 78px;
    border-radius: 50%;
    background: gray;
    height: 76px;
}

/* .btn-primary {
    background: blue;
  } */

.fixed_height {
    height: 360px;
}

.card-big {
    background: rgba(0, 0, 255, 0.801);
}

@media screen and (max-width: 700px) {
    .fixed_height {
        height: auto;
    }

    .analytics-circle {
        margin: 0 auto;
    }
}
</style>
