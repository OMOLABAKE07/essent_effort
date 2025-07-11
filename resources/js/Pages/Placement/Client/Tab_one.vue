<template>
  <div>
    <div class="row">
      <div class="col-sm-12">
        <div class="row" v-if="analytics">
          <VueElementLoading
            :active="analyticsLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="col">
            <div class="card my-3 text-left">
              <table class="table table-borderless">
                <tr class="text-center">
                  <th>Public</th>
                  <th>Private</th>
                </tr>
                <tr class="text-center">
                  <th>
                    <b class="h4">{{ analytics.total_public }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.total_private }}</b>
                  </th>
                </tr>
              </table>
            </div>
          </div>
          <div class="col">
            <div class="card my-3 text-left">
              <table class="table table-borderless">
                <tr class="text-center">
                  <th>Male</th>
                  <th>Female</th>
                </tr>
                <tr class="text-center">
                  <th>
                    <b class="h4">{{ analytics.total_male }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.total_female }}</b>
                  </th>
                </tr>
              </table>
            </div>
          </div>
          <div class="col">
            <div class="card my-3 text-left">
              <table class="table table-borderless">
                <tr class="text-center">
                  <th>Admitted</th>
                  <th>Not Admitted</th>
                  <th>Overall Total</th>
                </tr>
                <tr class="text-center">
                  <th>
                    <b class="h4">{{ analytics.total_admitted }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.total_not_admitted }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.total_app }}</b>
                  </th>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="mb-3 card">
          <div class="card-header-tab card-header">
            <div
              class="
                card-header-title
                font-size-lg
                text-capitalize
                font-weight-normal
              "
            >
              <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
              Placement Registration for students
              <span
                class="position-absolute"
                style="right: 1%"
                v-if="has_permission('placement.admin')"
              >
                <button class="btn btn-primary" @click="print">
                  <i class="fa fa-print"></i> Print
                </button>
              </span>
            </div>
          </div>
          <div >
            <div class="col-md-12">
              <div>
                <div class="card-body">
                  <div class="row mb-3">
                    <div class="col-md-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Session</span>
                        </div>
                        <select
                          @change="getPaginatedStudents(filters)"
                          class="form-control custom-select"
                          v-model="filters.ses_id"
                        >
                          <option value="">-- Select --</option>
                          <option
                            v-for="ses_term in session"
                            :key="ses_term.id"
                            :value="ses_term.id"
                          >
                            {{ ses_term.session_name }}
                          </option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-2 mb-2">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Status</span>
                        </div>
                        <select
                          class="form-control custom-select"
                          v-model="filters.status"
                        >
                          <option value="">--Choose--</option>
                          <option value="admitted">Admitted</option>
                          <option value="not_admitted">Not Admitted</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3 mb-2">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Search</span>
                        </div>
                        <input
                          type="text"
                          v-model="filters.search"
                          class="form-control"
                        />
                      </div>
                    </div>
                    <div class="col-md-2 mb-2">
                      <button
                        @click="getPaginatedStudents(filters)"
                        type="button"
                        class="btn btn-success"
                      >
                        Search
                      </button>
                    </div>

                    <div class="col-md-2 mb-2">
                      <div class="text-right" v-if="school_info.cutoff">
                        <h6>
                          School Cutoff :
                          <span
                            class="badge badge-pills badge-primary p-2 cutoff"
                            >{{ school_info.cutoff }}</span
                          >
                        </h6>
                      </div>
                    </div>
                  </div>
                  <div class="">
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div class="table-responsive-sm" v-if="all_students">
                      <table
                        class="
                          table
                          table-bordered
                          table-sm
                          table-striped
                          table-hover
                        "
                      >
                        <thead>
                          <tr>
                            <th width="2%">#</th>
                            <th width="40%">Student Information</th>
                            <th width="8%" style="text-align: center">Score</th>
                            <th width="40%">Admitted to</th>
                            <!-- <th width="5%">Class</th> -->
                            <th width="5%">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr
                            v-for="(stu, index) in all_students.data"
                            :key="index"
                          >
                            <td>{{ index + 1 }}</td>
                            <td>
                              <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                    <img
                                      width="42"
                                      height="50"
                                      :src="stu.image"
                                      alt=""
                                      class="rounded"
                                    />
                                  </div>
                                  <div class="widget-content-left">
                                    <div class="widget-heading">
                                      {{
                                        stu.lname +
                                        " " +
                                        stu.fname +
                                        " " +
                                        stu.mname
                                      }}
                                    </div>
                                    <div class="widget-subheading">
                                      {{ stu.gendar }} {{ stu.religion }}
                                    </div>
                                  </div>
                                  <div
                                    class="widget-content-right"
                                    v-if="stu.userid"
                                  >
                                    <div class="badge badge-danger">
                                      {{ stu.userid }}
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                            <td>{{ stu.ce_score }}</td>
                            <td>
                              <div
                                class="widget-content p-0"
                                v-if="stu.admitted_school"
                              >
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                    <img
                                      width="42"
                                      height="50"
                                      :src="
                                        stu.admitted_school.school_logo
                                          ? stu.admitted_school.school_logo
                                          : 'https://edutams.tasued.edu.ng/images/tams.jpeg'
                                      "
                                      alt=""
                                      class="rounded"
                                    />
                                  </div>
                                  <div class="widget-content-left">
                                    <div class="widget-heading">
                                      {{ stu.admitted_school.school_name }}
                                    </div>
                                    <div class="widget-subheading">
                                      {{
                                        stu.admitted_school.lga.lganame + " LGA"
                                      }}
                                    </div>
                                    <div class="widget-subheading">
                                      {{ stu.admitted_school.school_type.type }}
                                    </div>
                                  </div>
                                  <div class="widget-content-right">
                                    <div class="badge badge-danger">
                                      {{ stu.admitted_school.school_code }}
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div v-else class="alert alert-danger">
                                Not Yet Admitted
                              </div>
                            </td>
                            <!-- <td>
                                                            <div v-if="stu.class_desc_name">
                                                                {{ stu.name }}
                                                                {{ stu.class_desc_name }}
                                                            </div>

                                                        </td> -->
                            <td>
                              <div
                                class="btn-actions-pane-right actions-icon-btn"
                                v-if="!stu.class_desc_name"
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
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        current = stu;
                                        admitToMySch(stu);
                                      "
                                    >
                                      <i class="dropdown-icon lnr-inbox"></i>
                                      <span>Admit to my school</span>
                                    </button>
                                  </div>
                                </b-dropdown>
                              </div>
                              <!-- <div class="badge badge-success" v-else>Placed</div> -->
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <div class="alert alert-info shadow-sm" v-else>
                      <h4>No records found</h4>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <pagination
                    :links="all_students.links"
                    v-on:fetchDataFrom="getNextPage($event)"
                  >
                  </pagination>
                </div>
                <!-- Modals -->
                <!-- <b-modal size="lg" id="admit_into_school" title="Admit Student" hide-footer>
                                    <AdmitIntoSchool :my_modal="$bvModal" @created="getPaginatedStudents(filters, currentLink)"
                                        :current="current" :lgas="lgas" />
                                </b-modal> -->
                <!--  -->

                <vue-easy-print tableShow ref="easyPrint" style="display: none">
                  <h4 class="text-uppercase text-center">
                    {{ $page.props.auth.school.school_name }} Placement List
                  </h4>
                  <table
                    class="
                      table table-bordered table-sm table-striped table-hover
                    "
                  >
                    <thead>
                      <tr>
                        <th width="2%">#</th>
                        <th width="40%">Student Information</th>
                        <th width="8%" style="text-align: center">Score</th>
                        <th width="40%">Admitted to</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(stu, index) in all_students.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="stu.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    stu.lname +
                                    " " +
                                    stu.fname +
                                    " " +
                                    stu.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.sex }} {{ stu.religion }}
                                </div>
                              </div>
                              <div
                                class="widget-content-right"
                                v-if="stu.userid"
                              >
                                <div class="badge badge-danger">
                                  {{ stu.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>{{ stu.ce_score }}</td>
                        <td>
                          <div
                            class="widget-content p-0"
                            v-if="stu.admitted_school"
                          >
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="
                                    stu.admitted_school.school_logo
                                      ? stu.admitted_school.school_logo
                                      : 'https://edutams.tasued.edu.ng/images/tams.jpeg'
                                  "
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ stu.admitted_school.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.admitted_school.lga.lganame + " LGA" }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.admitted_school.school_type.type }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ stu.admitted_school.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                          <div v-else class="alert alert-danger">
                            Not Admitted Yet
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </vue-easy-print>

                <!--  -->
              </div>

              <!-- <PlaceInto :session="session" :admission_session_recordd="admission_session_recordd"/> -->
              <!-- <div class="alert alert-info text-center"  >
                            <h4>This page is currently not active for placing student yet. Check back later </h4>
                          </div> -->
            </div>
          </div>
          <!--<div v-else class="card">-->
          <!--  <div class="card-body">-->
          <!--    <div class="alert alert-info">-->
          <!--      <h4>Admission for Placement is not open</h4>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--</div>-->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Place from "./place/index";
