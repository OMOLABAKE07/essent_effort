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
                        @change="
                          getBeceSchools(filter);
                          getAdmissionAnalytics();
                        "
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
                        @change="
                          getBeceSchools(filter);
                          getAdmissionAnalytics();
                        "
                      >
                        <option value="" v-if="!form.admission">
                          Please select an admission
                        </option>
                        <option value="" v-else>-- choose one --</option>
                        <option value="public">Public</option>
                        <option value="aprivate">A.Private</option>
                        <option value="uprivate">U.Private</option>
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
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                    v-if="history.length"
                  >
                    <thead>
                      <tr>
                        <th width="2%">#</th>
                        <th width="30%">School Info</th>
                        <th width="10%">Transaction Batch ID</th>
                        <th width="10%">Amount (₦)</th>
                        <th width="10%">No. of Student</th>
                        <th width="10%">Price (₦)</th>
                        <th width="20%">Transaction Date</th>
                        <th width="5%">Status</th>
                        <th width="3%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(his, index) in history" :key="his.id">
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="his.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ his.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ his.lganame }}
                                </div>
                                <div class="widget-subheading">
                                  {{ his.type }} ({{ his.school_category }})
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ his.school_code }}
                                </div>
                                <div
                                  class="widget-content-left"
                                  v-if="his.longitude && his.latitude"
                                >
                                  <inertia-link
                                    :href="'/location/' + his.schid"
                                  >
                                    <span
                                      class="fa fa-map-marker fa-2x"
                                      title="View Location Google Map"
                                    ></span>
                                  </inertia-link>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>{{ his.batch_id }}</td>
                        <td>₦{{ his.amount.toLocaleString() }}</td>
                        <td>{{ his.no_of_student.toLocaleString() }}</td>
                        <td>₦{{ his.calculated_amount.toLocaleString() }}</td>
                        <td>{{ his.transaction_date }}</td>
                        <td>
                          <div
                            class="mb-2 mr-2 badge badge-pill"
                            :class="{
                              'badge-success': his.status == 'approved',
                              'badge-danger': his.status == 'declined',
                              'badge-secondary': his.status == 'pending',
                            }"
                          >
                            {{ his.status }}
                          </div>
                        </td>
                        <td>
                          <div
                            class="btn-actions-pane-right text-capitalize actions-icon-btn"
                          >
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
                                  v-if="his.status != 'approved'"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="checkStatus(his.batch_id)"
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Check Status</span>
                                </button>
                                <a
                                  type="a"
                                  v-if="his.status == 'approved'"
                                  tabindex="0"
                                  class="dropdown-item"
                                  target="_blank"
                                  :href="
                                    '../client/bece/receipt/' + his.batch_id
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Print Receipt</span>
                                </a>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="alert alert-info text-center" v-else>
                    <h3>No record found</h3>
                  </div>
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
      heading: "BECE",
      subheading: "Payment Report",
      icon: "pe-7s-plane icon-gradient bg-tempting-azure",
      current_session: null,
      loading: false,
      applicants: { data: [] },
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

    getBeceSchools(filters = null) {
      let url = this.route("bece_reg_schools");
      axios.post(url, { filters: filters }).then((res) => {
        this.schools = res.data.data;
      });
    },

    getActiveAdmissions() {
      let url = this.route("admission.getActiveAdmissions");
      axios.get(url).then((res) => {
        this.admissions = res.data;
      });
    },

    getAdmissionAnalytics() {
      this.analytics_loading = true;
      let url = this.route("admission.getAdmissionAnalytics", {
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
      let uri = url ? url : this.route("bece_registered_school_web");
      axios
        .post(uri, { filters: this.filter, admission_id: this.form.admission })
        .then((res) => {
          this.history = res.data.data;
          this.loading = false;
        })
        .catch((er) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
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
