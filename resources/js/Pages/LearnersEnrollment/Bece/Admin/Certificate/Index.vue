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
        <!-- <div class="col">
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
                  <br />
                  <span>
                    Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_active_private }}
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
                  <br />
                  <span>
                    Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_private_active }}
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
                  <br />
                  <span>
                    Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_private_active }}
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
                  <br />
                  <span>
                    Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_private_active }}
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
                  <br />
                  <span>
                    Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_private_active }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div> -->
      </div>

      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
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
                <i
                  class="header-icon lnr-apartment mr-3 text-muted opacity-6"
                ></i>
                School Information
               
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3 my-4">
                <div class="col-md-3 mb-3">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Admissions</span>
                    </div>
                        <select class="form-control custom" v-model="filters.admission_id">
                        <option value="">--select admission--</option>
                        <option  v-for="(adm, i) in bece_admissions" :key="i" :value="adm.id">{{adm.session.session_name+'|'+adm.admission_name}}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="
                        getSchool(filters);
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
                
                <div class="col-md-3 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Cat.</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                      @change="
                        getSchool(filters);
                      "
                    >
                      <option value="">-- choose type --</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                        <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                 <div class="col-md-3 mb-3">
                    <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search School</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      id=""
                      @keyup="getPaginatedBeceStudents(filters)"
                      placeholder="Search by school name"
                    />
                  </div>
                </div>
                 <div 
                    class="col-md-6 mb-2"
                    >
                        <div
                            class="col-md-12 mb-2"
                        >
                            <v-select
                            label="school_name"
                            v-model="filters.school_id"
                            :options="schools"
                            @change="getPaginatedBeceStudents(filters)"
                            ></v-select>
                        </div>
                         <!-- <select
                            class="form-control custom-select"
                            v-model="filters.school_id"
                            @change="getPaginatedBeceStudents(filters)"
                            >
                            <option value="">-- choose school --</option>
                            <option v-for="(school, i) in schools"  :value="school.id" :key="i">{{school.school_name}}</option>
                            </select> -->
                    </div>
               
                <div class="col-md-2 mb-3">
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
                </div>
              </div>
              <div class="table-responsive">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="text-right my-2" v-if="filters.school_id && filters.school_id != ''">
                    <a class="btn btn-primary" 
                    :href="route('learners_enrollment.bece.client.view_dossier.verify_certificate', 
                    {   admission_id : filters.admission_id,
                        school_id : filters.school_id.id, 
                    }
        )"
                    target="_blank"
                    > 
                    <i class="fa fa-print"></i> Print Certificate</a>

                      <button class="btn btn-warning" @click="generatePassedStudent">Generate Student</button>
                </div>
                 <table class="table table-bordered">
                            <tr>
                                <th>#</th>
                                <th>Basic Info</th>
                                <th>BECE NO.</th>

                                <th>Uploaded CAS Subjects</th>
                                <th>Result Upload Status</th>
                                <th>Result Pass Status?</th>
                                <th>Action</th>
                            </tr>
                            <tr  v-for="(app, index) in bece_students" :key="app.id">
                                <th>{{index+1}}</th>
                                <th>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left mr-3">
                                            <img width="42" height="50" :src="app.image" alt="" class="rounded" />
                                            </div>
                                            <div class="widget-content-left">
                                            <div class="widget-heading">{{ app.lname + ' ' + app.fname + ' ' + app.mname }}</div>
                                            <div class="widget-subheading">
                                                {{app.sex }},  {{app.dob}}
                                            </div>
                                            </div>
                                            <div class="widget-content-right">
                                            <div class="badge badge-danger">{{ app.userid }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <th>{{app.applicant_number}}</th>

                                <th class="text-center">
                                    <div
                                    class="menu-header-btn-pane pt-1"
                                    >
                                    <div class="badge badge-success" v-if="app.bece_result.length" @click="viewSubjects(app.bece_result); $bvModal.show('view-result')"  style="cursor:pointer">
                                    {{ app.bece_result.length }}
                                    </div>
                                    <div class="badge badge-danger" v-else >
                                    {{ app.bece_result.length }}
                                    </div>
                                    </div>
                                </th>
                                <th>
                                    <div class="badge badge-success pt-1" v-if="app.is_uploaded">
                                        Result Uploaded
                                    </div>
                                    <div class="badge badge-danger pt-1" v-else>
                                        Result Not Uploaded
                                    </div>

                                </th>
                                <th>
                                    <div class="badge badge-success pt-1" v-if="app.is_recommended == 'recommended'">
                                        Pass
                                    </div>
                                    <div class="badge badge-danger pt-1" v-else-if="app.is_recommended == 'not-recommended'">
                                        Fail
                                    </div>
                                    <div class="badge badge-info pt-1" v-else>
                                        pending
                                    </div>

                                </th>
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
                                        <a
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                               :href="
                                               route('learners_enrollment.bece.client.view_dossier.verify_certificate', 
                                                {   admission_id : filters.admission_id,
                                                    school_id : filters.school_id.id, 
                                                    applicant_no : app.applicant_number
                                                }
                                            )"
                                               target="_blank"
                                            >
                                            <i class="dropdown-icon lnr-inbox"></i>
                                            <span>Print Certificate</span>
                                        </a>
                                        </div>

                                    </b-dropdown>

                                    </div>
                                </th>
                            </tr>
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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import vSelect from "vue-select";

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
        "v-select": vSelect,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Information ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",

    school_analytics: {},
    lgas: {},
    school_adm_cat: {},
    bece_admissions: {},
    school_type: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    schools: {},
    bece_students: {},
    admCat: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getPaginatedBeceStudents(filters = null, url = false) {
        if(filters.admission_id && filters.school_id){
            this.loading = true;
            let uri = url ? url : this.route("learners_enrollment.bece.client.get_qualified_applicant", {admission_id:filters.admission_id, school_id : this.filters.school_id});
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.bece_students = res.data;
                })
                .catch((err) => {})
                .finally(() => {
                this.loading = false;
            });
        }
      
    },
    getSchool(filters = null) {
        if(filters.school_category && filters.lga){
            this.loading = true;
        let uri = this.route("core.structure.school.get_bece_school");
        axios
            .post(uri, { filters: filters })
            .then((res) => {
            this.schools = res.data.data;
            })
            .catch((err) => {})
            .finally(() => {
            this.loading = false;
            });
        }
      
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
    getNextPage(k) {
      this.getPaginatedBeceStudents(this.filters, k);
    },

    deleteSchool(id, data) {
      this.$swal({
        icon: "warning",
        title: `Delete ${data.school_name}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        position: "top-end",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.$swal({
            icon: "error",
            title: `You are about to delete ${data.school_name}`,
            text: "All data in this school (students, teachers, result etc.) will be lost. Do you still want to continue? ",
            type: "danger",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.$swal({
                icon: "warning",
                title: `You are about to delete ${data.school_name} and clear all data`,
                text: "This action is irreversible. Are you sure about this?",
                type: "warning",
                position: "bottom-start",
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
                      this.getPaginatedBeceStudents(this.filters);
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
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    deactivateSchool(id, data) {
      this.$swal({
        icon: "warning",
        title: `Deactivate ${data.school_name}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        position: "top-end",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.$swal({
            icon: "error",
            title: `You are about to deactivate ${data.school_name}`,
            text: "School will be deactivate. Do you still want to continue? ",
            type: "danger",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.$swal({
                icon: "warning",
                title: `You are about to deactivate ${data.school_name} `,
                text: "This action will make school inactive. Are you sure about this?",
                type: "warning",
                position: "bottom-start",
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
                    .put("../structure/school/deactivate/" + id)
                    .then((res) => {
                      toastr.success("School Deleted Successfully");
                      this.getPaginatedBeceStudents(this.filters);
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
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    getActiveAdmissions(){
      let url = this.route('admission.getBeceAdmissions');
        axios.get(url)
        .then((res) => {
            this.bece_admissions = res.data
        })
    },

    activateSchool(id, data) {
      this.$swal({
        icon: "warning",
        title: `Aactivate ${data.school_name}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        position: "top-end",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
            axios
                .put("../structure/school/activate/" + id)
                .then((res) => {
                    toastr.success("School Activated Successfully");
                    this.getPaginatedBeceStudents(this.filters);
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
    changeStatus(id, status) {
      this.$swal({
        icon: "warning",
        title: `Change School Approval status to ${status} for Placement`,
        text: "Are you sure you want to Perform this operation ? ",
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
            .put(this.route("core.structure.school.change_approval_status"), {
              id,
              status,
            })
            .then((res) => {
              toastr.success("School Approval status changed successfully");
              this.getPaginatedBeceStudents(this.filters);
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
    clearRecord(data) {
      this.$swal({
        icon: "warning",
        title: `Clear School Certificate record `,
        text: "Are you sure you want to Perform this operation ? ",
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
            .put(this.route("core.structure.school.clear_cert_record"), data)
            .then((res) => {
              toastr.success("Certificate record cleared successfully");
              this.getPaginatedBeceStudents(this.filters);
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
    changeCertificateValue(data, status) {
      this.$swal({
        icon: "warning",
        title: `Change School Certificate status to ${status}`,
        text: "Are you sure you want to Perform this operation ? ",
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
          let payload ={
            id: data.schid,
            status,
          }
          axios
            .put(this.route("core.structure.school.change_certificate_status"),payload)
            .then((res) => {
              toastr.success("School Certificate status changed successfully");
              this.getPaginatedBeceStudents(this.filters);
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
    generateKeys(id) {
      this.$swal({
        icon: "warning",
        title: "Generate School Keys",
        text: "Are you sure you want to Perform this operation ? ",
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
            .post("../structure/school/generate-keys/" + id)
            .then((res) => {
              toastr.success("School Keys Generated Successfully");
              this.getPaginatedBeceStudents(this.filters);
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
              this.getPaginatedBeceStudents(this.filters);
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

    excelExport(filters) {
      this.loading = true;
      axios
        .get(
          this.route("core.structure.school.export_to_excel", {
            filters: filters,
          }),
          {
            headers: {
              "Content-Disposition": "attachment; filename=template.xlsx",
              "Content-Type":
                "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            },
            responseType: "arraybuffer",
          }
        )
        .then((response) => {
          const url = window.URL.createObjectURL(new Blob([response.data]));
          const link = document.createElement("a");
          link.href = url;
          link.setAttribute("download", "School_List" + ".xlsx");
          document.body.appendChild(link);
          link.click();
        })
        .catch((err) => {
          // console.log(err);
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    generatePassedStudent(){
        this.loading = true
        this.$swal({
          icon: "warning",
          title: "Generate All  Passed Student",
          text: "Are you sure you want to perform this operation?",
          type: "warning",
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
          showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
             let uri = this.route('learners_enrollment.bece.admin.setup.result.ProcessStudentResult', 
             { 
                admission_id: this.filters.admission_id, 
                school_id : this.filters.school_id
             })
            axios
              .get(uri, {admission:this.admissions})
              .then((res) => {
                this.getPaginatedBeceStudents(this.filters)
                toastr["success"]("Students updated successfully", "Success");
                this.closeMe();
              })
              .catch((err) => {
                 this.$swal("Cancelled", err.response.data.message, "info");
              })
              .finally(() => {
                this.loading = false
              })
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
        });
      },

    printCertificate(app_no=null){
          this.$inertia.visit(route("learners_enrollment.bece.client.view_dossier.verify_certificate", 
        {   admission_id : this.filters.admission_id,
            school_id : this.filters.school_id, 
            applicant_no : app_no
        })
        );
    }
  },
  mounted() {

    this.getActiveAdmissions();
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    
  },
  watch :{
    // "filters.school_id" : function(){
    //       this.getPaginatedBeceStudents(this.filters);
    // }
  }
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

.widget-content-right .badge-warning {
  background-color: #c5931a !important;
}
</style>
