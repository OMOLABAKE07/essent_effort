<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_school }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Pry.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_primary }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Jnr</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_junior }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Snr.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_senior }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Cmb.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_combine }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_private }}
                    </span>
                  </span>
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
                School Information
                <span
                  class="position-absolute"
                  style="right: 10%"
                  v-if="generatingCode"
                >
                  Generating Code
                  <span class="text-danger fa fa-spinner fa-spin"></span>
                </span>
              </div>
              <div
                class="btn-actions-pane-right actions-icon-btn"
                v-if="
                  has_permission('core.structure.school.create') ||
                  has_permission('core.structure.school.generate_code')
                "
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
                      @click="$bvModal.show('create-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Create School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Upload School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="generateCodeForSchool()"
                      v-if="
                        has_permission('core.structure.school.generate_code')
                      "
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Generate School Code</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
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
                        getAnalytics(filters);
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
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type_id"
                      @change="
                        getClasses(filters.school_type_id);
                        getPaginatedSchools(filters);
                        getAnalytics(filters);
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
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose type --</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search School</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      id=""
                      @keyup="getPaginatedSchools(filters)"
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
                    <button type="button" tabindex="0" class="dropdown-item">
                      As PDF
                    </button>
                    <button type="button" tabindex="0" class="dropdown-item">
                      As Excel
                    </button>
                  </b-dropdown>
                </div> -->
                <!-- <div class="alert alert-info">
                  {{schools.data}}
                </div> -->
              </div>
              <div class="table-responsive">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="40%">School Details</th>
                      <th v-for="(cl, index) in schClass" :key="index">
                        {{ cl.name }}
                      </th>
                      <th>Total Student</th>
                      <th>Total Teacher</th>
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
                                {{ dt.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.type }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td v-if="dt.CRECHE1 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.CRECHE1 == 0"
                          >{{ dt.CRECHE1 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'CRECHE 1');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.CRECHE1 }}</span
                        >
                      </td>
                      <td v-if="dt.CRECHE2 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.CRECHE2 == 0"
                          >{{ dt.CRECHE2 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'CRECHE 2');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.CRECHE2 }}</span
                        >
                      </td>
                      <td v-if="dt.KG1 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.KG1 == 0"
                          >{{ dt.KG1 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'KG 1');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.KG1 }}</span
                        >
                      </td>
                      <td v-if="dt.KG2 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.KG2 == 0"
                          >{{ dt.KG2 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'KG 2');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.KG2 }}</span
                        >
                      </td>
                      <td v-if="dt.PRY1 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.PRY1 == 0"
                          >{{ dt.PRY1 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'PRY 1');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.PRY1 }}</span
                        >
                      </td>
                      <td v-if="dt.PRY2 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.PRY2 == 0"
                          >{{ dt.PRY2 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'PRY 2');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.PRY2 }}</span
                        >
                      </td>
                      <td v-if="dt.PRY3 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.PRY3 == 0"
                          >{{ dt.PRY3 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'PRY 3');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.PRY3 }}</span
                        >
                      </td>
                      <td v-if="dt.PRY4 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.PRY4 == 0"
                          >{{ dt.PRY4 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'PRY 4');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.PRY4 }}</span
                        >
                      </td>
                      <td v-if="dt.PRY5 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.PRY5 == 0"
                          >{{ dt.PRY5 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'PRY 5');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.PRY5 }}</span
                        >
                      </td>
                      <td v-if="dt.PRY6 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.PRY6 == 0"
                          >{{ dt.PRY6 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'PRY 6');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.PRY6 }}</span
                        >
                      </td>
                      <td v-if="dt.JSS1 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.JSS1 == 0"
                          >{{ dt.JSS1 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'JSS 1');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.JSS1 }}</span
                        >
                      </td>
                      <td v-if="dt.JSS2 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.JSS2 == 0"
                          >{{ dt.JSS2 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'JSS 2');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.JSS2 }}</span
                        >
                      </td>
                      <td v-if="dt.JSS3 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.JSS3 == 0"
                          >{{ dt.JSS3 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'JSS 3');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.JSS3 }}</span
                        >
                      </td>
                      <td v-if="dt.SSS1 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.SSS1 == 0"
                          >{{ dt.SSS1 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'SSS 1');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.SSS1 }}</span
                        >
                      </td>
                      <td v-if="dt.SSS2 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.SSS2 == 0"
                          >{{ dt.SSS2 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'SSS 2');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.SSS2 }}</span
                        >
                      </td>
                      <td v-if="dt.SSS3 != undefined">
                        <span
                          class="text-danger font-weight-bold"
                          v-if="dt.SSS3 == 0"
                          >{{ dt.SSS3 }}</span
                        >
                        <span
                          class="text-success font-weight-bold cursor-pointer"
                          v-else
                          @click="
                            getCurrentSchInfo(dt, 'SSS 3');
                            $bvModal.show('add-class');
                          "
                          >{{ dt.SSS3 }}</span
                        >
                      </td>
                      <td v-if="dt.TOTAL_REG_STUDENT != undefined">
                        {{ dt.TOTAL_REG_STUDENT }}
                      </td>
                      <td v-if="dt.TOTAL_TEACHER != undefined">
                        {{ dt.TOTAL_TEACHER }}
                      </td>
                    </tr>
                  </tbody>
                </table>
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

      <b-modal id="add-class" hide-footer title="View Break Down" size="md">
        <div class="main-card card">
          <VueElementLoading
            :active="modalLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="grid-menu grid-menu-2col">
            <div class="no-gutters row">
              <div
                class="col-sm-6"
                v-for="(stud, index) in studCount"
                :key="index"
              >
                <div class="p-2">
                  <button
                    class="btn-icon-vertical btn-transition-text btn-transition btn-transition-alt pt-2 pb-2 btn btn-outline-dark"
                  >
                    <i class="text-dark opacity-7 btn-icon-wrapper mb-2"
                      >{{ stud.studentCount }}
                    </i>
                    {{ stud.class_name }} {{ stud.desc_name }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </b-modal>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import CreateSchool from "./Partials/CreateSchool";
import EditSchool from "./Partials/EditSchool";
import UploadSchool from "./Partials/UploadSchool";
import UploadSchooLogo from "./Partials/UploadLogo";
import Pagination from "@/Layout/Components/Pagination";
import SchoolAdminUser from "./Admin/Index";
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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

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
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    CreateSchool,
    EditSchool,
    SchoolAdminUser,
    UploadSchool,
    UploadSchooLogo,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Information ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",

    school_analytics: {},
    lgas: {},
    url: {},
    school_adm_cat: {},
    school_type: {},
    studCount: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    lgaLoading: false,
    modalLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    schools: {},
    admCat: {},
    schClass: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur;
      // console.log(this.current);
    },
    getCurrentSchInfo(data, cl) {
      this.modalLoading = true;
      data.class_name = cl;
      let uri = this.route("core.structure.school.getStdInfo");
      axios
        .post(uri, data)
        .then((res) => {
          this.studCount = res.data;
          this.modalLoading = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.modalLoading = false;
        });
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.structure.school.paginatedStudentCount");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    getClasses(division_id) {
      this.loading = true;
      let uri = this.route("core.structure.school.getClasses");
      axios
        .post(uri, { division_id: division_id })
        .then((res) => {
          this.schClass = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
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
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
    },

    deleteSchool(id) {
      this.$swal({
        icon: "warning",
        title: "Delete School",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .delete("../structure/school/delete/" + id)
            .then((res) => {
              toastr.success("School Deleted Successfully");
              this.getPaginatedSchools();
            })
            .catch((err) => {
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    generateCodeForSchool() {
      this.$swal({
        icon: "warning",
        title: "Generate School Code",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.generatingCode = true;
          let url = this.route("core.structure.school.generate_code");
          axios
            .get(url)
            .then((res) => {
              toastr["success"](
                "School Code Generated Successfully",
                "Success"
              );
              this.getPaginatedSchools();
            })
            .catch((err) => {
              this.$swal("Error", "Error Generating School Code", "error");
            })
            .finally(() => {
              this.generatingCode = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    downloadCodeForSchool() {
      axios({
        url: "/school/download",
        method: "post",
        data: this.filter,
        responseType: "blob",
      })
        .then((res) => {
          var fileURL = window.URL.createObjectURL(new Blob([res.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session_name + "_schools.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {
          this.loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAnalytics(filters = null) {
      this.analytics_loading = true;
      axios
        .post(this.route("core.structure.school.analytics"), {
          filters: filters,
        })
        .then((res) => {
          this.school_analytics = res.data.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getAnalytics();
    this.getPaginatedSchools();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    this.getClasses();
  },
};
</script>
<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
.cursor-pointer {
  cursor: pointer !important;
}
</style>