import PlaceInto from "./PlacedInto/index";
// import AdmitIntoSchool from "./Partials/AdmitIntoSchool.vue"
import vueEasyPrint from "vue-easy-print";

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
import Tabs from "vue-tabs-with-active-line";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);
const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  Place Student.',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  UnPlace Student.',
    value: "tab2",
    disabled: false,
  },
];
export default {
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Tabs,
    Place,
    PlaceInto,
    vueEasyPrint,
    // AdmitIntoSchool
  },
  props: ["migrate", "prev_ses_term", "admission_session_record"],
  data() {
    return {
      heading: "Placement",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      all_students: { data: [] },
      current: {},
      filters: {},
      currentTab: "tab1",
      tabs: TABS,
      lgas: {},
      analyticsLoading: false,
      currentLink: "",
      lgas: [],
      session: [],

      apply_status: false,
      admission_session_recordd: {},
      all_students: { data: [] },
      current: {},
      loading: false,
      session_term: [],
      school_info: [],
      analytics: {},
      admitted: "",
    };
  },
  methods: {
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    // method to get the next page of items
    // getNextPage(k) {
    //     this.currentLink = k;
    // },
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    print() {
      this.$refs.easyPrint.print();
    },

    getPaginatedStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.client.all_ce_applicants");
      let data = {
        filters: this.filters,
        unplaced: true,
      };
      axios
        .post(uri, data)
        .then((res) => {
          this.loading = false;
          this.all_students = res.data.data;
          this.analytics = res.data.analysis;
          //   console.log(this.all_students);
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink = k;
      this.getPaginatedStudents(this.filters, k);
    },
    getAdmissionSchoolCutOff(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.client.getSchoolCutoff");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loading = false;
          this.school_info = res.data;
          this.filters.cut_off_mark = this.school_info.cutoff;
          this.getPaginatedStudents(this.filters);
          //   this.getAnalytics(this.filters);
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("placements.client.ce_applicant_analytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loading = false;
          eventBus.$emit("placement_analytics_data", res.data);
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getActivePlacement() {
      axios
        .get(this.route("api.get_active_placement_admission"))
        .then((res) => {
          this.admission_session_recordd = res.data;
          this.filters.ses_id = this.admission_session_recordd.session_id;
          this.getAdmissionSchoolCutOff(this.filters);
          if (res.data == null) return (this.apply_status = false);
          if (res.data.status == "active" && res.data.apply_status == "active")
            return (this.apply_status = true);
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    //update applicants and placement table with the school id and set admiited class to null
    admitToMySch(data, filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.client.admitToMySch");
      axios
        .post(uri, { data })
        .then((res) => {
          this.loading = false;
          if (res.data.status == 200) {
            toastr.success("Student admitted successfully!!!");
            this.getPaginatedStudents(this.filters);
          } else {
            toastr.error("Unable to admit student");
          }
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  created() {
    eventBus.$on("placement_analytics_data", (data) => {
      this.analyticsLoading = false;
      //   this.analytics = data;
    });
    let $this = this;
    // eventBus.$on('printStdInfo', () => {
    //     $this.$refs.easyPrint.print();
    // })
  },
  mounted() {
    this.getActivePlacement();
    this.fetchMoestLgas();
    this.getAllSession();
    this.filters.ses_id = this.admission_session_recordd.session_id;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
.cutoff {
  font-size: 14px;
  border-radius: 50%;
}
</style>
