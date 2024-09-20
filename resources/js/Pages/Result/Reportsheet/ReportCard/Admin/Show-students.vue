<template>
  <div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card">
      <div class="card-header-tab card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
          Students List
        </div>
        <div
          class="btn-actions-pane-right text-capitalize"
          v-if="students.data.length && filters.class_description_id"
        >
          <div>
            <a
              class="btn btn-alternate btn-md"
              target="_blank"
              :href="`/result/client/dossier/view_all_class_dossier/${
                filters.class_description_id
              }/${
                filters.school_id
                  ? filters.school_id
                  : this.$page.props.auth.school.id
              }/${filters.session_term_id}`"
            >
              <i class="fa fa-print mr-2"></i> View / Print Class Dossier
              <span
                class="badge bg-success font-weight-bold"
                style="font-size: 14px !important"
                >{{ totalPaidCount }}</span
              >
            </a>
            <button
              class="btn btn-dark"
              @click="$bvModal.show('transaction-history')"
            >
              <i class="dropdown-icon lnr-inbox"></i>
              Payment History
            </button>
          </div>
        </div>
      </div>

      <div class="card-body mt-1">
        <div class="row">
          <div class="col-md-6"></div>
          <div class="col-md-6">
            <div
              class="alert alert-info"
              v-if="
                students.data.length &&
                filters.class_description_id &&
                calculateSelected.length > 0
              "
            >
              <div class="row">
                <div class="col-md-8">
                  <span style="font-size: 14px">
                    You have Selected
                    <span
                      class="font-weight-bold"
                      style="font-size: 14px !important"
                      >{{ calculateSelected.length }}</span
                    >
                    Student out of
                    <span
                      class="font-weight-bold"
                      style="font-size: 14px !important"
                      >{{ TotalUnpaid }}</span
                    >. You are required to Pay the ({{
                      payment.payment_schedule.payment_name.name
                    }})</span
                  >
                </div>
                <div class="col-md-4">
                  <div class="btn btn-info">
                    <strong
                      >₦
                      {{
                        (
                          payment.payment_schedule.amount *
                          calculateSelected.length
                        ).toLocaleString()
                      }}</strong
                    >
                  </div>

                  <div>
                    <button
                      class="btn btn-primary btn-sm mt-1 mb-2"
                      @click="makePayment(payment)"
                    >
                      Make Payment
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mb-3 mt-2">
          <div
            class="col-md-3 mb-3"
            v-if="this.$page.props.auth.user.user_type_id == 1"
          >
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">LGA</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.lga"
                @change="getSchools"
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
          <div
            class="col-md-3 mb-3"
            v-if="this.$page.props.auth.user.user_type_id == 1"
          >
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Category</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.school_category"
                @change="getSchools"
              >
                <option value="">-- choose one --</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-if="this.$page.props.auth.user.user_type_id == 1"
          >
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Type</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.school_type"
                @change="getSchools"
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
          <div
            class="col-md-3 mb-3"
            v-if="this.$page.props.auth.user.user_type_id == 1"
          >
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getSchoolLoading == true"
                  ><i class="fa fa-spinner fa-pulse fa-1x"></i
                ></span>
                <span class="input-group-text" v-else>School</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.school_id"
              >
                <option value="">-- choose School --</option>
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
          <div class="col-md-3 mb-3" v-if="school_programmes != ''">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Term</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.session_term_id"
              >
                <option value="">--select--</option>
                <option
                  v-for="item in session_term"
                  :key="item.id"
                  :value="item.id"
                >
                  {{ item.session_name }} {{ item.term_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3" v-if="school_programmes != ''">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Programme</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.programme_id"
                @change="getClasses(filters.programme_id)"
              >
                <option value="">--Select Programme--</option>
                <option
                  v-for="program in school_programmes"
                  :key="program.id"
                  :value="program.id"
                >
                  {{ program.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3" v-if="school_programmes != ''">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getClassesLoading == true"
                  ><i class="fa fa-spinner fa-pulse fa-1x"></i
                ></span>
                <span class="input-group-text" v-else>Class</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.class_description_id"
                @change="getRegisteredStudents(filters)"
              >
                <option value="">--Select Class--</option>
                <option
                  v-for="(cl_sch, ind) in class_school"
                  :key="ind"
                  :value="cl_sch.class_description_id"
                >
                  {{ cl_sch.name }}{{ cl_sch.armname }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3" v-if="school_programmes != ''">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search</span>
              </div>
              <input
                type="text"
                v-model="filters.search"
                @keyup.enter="getRegisteredStudents(filters)"
                id=""
                class="form-control"
              />
            </div>
          </div>
        </div>
        <div class="">
          <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="table-responsive" v-if="students.data.length">
            <table
              class="table table-sm table-striped table-bordered table-hover"
            >
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="10%">
                    <input
                      type="checkbox"
                      v-model="selectAll"
                      ref="rolesSelected"
                      @change="calcSelected"
                    />
                    <strong>Check All</strong>
                  </th>
                  <!-- <th width="6%">User ID</th> -->
                  <th width="40%">Basic Info</th>
                  <th width="30%">School</th>
                  <th width="5%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(tch, i) in students.data" :key="i">
                  <td>{{ i + 1 }}</td>
                  <th>
                    <!-- {{ app.is_paid }} -->
                    <div>
                      <input
                        type="checkbox"
                        v-model="selected"
                        number
                        :name="'check' + i"
                        v-if="tch.is_paid == 0"
                        :value="tch.user_id"
                        @change="calcSelected"
                      />

                      <span class="badge badge-success" v-else>Paid</span>
                    </div>
                    <!-- <span class="badge badge-success" v-else>Paid</span> -->
                  </th>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="tch.user && tch.user.image"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{
                              tch.user &&
                              tch.user.lname +
                                " " +
                                tch.user.fname +
                                " " +
                                tch.user.mname
                            }}
                          </div>
                          <div class="widget-subheading">
                            <span style="text-transform: capitalize">{{
                              tch.user && tch.user.sex
                            }}</span>
                            -
                            {{ tch.class_name + " " + tch.class_desc_name }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ tch.user.userid }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="tch.school_logo"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ tch.user && tch.school.school_name }}
                          </div>
                          <div class="widget-subheading">
                            {{ tch.lganame + " LGA" }}
                          </div>
                          <div class="widget-subheading">
                            {{ tch.type }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ tch.school_code }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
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
                            :tabindex="i"
                            class="dropdown-item"
                          >
                            <!-- <inertia-link style="width: 100% !important"
                                    :href="'/result/reportsheet/' + tch.user_id + '/' + filters.session_term_id + '/' + filters.school_id" class="profile"
                                    >View Result</inertia-link> -->

                            <a
                              style="width: 100% !important"
                              :href="'/result/client/dossier/' + tch.user_id"
                              class="profile"
                              target="tabs"
                              >View Result</a
                            >
                          </button>
                        </div>
                        <div></div>
                        <div></div>
                      </b-dropdown>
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
      <div class="card-footer">
        <pagination
          :links="students.links"
          v-on:fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>
    <b-modal
      id="transaction-history"
      size="xl"
      hide-footer
      title="Transaction History"
    >
      <PayHistory
        :my_modal="this.$bvModal"
        :session_term_id="filters.session_term_id"
      />
    </b-modal>
    <!-- </div> -->
  </div>
</template>
<script>
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import PayHistory from "./PayHistory";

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
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    PayHistory,
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Student List",
    };
  },
  mounted() {
    this.reloadData();
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      current_users: null,
      students: { data: [] },
      user_types: {},
      current: {},
      filters: {
        lga: "",
        search: "",
        session_term_id: "",
        class_description_id: "",
        programme_id: "",
        school_type: "",
        school_id: "",
        school_category: "",
      },
      schoolId: this.$page.props.auth.school.id,
      school_type: {},
      session_term: {},
      school_adm_cat: {},
      schools: {},
      localGovt: {},
      getClassesLoading: false,
      getSchoolLoading: false,
      analyticsLoading: false,
      school_programmes: {},
      class_school: {},
      selected: [],
      existing_paid_student_data: [],
      calculateSelected: [],
      payment: {},
      total_student: 0,
      totalPaidCount: 0,
      TotalUnpaid: [],
    };
  },
  methods: {
    calcSelected() {
      this.calculateSelected = this.selected;

      console.log(this.calculateSelected, this.calculateSelected.length, 4555);
    },
    getRegisteredStudents(filters = null, url = false) {
      this.loading = true;
      if (this.$page.props.auth.user.user_type_id == 3) {
        this.filters.school_id = this.schoolId;
      }
      let uri = url ? url : this.route("result.admin.uploads.registered");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.students = res.data.data;
          this.payment = res.data.payment;

          this.total_student = res.data.student_count;
          this.totalPaidCount = res.data.totalPaidCount;

          var TotalUnpaid = [];
          console.log(this.students);

          this.students.data.forEach(function (applicant) {
            if (applicant.is_paid == 0) TotalUnpaid.push(applicant.user_id);
          });
          this.TotalUnpaid = TotalUnpaid.length;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getCurrent(data) {
      this.edit_student = data;
    },

    getSchoolProgrammes() {
      if (this.$page.props.auth.user.user_type_id == 3) {
        this.filters.school_id = this.schoolId;
      }

      let url =
        "/result/admin/uploads/class_teacher/programme/fetch/" +
        this.filters.school_id;
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
        this.filters.programme_id = res.data.data[1].id;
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
    fetchMoestLgas() {
      if (this.$page.props.auth.user.user_type_id == 1) {
        let url = this.route("api.get_moest_lga");
        axios.get(url).then((res) => {
          this.localGovt = res.data;
        });
      }
    },
    getSchools() {
      this.getSchoolLoading = true;
      var url = this.route("core.structure.school.get");
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },

    getClasses() {
      this.getClassesLoading = true;
      let url =
        "/result/admin/uploads/class_teacher/classes/fetch/" +
        this.filters.programme_id;
      // let url = "/api/classes/" + this.filters.programme_id;
      axios
        .get(url)
        .then((res) => {
          this.class_school = res.data.data;
          this.getClassesLoading = false;
        })
        .catch((err) => {
          this.getClassesLoading = false;
        });
    },

    getSchoolClass() {
      let url = this.route("api.get_my_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },

    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        let sessTerm = res.data.data.find((el) => el.status == "active");
        this.filters.session_term_id = sessTerm.id;
      });
    },
    getNextPage(k) {
      this.getRegisteredStudents(this.filters, k);
    },
    makePayment(payment) {
      if (this.selected.length) {
        this.$swal({
          icon: "warning",
          title:
            "Please, ensure that only the platform fee is paid to Wema account",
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
            this.$inertia
              .post(route("result.client.dossier.make_report_payment_bulk"), {
                selectedApplicant: this.selected,
                payment: payment,
              })
              .then((res) => {
                return console.log(res.data, 63663);

                this.applicants = res.data;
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
        toastr["error"](
          "Please Select at least one student for payment",
          "Error"
        );
      }
    },
  },
  computed: {
    selectAll: {
      get: function () {
        return this.students.data
          ? this.selected.length == this.students.data.length
          : false;
      },
      set: function (value) {
        var selected = [];
        if (value) {
          this.students.data.forEach(function (applicant) {
            if (applicant.is_paid == 0) selected.push(applicant.user_id);
          });
        }
        this.selected = selected;
      },
    },
  },
  mounted() {
    this.getSchoolType();
    this.fetchMoestLgas();
    this.getSessionTerm();
  },
  watch: {
    "filters.session_term_id": function () {
      this.getSchoolProgrammes();
      this.getRegisteredStudents(this.filters);
    },
    "filters.school_id": function () {
      this.getSchoolProgrammes();
    },
    "filters.programme_id": function () {
      this.getClasses();
      this.getRegisteredStudents(this.filters);
    },
  },
};
</script>
<style scoped>
.profile {
  color: #16181b !important;
}

.profile:hover {
  text-decoration: none !important;
}

.img {
  width: 40px;
  height: 40px;
}

.details p {
  margin-bottom: 0.3rem !important;
}

.b-dropdown .dropdown-menu {
  min-width: 18rem !important;
}
</style>
