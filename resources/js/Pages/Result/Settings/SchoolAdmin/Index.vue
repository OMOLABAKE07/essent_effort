<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Result Setup</li>
        </ol>
      </nav> -->

      <div v-if="setup == 'set'">
        <div class="col-md-12">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i>School Promotion Settings &nbsp; <b-badge href="#" variant="info" id="promotion" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'promotion'"
                  :placement="'right'"
                  title="School Promotion Settings"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>
            </div>
            <div class="card-body">
              <!-- <div class="row"> -->
                  <div class="col-md-12">
                    <promotion/>
                  </div>
              <!-- </div>       -->
            </div>
          </div>
        </div>
      </div>

      <div v-if="setup == 'not set'">
        <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
              <div class="row">
                  <div class="col-md-12">
                      <div class="alert alert-warning">
                        <p>Result is not configured yet for this school, click the <b>Sync Configuration</b> button below to synchronize result configurations</p>
                        <button class="btn btn-success" @click="syncConfig">Sync Configuration</button>
                      </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
      <!-- </div> -->

   </div>
 </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import ResultTemplates from '@/Pages/Result/Settings/ResultTemplates/ResultTemplates'
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import promotion from "./Promotion/Promotion"

import Trend from "vuetrend";


import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
  props: {

  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    ResultTemplates,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    promotion,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "EDUMOEST - Result Setup ",
    subheading:
      "Result Settings",
    icon: "vsm-icon pe-7s-tools",
    currentTab: 'tab1',
    loading: false,
    setup:String
  }},

  methods: {
    getData(data){
            if(data == true){
              this.loading =true;
              // this.loading =false;

            }else{
              this.loading = false;
            }
        },
    handleClick(newTab) {

        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;
        }
        if(tab == '2'){
            this.currentTab = newTab;
          }
        if(tab == '3'){
            this.currentTab = newTab;
          }
        if(tab == '4'){
            this.currentTab = newTab;
          }
        if(tab == '5'){
            this.currentTab = newTab;
          }
        if(tab == '6'){
            this.currentTab = newTab;
          }

        },
    checkSetup(){
      this.loading = true;
        axios
        .get("/result/admin/setup/check_setup")
        .then((res) => {
          this.setup = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    syncConfig (){
      this.loading = true;
        axios({
          method: 'get',
          url: this.$route("result.admin.setup.sync_setup"),
        })
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.loading  = false;
          this.checkSetup();
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch configuration data", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },

  created(){
      this.setup = 'set';
    // this.checkSetup();
  },
  mounted(){

  }
};
</script>
<style scoped>

</style>
