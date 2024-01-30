<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">{{analytics.total}}</span>
                </div>
                <!-- <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{student_analytics.total_primary_male}}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{student_analytics.total_primary_female}}</span
                    ></span
                  >
                </div> -->
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total paid</span>
                  <span class="widget-numbers text-dark">{{analytics.total_paid}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total completed</span>
                  <span class="widget-numbers text-dark">{{analytics.total_completed}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Admissions
              </div>
              <div class="btn-actions-pane-right actions-icon-btn">
                  <a
                  v-if="filter.sch"
                      tabindex="0"
                      class="btn btn-primary"
                     :href="'/ce_applicant_list/'+filter.sch"
                    >
                      <i class="fa fa-print"> </i>
                      <span> Print List</span>
                    </a>
              </div>
                
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Has paid</span>
                    </div>
                    <select
                    class="form-control custom-select"
                    v-model="filter.is_paid"
                    @change="
                       getApplicants();
                    "
                  >
                    <option value="">-- choose one --</option>
                    <option
                      value="yes"
                    >
                     Yes
                    </option>
                      <option
                      value="no"
                    >
                     No
                    </option>
                  </select>
                  </div>
                </div>
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Has completed</span>
                    </div>
                     <select
                        class="form-control custom-select"
                        v-model="filter.is_completed"
                        @change="
                        getApplicants();
                        "
                    >
                        <option value="">-- choose one --</option>
                        <option
                        value="yes"
                        >
                        Yes
                        </option>
                        <option
                        value="no"
                        >
                        No
                        </option>
                  </select>
                  </div>
                </div>
                 <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Form Submit status</span>
                    </div>
                     <select
                        class="form-control custom-select"
                        v-model="filter.form_submit_status"
                        @change="
                        getApplicants();
                        "
                    >
                        <option value="">-- choose one --</option>
                        <option
                        value="pending"
                        >
                        Pending
                        </option>
                        <option
                        value="completed"
                        >
                        Completed
                        </option>
                  </select>
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <table class="table-responsive-sm table table-sm table-striped table-bordered table-hover" v-if="applicants.data.length">
                  <thead>
                    <tr>
                        <th>#</th>
                        <th>Form No.</th>
                        <th>Applicant info</th>
                        <th>Has paid</th>
                        <th>Has complete</th>
                        <th>Form Submit Status</th>
                        <th>Physical Challenge</th>
                        <!-- <th>Action</th> -->
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(appl, i) in applicants.data" :key="i">
                        <td>{{ i + 1}}</td>
                        <td>{{appl.form_number}}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img width="42" height="50" :src="appl.image" :alt="appl.lname" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{appl.lname + ' ' + appl.fname + ' ' + appl.mname}}</div>
                                    <div class="widget-subheading">
                                        {{ appl.gender }}
                                    </div>
                                    <div class="widget-subheading">
                                        {{ appl.address }}
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div >{{appl.dob}}</div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span 
                                class="badge" 
                                :class="{
                                    'badge-success': appl.is_paid == 'yes',
                                    'badge-danger': appl.is_paid == 'no',
                                }">
                                    {{appl.is_paid}}
                            </span>
                        </td>
                        <td>
                            <span 
                                class="badge" 
                                :class="{
                                    'badge-success': appl.is_completed == 'yes',
                                    'badge-danger': appl.is_completed == 'no',
                                }">
                                    {{appl.is_completed}}
                            </span>
                        </td>
                        <td>
                            <span 
                                class="badge" 
                                :class="{
                                    'badge-success': appl.form_submit_status == 'completed',
                                    'badge-warning': appl.form_submit_status == 'pending',
                                }"
                            >{{appl.form_submit_status}}</span>
                        </td>
                        <td>
                            <span>{{appl.physical_challeng == 0 ? 'No' : 'Yes'}}</span>
                            <div v-if="appl.physical_challeng == 1">
                                <span class="badge-pill badge badge-info m-2" v-for="(chl, i) in appl.physical_challeng_details" :key="i">
                                    {{chl ? chl : ''}}
                                </span>
                            </div>
                        </td>
                        <!-- <td>
                          <div class="btn-actions-pane-right actions-icon-btn">
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div>
                                <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="doLoginAs(stu.user_id, stu.fname)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Login in as</span>
                                </button>
                              </div>
                             
                            </b-dropdown>
                          </div>

                        </td> -->
                    </tr>
                  </tbody>
                </table>
                <div class="alert alert-info text-center" v-else>
                    <h3>No record found</h3>
                </div>
                <div class="card-footer border-0">
                 <pagination :links="applicants.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <!-- <b-modal id="create-card" size="lg" hide-footer title="Create Admission">
      <create :my_modal="this.$bvModal" :sessions="sessions" />
    </b-modal> -->
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <!-- <b-modal id="edit-session" size="lg" hide-footer title="Edit Session">
      <edit :my_modal="this.$bvModal" :sessions="sessions" :current_sess="current_session"  />
    </b-modal>
     <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <ChangeSchool :my_modal="this.$bvModal"  :applicant_id ="current_applicant_id" :id="current_id" @schoolChanged = "schoolChanged" />
    </b-modal> -->
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import PageTitle from "@/Layout/Components/PageTitle";
// import ChangeSchool from "../CE/partials/ChangeSchool.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import create from "./partials/Create";
import edit from "./partials/Edit";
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
import Pagination from "@/Layout/Components/Pagination";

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
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading
  },
  data () {
   return {
       heading: "Admissions",
        subheading: ".",
        icon: "pe-7s-plane icon-gradient bg-tempting-azure",
        current_session: null,
        loading : false,
        applicants: {data:[]},
        filter: {},
        analytics:{},
    } 
  },
  methods : {
    getApplicants(url = false) {
      this.loading = true;
      let uri = url ? url : route("admission.admin.paginated_applicants");
      axios
        .post(uri, {filter: this.filter})
        .then((res) => {
          this.applicants = res.data[0];
          this.analytics = res.data[1][0];
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k){
      this.getApplicants(k)
    },
    // getSchools(lga_id) {
    //   this.loading = true;
    //   let uri = "admissions/schools/"+lga_id;
    //   axios
    //     .get(uri)
    //     .then((res) => {
    //       this.schools = res.data;
    //     })
    //     .catch((err) => {
    //       console.log(err)
    //     })
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },
    // getCurrentData (form_number, id){
    //   this.current_applicant_id = form_number
    //   this.current_id = id
    //   console.log(this.current_id)
    // },
    // schoolChanged (){
    //     this.getApplicants(this.filter.sch)
    // },
   
    // setCurrentSession(sess) {
    //   this.current_session = sess;
    // },

  },
  
  mounted() {
    //this.filter.lga = this.lgas[0].id
    this.getApplicants();
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style>
</style>
