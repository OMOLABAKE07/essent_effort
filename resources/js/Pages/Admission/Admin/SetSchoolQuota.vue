<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

      <div class="row mb-3">
        <div class="col-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Set School Quota Filters
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type"
                      @change="
                        getClasses(filters);
                        getAllApplicableSchool(filters);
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
                <div class="col-md-3" v-if="filters.school_type">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="getAllApplicableSchool(filters)"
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
                <div class="col-md-3 mb-2" v-if="filters.lga">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter By Session</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session_id"
                      @change="getAllApplicableSchool(filters)"
                    >
                      <option value="">--select session--</option>
                      <!-- <option
                        v-for="adm in admissions"
                        :value="adm.id"
                        :key="adm.id"
                      >
                        {{
                          adm.session &&
                          adm.session.session_name +
                            " " +
                            adm.admission_name +
                            " " +
                            adm.admission_name
                        }}
                      </option> -->
                      <option v-for="s in sessions" :value="s.id" :key="s.id">
                        {{ s.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3" v-if="filters.session_id">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      id=""
                      placeholder="Search by school name, school code"
                    />
                    <div class="input-group-append">
                      <button
                        class="btn btn-primary"
                        @click="getAllApplicableSchool(filters)"
                      >
                        search
                      </button>
                    </div>
                  </div>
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
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Admission Schools and Quota
              </div>
            </div>
            <div class="card-body">
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive" v-if="schools.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="2%">#</th>
                        <th width="35%">School Details</th>
                        <th v-for="cl in classes" :key="cl.id">
                          {{ cl.name }}
                        </th>
                        <th width="10%">Set Quota</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(dt, index) in schools" :key="dt.id">
                        <td>{{ index + 1 }}</td>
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
                                  {{ dt.school_name }} {{ dt.lganame }}
                                </div>
                                <div class="widget-subheading">
                                  {{ dt.type }} ({{ dt.school_category }})
                                </div>
                                <div
                                  class="widget-subheading"
                                  v-if="dt.school_category == 'private'"
                                ></div>
                              </div>
                              <div class="widget-content-right">
                                <div
                                  class="badge badge-danger"
                                  v-if="dt.school_code"
                                >
                                  {{ dt.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td v-for="cl in classes" :key="cl.id">
                          <input
                            type="text"
                            v-model="dt.classes[cl.id]"
                            class="form-control w-90"
                          />
                        </td>
                        <td>
                          <button
                            class="btn btn-primary"
                            @click="saveSchoolQuota(dt)"
                          >
                            Save
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info text-center" v-else>
                  <h2>No Record Found</h2>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import create from "./partials/Create";
import edit from "./partials/Edit";
import ManageApplicableSchool from "./ApplicableSchool/Index.vue";
import VueElementLoading from "vue-element-loading";
import Payment from "./partials/Payments.vue";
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
import toastr from "toastr";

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
    create,
    edit,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    ManageApplicableSchool,
    Payment,
  },
  data() {
    return {
      heading: "School Admission Quota setup",
      subheading: ".",
      loading: false,
      icon: "pe-7s-plane icon-gradient bg-tempting-azure",
      current_session: null,
      current: null,
      sessions: { data: [] },
      admissions: { data: [] },
      filter: {},
      filters: {},
      school_type: {},
      schools: [],
      localGovt: {},
      classes: {},
      school_admission: {},
      search: "",
      admission_type: [
        "Transfer Within State",
        "Transfer From Other State",
        "Relocation Admission",
        "Placement",
      ],
    };
  },
  props: {
    data: [],
  },
  methods: {
    // method to get all sessions
    getAllSessions(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("core.structure.calendar.session.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.sessions = res.data.data;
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

    activateResult(session, is_result_uploaded) {
      var data = {
        admission: session,
        is_result_uploaded,
      };
      var swalStat = is_result_uploaded == "yes" ? "Activate" : "Deactivate";
      this.$swal({
        icon: "info",
        title:
          "Do you want to " +
          swalStat +
          " Result For " +
          session.admission_name +
          "?",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.loading = true;
          let uri = route("admission.toggleResult");
          axios
            .post(uri, data)
            .then((res) => {
              this.$inertia.visit("/admission/setup");
              toastr.success("Result " + swalStat);
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getActiveAdmissions() {
      let url = this.route("admission.getBeceAdmissions");
      axios.get(url).then((res) => {
        this.admissions = res.data;
        var adm = this.admissions.filter(function (ele) {
          return (ele.status = "active");
        });
        this.filter.admission = adm[0].id;
        this.getAnalytics();
        this.getSchoolsData();
      });
    },

    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },

    getAllCEAdmission() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route("admission.getAdmissionsNonPaginated", {
            fetch_type: "non-paginated",
          })
        )
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getAllSessions() {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      axios
        .get(route("core.structure.calendar.session.index"))
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    // method to get the next page of items
    getAllApplicableSchool(filters = null, url = false) {
      if (
        this.filters.session_id &&
        this.filters.lga &&
        this.filters.school_type
      ) {
        this.loading = true;
        this.loading_text = "fetching Sessions please wait..";
        let uri = url
          ? url
          : this.route("admission.get_applicable_schools", {
              session_id: this.filters.session_id,
            });
        axios
          .post(uri, { filter: this.filters })
          .then((res) => {
            this.schools = res.data.data;
          })
          .catch((err) => {})
          .finally(() => {
            this.loading = false;
            this.loading_text = "";
          });
      }
    },
    getNextPage(k) {
      this.getAllApplicableSchool(this.filters, k);
    },
    setCurrentSession(sess) {
      this.current_session = sess;
      this.current = sess;
    },
    getClasses() {
      axios
        .post(`/admission/get-admission-classes/${this.filters.school_type}`)
        .then((res) => {
          this.classes = res.data;
        });
    },

    saveSchoolQuota(dt) {
      axios
        .post(`/admission/save-quota/${this.filters.session_id}`, dt)
        .then((res) => {
          this.getAllApplicableSchool(this.filters);
        });
    },
  },
  computed: {
    filteredAdmissions: function () {
      return this.data.filter((admission) => {
        return admission.admission_name.match(this.search);
      });
    },
  },
  mounted() {
    this.getAllSessions();
    this.fetchMoestLgas();
    this.getAllCEAdmission();
    this.getSchoolType();
    //  this.getAllApplicableSchool();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
</style>
