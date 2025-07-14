<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-2">
          <button @click="$bvModal.show('create-card')" class="widget-link-tag">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">Create Transfer</div>
            </div>
          </button>
        </div>
        <div class="col-sm-10">
          
          <div class="mb-3 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header-tab card-header">
              <div
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Applicants
              </div>
              <div class="btn-actions-pane-right">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Filter by Admission </span>
                  </div>
                  <select
                    name=""
                    id=""
                    class="form-control custom-select"
                    v-model="filter.admission_id"
                    @change="fetchParentApplicants(filter.admission_id)"
                    
                  >
                    <option value="">--Select LGA--</option>
                    <!-- <option :value="adm.id" v-for="adm in admissions" :key="adm.id">{{ adm.admission_name }}</option> -->
                  </select>
                </div>
              </div>
              
            </div>
            <div class="card-body">
              <div class="row" v-if="applicants != ''">
                <div
                  class="col-md-4"
                  v-for="(app) in applicants"
                  :key="app.id"
                >
                
                  <div class="card-shadow-primary card-border mb-3 card">
                    <div class="dropdown-menu-header">
                      <div class="dropdown-menu-header-inner bg-dark">
                        <div class="menu-header-content">
                          <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                            <div class="avatar-icon">
                              <img :src="app.image" alt="Avatar 5" />
                            </div>
                          </div>
                          <div>
                            <h5 class="menu-header-title">
                             <span style="font-size:11px;"> {{app.learner_id}}</span><br />
                              {{ app.lname }} {{ app.fname }} {{ app.mname }}
                            </h5>
                            <h6 class="menu-header-subtitle">
                              {{ app.form_number }}
                            </h6>
                            <h6 class="menu-header-subtitle">
                              {{ app.gender }}
                            </h6>
                          </div>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="app.form_submit_status == 'pending'"
                          >
                            <div class="badge badge-danger">
                              Application Not Completed
                            </div>
                          </div>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="app.form_submit_status == 'completed'"
                          >
                            <div class="badge badge-success mb-2">
                              Application Completed
                            </div>
                            
                          </div>
                            <div v-if="app.admitted_school_id > 0">
                              <div class="badge badge-success mb-2">
                                Admitted
                              </div>
                          </div>
                  
                        </div>
                      </div>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="app.form_submit_status == 'pending' && app.is_paid == 'yes'"
                    >
                      <inertia-link
                        v-if="app.apptype_name == 'Intra Transfer' || app.apptype_name =='Inter Transfer'"
                        class="btn-shadow btn-wide btn-pill btn btn-warning"
                        :href="'/admission/formtransfer?id=' + app.id"
                      >
                        Complete Application
                      </inertia-link> 
                       <inertia-link
                        v-else
                        class="btn-shadow btn-wide btn-pill btn btn-warning"
                        :href="'/admission/client/transfer/form/' + app.id"
                      >
                        Complete Application
                      </inertia-link>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="app.form_submit_status == 'pending' && app.is_paid == 'no'"
                    >
                      <button @click="makePayment(app)"
                        class="btn-shadow btn-wide btn-pill btn btn-info"
                        :href="'/admission/form?id=' + app.id"
                      >
                        Make Payment
                      </button>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                    >
                      <inertia-link
                        class="btn-shadow btn-wide btn-pill btn btn-info"
                        :href="'/admission/payment-history/' + app.id"
                      >
                        View Payment History
                      </inertia-link>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="app.form_submit_status == 'completed'"
                    >
                      <a
                        class="btn-shadow btn-sm btn-pill btn-block btn btn-dark mt-2"
                        :href="'/admission/client/ce/printform?id=' + app.id"
                        target="tabs"
                      >
                        Print Form
                      </a>
                      <inertia-link
                      v-if="!app.ce_score"
                        class="btn-shadow btn-wide btn-pill btn-block btn btn-info mt-2"
                        :href="'/admission/client/ce/form/' + app.id"
                      >
                        Edit Form
                        
                      </inertia-link>
                       <button
                        class="btn-shadow btn-wide btn-block btn-pill btn btn-secondary mt-2"
                        @click="$bvModal.show('change-school'); getCurrentData(app.form_number, app.id)"
                        v-if="!app.admitted_school_id "
                      >
                        Change School
                      </button>

                       <a
                       :href="'/ce_admission_letter/'+app.form_number"
                        class="btn-shadow btn-wide btn-pill btn btn-block btn-success mt-2"
                        v-if="app.admitted_school_id "
                      >
                        Print Admission Letter
                      </a>

                    </div>
                  </div>
                </div>
              </div>
              <div class="row" v-else>
                <div class="col-12 alert alert-info text-center">
                  <h5>You have no Application created yet</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-card"
      size="lg"
      hide-footer
      title="Create Transfer."
    >
      <createAcct :my_modal="this.$bvModal" :admission="admissions" @applicant-created="fetchParentApplicants(admissions.id)" />
    </b-modal>
    <!-- END create Application modal -->
     <!-- create Application modal -->
    <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <ChangeSchool :my_modal="this.$bvModal"  :applicant_id ="current_applicant_id" :id="current_id" @schoolChanged="schoolChanged" />
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import ChangeSchool from "./partials/ChangeSchool";
import VueElementLoading from "vue-element-loading";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faEdit,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faEdit);
export default {
  components: {
    PageTitle,
    createAcct,
    ChangeSchool,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data: () => ({
    heading: "Transfer Application",
    subheading: "Create and Manage Transfer Applications",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: false,
    admission_id: "",
    current_applicant_id: "",
    current_id: "",
    applicants: [],
    admissions: {},
    admission: {},
    filter: {},
  }),
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getActiveTransferAdmission();
    
  },
  methods: {
    fetchParentApplicants(id = null) {
      this.loading = true;
      axios
        .get( route('admission.client.transfer.get_applicant', {admission_id : id}))
        .then((res) => {
          this.applicants = res.data;
          // console.log(this.applicants)
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getActiveTransferAdmission(){
      axios
          .get(route('admission.getOpenedTransferAdmissions'))
          .then((res) => {
            this.admissions = res.data;
            this.fetchParentApplicants(this.admissions.id);
          })
          .catch((err) => {
            this.$swal("Error", "Network Issuerr.Pls try again ", "error");
          })
          .finally(() => { this.loading = false })
    },
       makePayment(data){
       this.$inertia
        .post("/payment/make_payment_transfer", data)
        .then((res) => {
          this.applicants = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    
    getCurrentData (applicant_id, id){
      this.current_applicant_id = applicant_id
      this.current_id = id
    },

     schoolChanged (){
       this.$inertia.visit('/ce')
    },
  },
};
</script>

<style>
</style>
