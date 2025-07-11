<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <!-- <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Uploads</li>
      </ol>
    </nav> -->
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <CaBreakDown :user="user" :grades="grades" :sessTermID="sessTermId"/>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import CaBreakDown from './CaBreakDown';

library.add(faTh);

export default {
  props:{
    user:Object,
    grades:Array,
    sessTermId: String
  },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        CaBreakDown : CaBreakDown,
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Result",
                subheading: "CA Scores",
                icon: "pe-7s-cloud-upload icon-gradient bg-tempting-azure",
                loading: false,
                my_modal: Object,
            }
    },

    methods: {
        closeMe(param) {
            this.$bvModal.hide(param);
        },
    },
    mounted(){
    }
};
</script>
<style scoped>
</style>
