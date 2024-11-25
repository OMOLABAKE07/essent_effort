<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark">{{
                    analytics.total_school
                      ? analytics.total_school.toLocaleString()
                      : 0
                  }}</span>
                  <span class="text-primary text-center"
                    >Total <br />
                    School</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark">{{
                    analytics.public_school
                      ? analytics.public_school.toLocaleString()
                      : 0
                  }}</span>
                  <span class="text-primary text-center"
                    >School <br />
                    (Public)</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark">{{
                    analytics.private_school
                      ? analytics.private_school.toLocaleString()
                      : 0
                  }}</span>
                  <span class="text-primary text-center"
                    >School <br />(Private)</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark">{{
                    analytics.total_student
                      ? analytics.total_student.toLocaleString()
                      : 0
                  }}</span>
                  <span class="text-primary text-center"
                    >Total <br />
                    Students</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark">{{
                    analytics.public_student
                      ? analytics.public_student.toLocaleString()
                      : 0
                  }}</span>
                  <span class="text-primary text-center"
                    >Student <br />
                    (Public)</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark">{{
                    analytics.private_student
                      ? analytics.private_student.toLocaleString()
                      : 0
                  }}</span>
                  <span class="text-primary text-center"
                    >Student <br />
                    (Private)</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="">
                <div class="widget-title text-center">
                  <span class="widget-numbers text-dark"
                    >₦{{
                      analytics.amount
                        ? Number(analytics.amount).toLocaleString()
                        : 0
                    }}</span
                  >
                  <span class="text-primary text-center"
                    >Amount <br />
                    Paid</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <transition name="fade" mode="out-in">
      <div>
        <div class="row">
          <div class="col-sm-12">
            <div class="mb-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                  </i>
                  Admissions
                </div>
                <div class="btn-actions-pane-right actions-icon-btn">
                  <div class="col-md-12 my-4">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Admissions</span>
                      </div>
                      <select
                        class="form-control custom"
                        v-model="form.admission"
                        @change="getAdmissionAnalytics"
                      >
                        <option value="">--select admission--</option>
                        <option
                          v-for="adm in admissions"
                          :value="adm.id"
                          :key="adm.id"
                        >
                          {{ adm.admission_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">LGA.</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filter.lga"
                        :disabled="!form.admission"
                        @change="getAdmissionAnalytics()"
                      >
                        <option value="" v-if="!form.admission">
                          Please select an admission
                        </option>
                        <option value="" v-else>-- choose one --</option>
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
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School Category.</span>
                      </div>
                      <select
                        :disabled="!form.admission"
                        class="form-control custom-select"
                        v-model="filter.school_category"
                        @change="getAdmissionAnalytics()"
                      >
                        <option value="" v-if="!form.admission">
                          Please select an admission
                        </option>
                        <option value="" v-else>-- choose one --</option>
                        <option value="public">Public</option>
                        <option value="a_private">A.Private</option>
                        <option value="u_private">U.Private</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Schools</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filter.school_id"
                        :disabled="!form.admission"
                        @change="getAdmissionAnalytics()"
                      >
                        <option value="" v-if="!form.admission">
                          Please select an admission
                        </option>
                        <option value="" v-else>-- choose one --</option>
                        <option
                          v-for="(sch, index) in schools"
                          :key="index"
                          :value="sch.id"
                        >
                          {{ sch.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Search</span>
                      </div>
                      <input
                        type="text"
                        placeholder="Search..."
                        class="form-control"
                        v-model="filter.search"
                      />
                      <div class="input-group-append">
                        <button
                          @click="getRegSchools()"
                          class="btn btn-success"
                        >
                          Fetch
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="h2" v-if="!form.admission">
                  <div class="alert alert-info text-center">
                    Please Select an Admission
                  </div>
                </div>
                <div class="scroll-area-lg" v-if="form.admission">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-bordered">
                    <tr>
                      <th>#</th>
                      <th>Basic Info</th>
                      <th>App Status</th>
                      <th>Payment Status</th>
                      <th>Amount</th>
                      <th>Action</th>
                    </tr>
                    <tr v-for="(app, index) in applicants" :key="app.id">
                      <th>{{ index + 1 }}</th>
                      <th>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="app.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  app.lname + " " + app.fname + " " + app.mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ app.gender }} {{ app.religion }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ app.learner_id }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th>
                        <div
                          class="menu-header-btn-pane pt-1"
                          v-if="app.form_submit_status == 'pending'"
                        >
                          <div class="badge badge-danger">
                            Application Not Completed
                          </div>
                        </div>
                        <div class="menu-header-btn-pane pt-1" v-else>
                          <div class="badge badge-success">
                            Application Completed
                          </div>
                        </div>
                      </th>
                      <th>{{ app.is_paid == "yes" ? "✔️" : "❌" }}</th>
                      <th>{{ app.amount }}</th>

                      <th>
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
                              <inertia-link
                                :href="'/admission/payment-history/' + app.id"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="dropdown-icon lnr-inbox"></i> View
                                Payment History
                              </inertia-link>
                            </div>
                            <div v-if="app.is_paid == 'yes'">
                              <inertia-link
                                :href="'/admission/client/ce/form/' + app.id"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="dropdown-icon lnr-inbox"></i> Edit
                                form
                              </inertia-link>
                            </div>
                            <div>
                              <button
                                type="button"
                                tabindex="1"
                                class="dropdown-item"
                                @click="getAgentInfo(app)"
                              >
                                <i class="dropdown-icon lnr-inbox"> </i
                                ><span>Login As</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </th>
                    </tr>
                  </table>
                  <!-- <div class="alert alert-info text-center">
                      <h3>No record found</h3>
                  </div> -->
                  <div class="card-footer border-0">
                    <pagination
                      :links="applicants.links"
                      v-on:fetchDataFrom="getNextPage($event)"
                    ></pagination>
                  </div>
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
    VueElementLoading,
  },
  data() {
    return {
      heading: "SCREENING TEST",
      subheading: "Payment Report",
      icon: "pe-7s-plane icon-gradient bg-tempting-azure",
      current_session: null,
      loading: false,
      applicants: {},
      filter: {
        lga: "",
        school_category: "",
        school_id: "",
      },
      analytics: {},
      history: {},
      localGovt: {},
      schools: {},
      form: {},
      admissions: {},
      analytics_loading: false,
    };
  },
  methods: {
    getNextPage(k) {
      this.getRegSchools(k);
    },

    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },

    // getBeceSchools(filters = null){
    //     let url = this.route('bece_reg_schools')
    //     axios.post(url, { filters: filters }).then((res) => {
    //         this.schools = res.data.data
    //     })
    // },

    getActiveAdmissions() {
      let url = this.route("admission.getActiveCeAdmissions");
      axios.get(url).then((res) => {
        this.admissions = res.data;
      });
    },

    getAdmissionAnalytics() {
      this.analytics_loading = true;
      let url = this.route("admission.getCeAdmissionAnalytics", {
        admission_id: this.form.admission,
      });
      axios
        .post(url, { filters: this.filter })
        .then((res) => {
          this.analytics = res.data.data;
          this.analytics_loading = false;
        })
        .catch((err) => {
          this.analytics_loading = false;
        });
    },

    getRegSchools(url = false) {
      this.loading = true;
      this.filter.admission_id = this.form.admission;
      let uri = url
        ? url
        : this.route("admission.client.ce.get_applicant_for_admin");
      axios
        .post(uri, { filter: this.filter, admission_id: this.form.admission })
        .then((res) => {
          this.applicants = res.data.data;
          this.loading = false;
        })
        .catch((er) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAgentInfo(data, url = null) {
      let uri = url ? url : route("admission.client.ce.get_agent_info");
      this.CeStudentloading = true;
      axios
        .post(uri, {
          agent_id: data.agent_user_id,
        })
        .then((res) => {
          this.doLoginAs(res.data);
        })
        .catch((err) => {
          this.CeStudentloading = false;
        })
        .finally(() => {
          this.CeStudentloading = false;
        });
    },

    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec.lname,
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
            data: rec,
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },

  mounted() {
    this.fetchMoestLgas();
    this.getActiveAdmissions();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
.widget-numbers {
  font-size: 16px !important;
  display: block;
}
.h2 {
  font-size: 24px !important;
}
</style>
