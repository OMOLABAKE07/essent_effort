<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Placement Registration for Primary 6 students
              </div>
            </div>
            <!-- <div v-if="apply_status"> -->
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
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
              </div>
              <div class="">
                <div class="table-responsive-sm" v-if="all_students">
                  <table
                    class="table table-bordered table-sm table-striped table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="2%">#</th>
                        <th width="38%">Student Information</th>
                        <th width="28%">Placement Info</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>1</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="
                                    all_students.user && all_students.user.image
                                  "
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    all_students.user &&
                                    all_students.user.lname +
                                      " " +
                                      all_students.user.fname +
                                      " " +
                                      all_students.user.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{
                                    all_students.user && all_students.user.sex
                                  }}
                                  {{
                                    all_students.user && all_students.user.dob
                                  }}
                                </div>
                              </div>
                              <div
                                class="widget-content-right"
                                v-if="
                                  all_students.user && all_students.user.user_id
                                "
                              >
                                <div class="badge badge-danger">
                                  {{
                                    all_students.user &&
                                    all_students.user.user_id
                                  }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>

                        <td>
                          <div
                            class="widget-content p-0"
                            v-if="
                              all_students.user &&
                              all_students.user.student_placement != null
                            "
                          >
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="
                                    all_students.user.student_placement
                                      .secondary_school.school_logo
                                  "
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    all_students.user.student_placement
                                      .secondary_school.school_name
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{
                                    all_students.user.student_placement
                                      .secondary_school.lga.lganame + " LGA"
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{
                                    all_students.user.student_placement
                                      .secondary_school.school_type.type
                                  }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{
                                    all_students.user.student_placement
                                      .secondary_school.school_code
                                  }}
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="alert alert-danger" v-else>
                            <p>No placement found</p>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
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
        </div>
        <div class="">
          <div class="table-responsive-sm" v-if="all_students">
            <table
              class="table table-bordered table-sm table-striped table-hover"
            >
              <thead>
                <tr>
                  <th width="2%">#</th>
                  <th width="38%">Student Information</th>
                  <th width="28%">Placement Info</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="all_students.user && all_students.user.image"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{
                              all_students.user &&
                              all_students.user.lname +
                                " " +
                                all_students.user.fname +
                                " " +
                                all_students.user.mname
                            }}
                          </div>
                          <div class="widget-subheading">
                            {{ all_students.user && all_students.user.sex }}
                            {{ all_students.user && all_students.user.dob }}
                          </div>
                        </div>
                        <div
                          class="widget-content-right"
                          v-if="all_students.user && all_students.user.user_id"
                        >
                          <div class="badge badge-danger">
                            {{ all_students.user && all_students.user.user_id }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td>
                    <div
                      class="widget-content p-0"
                      v-if="
                        all_students.user &&
                        all_students.user.student_placement != null
                      "
                    >
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="
                              all_students.user.student_placement
                                .secondary_school.school_logo
                            "
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{
                              all_students.user.student_placement
                                .secondary_school.school_name
                            }}
                          </div>
                          <div class="widget-subheading">
                            {{
                              all_students.user.student_placement
                                .secondary_school.lga.lganame + " LGA"
                            }}
                          </div>
                          <div class="widget-subheading">
                            {{
                              all_students.user.student_placement
                                .secondary_school.school_type.type
                            }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{
                              all_students.user.student_placement
                                .secondary_school.school_code
                            }}
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="alert alert-danger" v-else>
                      <p>No placement found</p>
                    </div>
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
      <!-- </div> -->
      <!-- <div v-else class="card"  >
              <div class="card-body">
                <div class="alert alert-info">
                  <h4>Admission for Placement  is not open</h4>
                </div>
              </div>
            </div> -->
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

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
  props: ["migrate", "prev_ses_term"],
  data() {
    return {
      heading: "Placement",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      all_students: false,
      current: {},
      filters: {},
      currentTab: "tab1",
      lgas: {},
      analyticsLoading: false,
      loading: false,
      session_term: [],
      currentLink: "",
      lgas: [],
      session: [],
      apply_status: false,
      admission_session_record: {},
    };
  },
  methods: {
    getPaginatedStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.student_info");
      axios
        .post(uri, { filters: filters, placed: true })
        .then((res) => {
          this.loading = false;
          this.all_students = res.data;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink = k;
    },
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.all_sessions"))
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
      this.$emit("printStdInfo");
    },
  },
  computed: {},
  mounted() {
    axios
      .get(this.route("api.get_active_placement_admission"))
      .then((res) => {
        this.admission_session_record = res.data;

        if (
          this.admission_session_record.status == "active" &&
          this.admission_session_record.apply_status == "active"
        )
          return (this.apply_status = true);

        console.log(this.apply_status);
      })
      .catch((err) => {
        this.$swal("Error", "Error", "error");
      })
      .finally(() => {
        this.loading = false;
      });
    this.fetchMoestLgas();
    this.getAllSession();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
