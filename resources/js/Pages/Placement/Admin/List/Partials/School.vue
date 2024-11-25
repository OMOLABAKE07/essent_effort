<template>
  <div>
    <div class="row">
      <VueElementLoading
        :active="analyticsLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="col-md-6">
        <div
          class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
        >
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <strong class="text-dark">Public Schools</strong>
                </div>
              </div>
              <span class="text-dark"
                >Placement: (
                <strong
                  >{{
                    Number(analytics.publicQuota).toLocaleString()
                  }}
                  Learners</strong
                >
                )</span
              >
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-success">
                    {{
                      calculatePercentage(
                        analytics.public,
                        analytics.publicQuota
                      )
                    }}%
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div
                      class="progress-bar bg-success"
                      role="progressbar"
                      :aria-valuenow="
                        calculatePercentage(
                          analytics.public,
                          analytics.publicQuota
                        ) + '%'
                      "
                      aria-valuemin="0"
                      aria-valuemax="100"
                      :style="
                        'width:' +
                        calculatePercentage(
                          analytics.public,
                          analytics.publicQuota
                        ) +
                        '%'
                      "
                    ></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <span class="text-dark">
                    <strong
                      >Quota : (
                      {{ Number(analytics.public).toLocaleString() }} )</strong
                    >
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div
          class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
        >
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <strong class="text-dark">Private Schools</strong>
                </div>
              </div>
              <span class="text-dark"
                >Placement: (
                <strong
                  >{{
                    Number(analytics.privateQuota).toLocaleString()
                  }}
                  Learners</strong
                >
                )</span
              >
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-success">
                    {{
                      calculatePercentage(
                        analytics.private,
                        analytics.privateQuota
                      )
                    }}%
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div
                      class="progress-bar bg-success"
                      role="progressbar"
                      :aria-valuenow="
                        calculatePercentage(
                          analytics.private,
                          analytics.privateQuota
                        ) + '%'
                      "
                      aria-valuemin="0"
                      aria-valuemax="100"
                      :style="
                        'width:' +
                        calculatePercentage(
                          analytics.private,
                          analytics.privateQuota
                        ) +
                        '%'
                      "
                    ></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <span class="text-dark">
                    <strong
                      >Quota : (
                      {{ Number(analytics.private).toLocaleString() }} )</strong
                    >
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 col-lg-12 col-xl-12">
        <div class="mb-3 card">
          <div class="card-header-tab card-header">
            <div
              class="card-header-title font-size-lg text-capitalize font-weight-normal"
            >
              <i
                class="header-icon lnr-apartment mr-3 text-muted opacity-6"
              ></i>
              School Quota Information
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3 px-4 my-4">
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Sessions</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.session_id"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">--Choose LGA--</option>
                    <option v-for="se in sessions" :value="se.id" :key="se.id">
                      {{ se.session_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">LGA</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.lga"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">-- choose one --</option>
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
              <!--  -->
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_type_id"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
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
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Cat.</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_category"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">-- choose type --</option>
                    <option value="public">Public</option>
                    <option value="aprivate">A.Private</option>
                    <option value="uprivate">U.Private</option>
                  </select>
                </div>
              </div>
              <!-- <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Quota Status</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.status"
                    @change="
                       getPaginatedSchools(filters); getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">-- choose status --</option>
                    <option value="used">Used</option>
                    <option value="unused">Unused</option>
                  </select>
                </div>
              </div> -->
              <!--  -->
              <div class="col-md-6">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Search School</span>
                  </div>
                  <input
                    type="text"
                    v-model="filters.search"
                    class="form-control"
                    id=""
                    @keyup="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                    placeholder="Search by school name"
                  />
                </div>
              </div>
              <!-- <div class="col-md-2 my-3">
                <b-dropdown
                  no-flip
                  text="Export Data"
                  class="mb-2 mr-2"
                  variant="primary"
                >
                  <button
                    type="button"
                    tabindex="0"
                    class="dropdown-item"
                    @click="excelExport(filters)"
                  >
                    As Excel
                  </button>
                </b-dropdown>
              </div> -->
            </div>
            <div class="table-responsive-sm">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <table
                class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                v-if="schools.data.length"
              >
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="40%">School Details</th>
                    <th width="35%" class="text-center">Quota Info</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, index) in schools.data" :key="index">
                    <td class="text-muted">{{ index + 1 }}</td>
                    <td>
                      <div class="widget-content p-0">
                        <div class="widget-content-wrapper">
                          <div class="widget-content-left mr-3">
                            <img
                              width="42"
                              height="50"
                              :src="dt.school_logo"
                              alt=""
                              class="rounded"
                            />
                          </div>
                          <div class="widget-content-left">
                            <div class="widget-heading">
                              {{ dt.school_name }} {{ dt.lga.lganame }}
                            </div>
                            <div class="widget-subheading">
                              {{ dt.school_category }} ({{
                                dt.school_category
                              }})
                            </div>
                          </div>
                          <div class="widget-content-right">
                            <div class="badge badge-danger">
                              {{ dt.school_code }}
                            </div>
                            <div
                              class="widget-content-left"
                              v-if="dt.longitude && dt.latitude"
                            >
                              <inertia-link :href="'/location/' + dt.schid">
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

                    <td class="text-center">
                      <div class="d-flex justify-content-between">
                        <div class="">
                          Quota:
                          <p>
                            <span class="badge badge-success">{{
                              dt.placement_quotas.length &&
                              dt.placement_quotas[0].quota
                            }}</span>
                          </p>
                        </div>
                        <div class="">
                          Used:
                          <p>
                            <span class="badge badge-secondary">{{
                              calculateQuotas(
                                dt.student_placement_secondary.length,
                                dt.student_placement.length
                              )
                            }}</span>
                          </p>
                        </div>
                        <div class="">
                          Available:
                          <p>
                            <span class="badge badge-danger">{{
                              dt.placement_quotas.length &&
                              Number(dt.placement_quotas[0].quota) -
                                calculateQuotas(
                                  dt.student_placement_secondary.length,
                                  dt.student_placement.length
                                )
                            }}</span>
                          </p>
                        </div>
                      </div>
                    </td>
                    <td class="">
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
                              @click="
                                $bvModal.show('showStudents'), (current = dt)
                              "
                              v-if="dt.student_placement_secondary.length"
                            >
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span>View students </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
              <div class="alert alert-info" v-else>
                <h5>No Record Found</h5>
              </div>
            </div>
          </div>

          <div class="card-footer table-responsive">
            <pagination
              :links="schools.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination>
          </div>
        </div>
      </div>
    </div>
    <!-- MODALS -->
    <b-modal
      id="showStudents"
      size="xl"
      :title="`List of students placed to ${current.school_name}`"
      hide-footer
    >
      <div class="card">
        <div class="card-body">
          <div
            class="table-responsive-sm"
            v-if="current.student_placement_secondary.length"
          >
            <VueElementLoading
              :active="loading2"
              spinner="line-scale"
              color="var(--primary)"
            />
            <h6 style="float: right">
              Total Placed
              <span class="badge badge-info">{{
                current.student_placement_secondary.length
              }}</span>
            </h6>
            <table
              class="table table-bordered table-sm table-striped table-hover"
            >
              <thead>
                <tr>
                  <th>#</th>
                  <th style="width: 25%">Student Information</th>
                  <th style="width: 34%">Primary School</th>
                  <th style="width: 34%">Placed To</th>
                  <!-- <th width="5%">Action</th> -->
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(stu, index) in current.student_placement_secondary"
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
                            :src="stu.user.image"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{
                              stu.user.lname +
                              " " +
                              stu.user.fname +
                              " " +
                              stu.user.mname
                            }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.user.sex }} {{ stu.user.religion }}
                          </div>
                        </div>
                        <div
                          class="widget-content-right"
                          v-if="stu.user.userid"
                        >
                          <div class="badge badge-danger">
                            {{ stu.user.userid }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td>
                    <div
                      class="widget-content p-0"
                      v-if="stu.primary_school != null"
                    >
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="stu.primary_school.school_logo"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.primary_school.school_name }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.primary_school.lga.lganame + " LGA" }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.primary_school.school_type.type }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ stu.primary_school.school_code }}
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="alert alert-danger" v-else>
                      <p>No placement found</p>
                    </div>
                  </td>
                  <td>
                    <div
                      class="widget-content p-0"
                      v-if="stu.secondary_school != null"
                    >
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="stu.secondary_school.school_logo"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.secondary_school.school_name }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.secondary_school.lga.lganame + " LGA" }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.secondary_school.school_type.type }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ stu.secondary_school.school_code }}
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="alert alert-danger" v-else>
                      <p>No placement found</p>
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
                              @click="
                              
                              passCurrent(stu)
                              "
                          >
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span>Change student placement</span>
                          </button>
                          </div>
                          
                      </b-dropdown>
                    </div>
                  </td> -->
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import ImageUpload from "@/Layout/Components/ImageUpload";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  props: {
    localGovt: Array,
  },
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
  },
  layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      schools: { data: [] },
      schools2: { data: [] },
      analytics: {},
      filters: { lga: "" },
      school_type: {},
      sessions: {},
      school_adm_cat: {},
      loading: false,
      analyticsLoading: false,
      current: { student_placement_secondary: [] },
      loading2: false,
    };
  },
  methods: {
    getQuotaStatus(paramStatus) {
      var mySchools = [];
      if (paramStatus != "") {
        if (paramStatus == "used") {
          this.schools2.data.forEach((dt) => {
            if (
              this.calculateQuotas(
                dt.student_placement_secondary.length,
                dt.student_placement.length
              ) > 0
            )
              mySchools.push(dt);
          });
        } else {
          this.schools2.data.forEach((dt) => {
            if (
              this.calculateQuotas(
                dt.student_placement_secondary.length,
                dt.student_placement.length
              ) < 1
            )
              mySchools.push(dt);
          });
        }
        this.schools.data = mySchools;
      }
    },
    calculatePercentage(totalApplicant, totalUploadedFor) {
      var tot = Math.floor(
        Math.round(
          ((totalUploadedFor ? totalUploadedFor : 0) /
            (totalApplicant == 0 ? 1 : totalApplicant)) *
            100
        )
      );
      return tot;
    },
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
      this.$emit("filters", this.filters);
    },
    calculateQuotas(primaryQuota, SecondaryQuota) {
      return Number(primaryQuota) + Number(SecondaryQuota);
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    getSchoolAdmissionCategory() {
      var url = this.route(
        "core.structure.school.get_school_admission_category"
      );
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("placements.admin.list.paginated_placement_list_schools");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
          this.schools2 = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getSchoolQuotaAnalytics(filters) {
      this.analyticsLoading = true;
      this.loading = true;
      let uri = this.route(
        "placements.admin.list.paginated_placement_list_analytics"
      );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.analytics = res.data.analytics;
        })
        .catch((err) => {})
        .finally(() => {
          this.analyticsLoading = false;
        });
    },

    passCurrent(stu) {
      this.loading2 = true;
      axios
        .post(this.route("placements.admin.list.student_school_information"), {
          user_id: stu.user.id,
          school_id: stu.primary_school.id,
        })
        .then((res) => {
          this.loading2 = false;

          console.log(res.data);
        })
        .catch((err) => {
          this.loading2 = false;
        })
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
  mounted() {
    this.getPaginatedSchools();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    this.getSessions();
    this.getSchoolQuotaAnalytics(this.filters);
  },
};
</script>
<style scoped>
.mySpin {
  display: none;
}
.hover-style:hover {
  color: black !important;
  background-color: rgba(0, 128, 0, 0.765) !important;
}
.pointer {
  cursor: pointer !important;
}
.underline:hover {
  text-decoration: underline !important;
}
</style>
