<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div>
        <VueElementLoading :active="loading" text="Fetching.....this might take a while" spinner="line-scale" color="var(--primary)" />
        <div class="row">
        <div class="col">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
                <div class="widget-content p-0 w-100">
                    <div class="widget-content-outer">
                        <div class="widget-content-left">
                            <div class="text-dark text-center fsize-1"><b>Primary School</b></div>
                        </div>
                        <span class="text-dark">Total completed: {{report_data.Total_PRY_Live_schools}}</span>
                        <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                                <div class="widget-numbers mt-0 fsize-1 text-danger">{{calculatePacentage(report_data.Total_PRY_schools, report_data.Total_PRY_Live_schools)+'%'}}</div>
                            </div>
                            <div class="widget-content-right w-100">
                                <div class="progress-bar-xs progress">
                                    <div class="progress-bar bg-danger" role="progressbar" :aria-valuenow="calculatePacentage(report_data.Total_PRY_schools, report_data.Total_PRY_Live_schools)+'%'" aria-valuemin="0" aria-valuemax="100" :style="'width:'+calculatePacentage(report_data.Total_PRY_schools, report_data.Total_PRY_Live_schools)+'%'"></div>
                                </div>
                            </div>
                        </div>
                        <div class="widget-content-left fsize-1">
                            <div class="text-dark text-center"><b>Total {{report_data.Total_PRY_schools}} </b></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
                <div class="widget-content p-0 w-100">
                    <div class="widget-content-outer">
                        <div class="widget-content-left">
                            <div class="text-dark text-center fsize-1"><b>Junior Secondary School</b></div>
                        </div>
                        <span class="text-dark">Total completed: {{report_data.Total_JUN_Live_schools}}</span>
                        <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                                <div class="widget-numbers mt-0 fsize-1 text-alternate">{{calculatePacentage(report_data.Total_JUN_schools, report_data.Total_JUN_Live_schools)+'%'}}</div>
                            </div>
                            <div class="widget-content-right w-100">
                                <div class="progress-bar-xs progress">
                                    <div class="progress-bar bg-alternate" role="progressbar" :aria-valuenow="calculatePacentage(report_data.Total_JUN_schools, report_data.Total_JUN_Live_schools)+'%'" aria-valuemin="0" aria-valuemax="100" :style="'width:'+calculatePacentage(report_data.Total_JUN_schools, report_data.Total_JUN_Live_schools)+'%'"></div>
                                </div>
                            </div>
                        </div>
                        <div class="widget-content-left fsize-1">
                            <div class="text-dark text-center"><b>Total {{report_data.Total_JUN_schools}} </b></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
                <div class="widget-content p-0 w-100">
                    <div class="widget-content-outer">
                        <div class="widget-content-left">
                            <div class="text-dark text-center fsize-1"><b>Senior Secondary School</b></div>
                        </div>
                        <span class="text-dark">Total completed: {{report_data.Total_SEC_Live_schools}}</span>
                        <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                                <div class="widget-numbers mt-0 fsize-1 text-success">{{calculatePacentage(report_data.Total_SEC_schools, report_data.Total_SEC_Live_schools)+'%'}}</div>
                            </div>
                            <div class="widget-content-right w-100">
                                <div class="progress-bar-xs progress">
                                    <div class="progress-bar bg-success" role="progressbar" :aria-valuenow="calculatePacentage(report_data.Total_SEC_schools, report_data.Total_SEC_Live_schools)+'%'" aria-valuemin="0" aria-valuemax="100" :style="'width:'+calculatePacentage(report_data.Total_SEC_schools, report_data.Total_SEC_Live_schools)+'%'"></div>
                                </div>
                            </div>
                        </div>
                        <div class="widget-content-left fsize-1">
                            <div class="text-dark text-center"><b>Total {{report_data.Total_SEC_schools}} </b></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
                <div class="widget-content p-0 w-100">
                    <div class="widget-content-outer">
                        <div class="widget-content-left">
                            <div class="text-dark text-center fsize-1"><b>Combined Secondary School</b></div>
                        </div>
                        <span class="text-dark">Total completed: {{report_data.Total_COMB_Live_schools}}</span>
                        <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                                <div class="widget-numbers mt-0 fsize-1 text-info">{{calculatePacentage(report_data.Total_COMB_schools, report_data.Total_COMB_Live_schools)+'%'}}</div>
                            </div>
                            <div class="widget-content-right w-100">
                                <div class="progress-bar-xs progress">
                                    <div class="progress-bar bg-info" role="progressbar" :aria-valuenow="calculatePacentage(report_data.Total_COMB_schools, report_data.Total_COMB_Live_schools)+'%'" aria-valuemin="0" aria-valuemax="100" :style="'width:'+calculatePacentage(report_data.Total_COMB_schools, report_data.Total_COMB_Live_schools)+'%'"></div>
                                </div>
                            </div>
                        </div>
                        <div class="widget-content-left fsize-1">
                            <div class="text-dark text-center"><b>Total {{report_data.Total_COMB_schools}} </b></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Private school onboarding analysis
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="get_onboarding_report_data(filters)"
                    >
                      <option value="">-- choose type --</option>
                      <option
                        v-for="(lg, index) in localGovt"
                        :key="index"
                        :value="lg.id"
                      >
                        {{ lg.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type_id"
                      @change="set_showable(); get_onboarding_report_data(filters)"
                    >
                      <option value="">-- choose type --</option>
                      <option
                        v-for="(typ, index) in school_type"
                        :key="index"
                        :value="typ.id"
                      >
                        {{ typ.type }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input type="text" v-model="filters.search" class="form-control" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg" v-if="tenants.length">
                  <div class="table-responsive">
                      <table class="table table-striped table-bordered table-hover table-centered">
                      <thead>
                          <tr>
                              <th width="5%">#</th>
                              <th>School Details</th>
                              <th width="30%">Status</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr v-for="(sch, index) in tenants" :key="index" :class="(sch.status == 'Completed' )?'table-success' : 'table-danger'">
                          <td>{{index+1}}</td>
                          <td>
                              <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                  <img width="50" height="50" src="https://edutams.tasued.edu.ng/images/tams.jpeg" alt="" class="rounded" />
                                  </div>
                                  <div class="widget-content-left">
                                  <div  class="widget-heading">{{ sch.name }}</div>
                                  <div class="widget-subheading">
                                      {{ sch.lga +' LGA'}}
                                  </div>
                                  <div class="widget-subheading">
                                      {{sch.phone}}
                                  </div>
                                  </div>
                                  <div width="25" class="widget-content-right d-flex align-items-right">
                                  <div class="badge badge-danger mb-3">{{sch.schoolCode}}</div>
                                  <!-- <a :href="'/location/'+rpt.id" target="_blank" title="School's Geographical Location">
                                      <i class="vsm-icon fa fa-map-marker fa-2x ml-3" ></i>
                                  </a> -->
                                  </div>
                              </div>
                              </div>
                          </td>
                          <td>
                              <div
                                  class="mb-2 mr-2 badge"
                                  :class="(sch.status == 'Completed' )?'badge-success' : 'badge-danger'"
                                  >{{sch.status}}
                              </div>
                          </td>
                          </tr>
                      </tbody>
                      </table>
                  </div>
              </div>
              <div class="alert alert-info text-center" v-else>
                NO RECORD FOUND
              </div>
            </div>
            <!-- <div class="card-footer table-responsive">
              <pagination
                :links="report_data.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div> -->
          </div>
        </div>
      </div>
      </div>

    </transition>
  </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from '@/Layout/Components/Pagination'
import VueElementLoading from "vue-element-loading";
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
    Pagination,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Private School Onboarding Progress",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",

    loading: false,
    Loading: false,
    report_data:{},
    tenants:{},
    school_type: {},
    sesTermAll:{},
    localGovt: {},
    show_primary: true,
    show_junior: true,
    show_senior: true,
    col_span: 17,
    filters:{
      search:'',
      school_type_id:'',
      lga: ''
    }
  }),

  methods:{
    get_onboarding_report_data(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : 'https://edutams.net/api/edutams/stats'
        axios.post(uri, { filters: filters })
        .then(res => {
            this.report_data = res.data;
            this.tenants= res.data.Tenant_info
            this.loading = false;
    })
    .catch(err => {
        this.loading = false;
    })
    },
    getNextPage(k) {
        this.get_onboarding_report_data(this.filters, k)
    },

    getAllTerm(){
        this.Loading = true;
        axios
        .get(this.route('api.get_session_term'))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.Loading = false;
        });
    },
    getSchoolType() {
        var url = this.route('core.structure.school.type')
        axios
            .get(url)
            .then((res) => {
            this.school_type = res.data.data
            })
            .catch((err) => {})
    },
    fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },
    calculatePacentage(total, param){
        try {
           var tot = Math.floor(Math.round((100*Number(param)) / Number(total)))
            return tot ?? 0
        } catch (error) {
          // console.log(error);
        }

    },
    set_showable(){

      switch (this.filters.school_type_id) {
        case 1:
          this.show_primary = true;
          this.show_junior = false;
          this.show_senior = false;
          // console.log('filters is here',this.filters.school_type_id)
          this.col_span = 11
          break;
        case 2:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = false;
          this.col_span = 4
          break;
        case 3:
          this.show_primary = false;
          this.show_junior = false;
          this.show_senior = true;
          this.col_span = 4
          break;
        case 4:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 7
          break;

        default:
          this.show_primary = true;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 17
          break;
      }
    },

    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec[0].user.fname + ' ' + rec[0].user.mname + ' ' + rec[0].user.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: rec[0].user_id },
            onFinish: (page) => {
              location.href="/dashboard";

            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    doLoginAsForSchoolResult(rec) {
      this.$swal({
        icon: "info",
        title: "Login To View Class Result",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: rec[0].user_id },
            onFinish: (page) => {
              location.href="/result/reportsheet";

            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted(){
    this.fetchMoestLgas();
    this.getSchoolType();
    // this.getAllTerm();
    this.get_onboarding_report_data();
  }
};
</script>

<style>

.result_hover:hover{
  color:green;
}
</style>
