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
          :active="load_analytics"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">{{
                    applicant_analytics.total
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total paid</span>
                  <span class="widget-numbers text-dark">{{
                    applicant_analytics.total_paid
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_paid_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_paid_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total Form submit</span>
                  <span class="widget-numbers text-dark">{{
                    applicant_analytics.total_form_submit
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_form_submit_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_form_submit_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Completed</span>
                  <span class="widget-numbers text-dark">{{
                    applicant_analytics.total_completed
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_completed_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ applicant_analytics.total_completed_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Applicants
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-2">
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Sessions</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="session_id"
                      @change="
                        fetchAnalytics(filter);
                        getSchool(filter);
                        fetchParentApplicants(filter, admissions.id, false);
                      "
                    >
                      <option value="">--Choose LGA--</option>
                      <option
                        v-for="se in sessions"
                        :value="se.id"
                        :key="se.id"
                      >
                        {{ se.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filter.lga"
                      @change="
                        fetchAnalytics(filter);
                        getSchool(filter);
                        fetchParentApplicants(filter, admissions.id, false);
                      "
                    >
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filter.categories"
                      @change="
                        fetchAnalytics(filter);
                        getSchool(filter);
                        fetchParentApplicants(filter, admissions.id, false);
                      "
                    >
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filter.school_type"
                      @change="
                        fetchAnalytics(filter);
                        getSchool(filter);
                        fetchParentApplicants(filter, admissions.id, false);
                      "
                    >
                      <option value="">--Choose--</option>
                      <option
                        v-for="sch_t in school_type"
                        :value="sch_t.id"
                        :key="sch_t.id"
                      >
                        {{ sch_t.type }}
                      </option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Schools</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filter.schools"
                      @change="
                        fetchAnalytics(filter);
                        fetchParentApplicants(filter, admissions.id, false);
                      "
                    >
                      <option value="">--Choose--</option>
                      <option
                        v-for="sch in schools"
                        :value="sch.id"
                        :key="sch.id"
                      >
                        {{ sch.school_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Is paid</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      @change="
                        fetchParentApplicants(filter, admissions.id, false);
                        fetchAnalytics(filter);
                      "
                      v-model="filter.is_paid"
                    >
                      <option value="">--Choose--</option>
                      <option value="yes">Yes</option>
                      <option value="no">No</option>
                    </select>
                  </div>
                </div>
                <!--  -->
              </div>
              <div class="row" v-if="applicants.data.length">
                <VueElementLoading
                  :active="BeceStudentloading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="col-md-12">
                  <VueElementLoading
                    :active="BeceStudentloading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-bordered">
                    <tr>
                      <th>#</th>
                      <th>Basic Info</th>
                      <th>App Status</th>
                      <th>Payment Status</th>
                      <th>Action</th>
                    </tr>
                    <tr v-for="(app, index) in applicants.data" :key="app.id">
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
                                {{ app.userid }}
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
                                :href="
                                  '/admission/client/bece/payment-history/' +
                                  app.id
                                "
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="dropdown-icon lnr-inbox"></i> View
                                Payment History
                              </inertia-link>
                            </div>
                            <div>
                              <inertia-link
                                :href="'/admission/client/bece/form/' + app.id"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="dropdown-icon lnr-inbox"></i> Edit
                                form
                              </inertia-link>
                            </div>
                          </b-dropdown>
                        </div>
                      </th>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="row" v-else>
                <div class="col-12 alert alert-info text-center">
                  <h5>You have no Application created yet</h5>
                </div>
              </div>
              <div class="card-footer">
                <pagination
                  :links="applicants.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/Layout/Components/Pagination";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);
export default {
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data: () => ({
    heading: "Admin BECE Applications",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: false,
    BeceStudentloading: true,
    admission_id: "",
    applicants: { data: [] },
    admissions: {},
    session_id: 1,
    filter: {},
    applicant_analytics: {},
    school_type: [],
    lgas: [],
    load_analytics: false,
    schools: [],
  }),
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getSchoolType();
    this.getActiveBeceAdmission();
    axios
      .get("/api/state/lgas")
      .then((res) => {
        this.lgas = res.data;
      })
      .catch((err) => {})
      .finally(() => {});
    this.getSessions();
    this.session_id = this.$page.props.active_session.session_id;
  },
  methods: {
    getNextPage(k) {
      this.fetchParentApplicants(this.filter, this.admissions.id, k);
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data.filter(
            (el) => el.id == 2 || el.id == 4
          );
        })
        .catch((err) => {});
    },
    fetchParentApplicants(filter = null, id = null, url = false) {
      let uri = url
        ? url
        : this.route("admission.client.bece.get_applicant_for_admin");
      this.filter.session_id = this.session_id;

      this.BeceStudentloading = true;
      axios
        .post(uri, {
          admission_id: id,
          school_id: this.$page.props.auth.school.id,
          filter,
        })
        .then((res) => {
          this.applicants = res.data;
          this.BeceStudentloading = false;
        })
        .catch((err) => {
          this.BeceStudentloading = false;
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },
    fetchAnalytics(filter = null) {
      this.filter.session_id = this.session_id;
      this.load_analytics = true;
      axios
        .post(
          route("admission.client.bece.get_applicant_analytics_for_admin"),
          { filter: filter }
        )
        .then((res) => {
          this.applicant_analytics = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.load_analytics = false;
        });
    },
    getActiveBeceAdmission() {
      this.BeceStudentloading = true;
      axios
        .get(route("admission.getOpenedAdmissions", { id: 2 }))
        .then((res) => {
          this.admissions = res.data;
          this.fetchParentApplicants(this.filter, this.admissions.id, false);
          this.fetchAnalytics(this.filter);
          this.BeceStudentloading = false;
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },
    getSchool(filter = null) {
      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filter })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getSessions() {
      var url = this.route("core.structure.calendar.session.index");
      axios
        .get(url)
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {});
    },
  },
};
</script>

<style>
</style>
