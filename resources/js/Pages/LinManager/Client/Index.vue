<template>
  <div>
    <transition name="fade" mode="out-in">
      <div>
        <page-title
          :heading="heading"
          :subheading="subheading"
          :icon="icon"
        ></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">
              LIN Request
            </li>
          </ol>
        </nav>
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="main-card mb-3 card shadow">
          <div class="card-body">
            <div
              class="row mb-4"
              style="border-bottom: 1px solid #dddddd !important"
            >
              <div class="col-md-3">
                <div class="card mb-3 widget-content">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">Total Learners</div>
                      <!-- <div class="widget-subheading">Reg. Students</div> -->
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers text-success">
                        <span>{{
                          all_student_request.analytics &&
                          all_student_request.analytics.tot_lin_request
                        }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div
                  class="card mb-3 widget-content"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-approve')"
                >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">Learners with LIN</div>
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers text-success">
                        <span>{{
                          all_student_request.analytics &&
                          all_student_request.analytics.tot_approved_lin
                        }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div
                  class="card mb-3 widget-content"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-pend')"
                >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">Learners without LIN</div>
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers text-success">
                        <span>{{
                          all_student_request.analytics &&
                          all_student_request.analytics.tot_pending_lin
                        }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div
                  class="card mb-3 widget-content"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-rej')"
                >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">Rejected LIN</div>
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers text-success">
                        <span>{{
                          all_student_request.analytics &&
                          all_student_request.analytics.tot_rejected_lin
                        }}</span>
                        <!-- <span></span> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="row mb-3">
                  <div class="col-md-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Session Term</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.session_id"
                        @change="getAllLinRequestStudent(filters.session_id)"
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
                  <div
                    class="col-md-3 mb-3"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School Type</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        :value="$page.props.auth.school.school_category"
                        readonly
                      />
                    </div>
                  </div>
                  <!-- <div class="col-md-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Request Status</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.request_status"
                        @change="getAllLinRequestStudent(filters.request_status)"
                      >
                        <option value="">--select--</option>
                        <option value="true">Request</option>
                        <option value="false">Yet To Request</option>

                      </select>
                    </div>
                  </div> -->
                  <div class="col-md-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Treat Status</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.lin_req_status"
                        @change="
                          getAllLinRequestStudent(filters.lin_req_status)
                        "
                      >
                        <option value="">--select--</option>
                        <option value="rejected">Rejected</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3 mb-3">
                    <!-- <div class="d-flex justify-content-between">
                      <div> -->
                    <button
                      class="btn btn-success px-5 float-lg-right d-sm-block"
                      type="button"
                      @click="$bvModal.show('add-student')"
                    >
                      Add Learners Info
                    </button>
                    <!-- </div>
                      <div> -->

                    <!-- </div>
                    </div> -->
                  </div>
                  <!-- <div class="col-md-3">
                    <button
                      class="btn btn-success px-5 float-lg-right d-sm-block"
                      type="button"
                      @click="requestLin()"
                    >
                      Request LIN
                    </button>
                  </div> -->
                </div>
                <div class="col-md-12">
                  <VueElementLoading
                    :active="loading1"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div
                    class="table-responsive-sm"
                    v-if="all_student_request.students.data.length > 0"
                  >
                    <table
                      class="table table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th width="3%">S/N</th>
                          <th width="30%">Learners Info.</th>
                          <th width="10%">DOB</th>
                          <th width="10%">Session Name</th>
                          <th width="10%">Class</th>
                          <th width="10%">State</th>
                          <th width="20%">LGA</th>
                          <th width="20%">Name Verification</th>
                          <th width="20%">Status</th>
                          <th width="5%">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr
                          v-for="(st, index) in all_student_request.students
                            .data"
                          :key="index"
                        >
                          <td>
                            <div class="badge badge-secondary">
                              {{ index + 1 }}
                            </div>
                          </td>
                          <td class="fixed-column">
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <div
                                    class="avatar-icon-wrapper mb-3 avatar-icon-xl"
                                  >
                                    <div class="avatar-icon">
                                      <img :src="st.image" alt="Avatar 5" />
                                    </div>
                                  </div>
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ st.lname }}
                                    {{ st.fname }}
                                    {{ st.mname }}
                                  </div>
                                  <div class="widget-subheading">
                                    <span class="text-capitalize">{{
                                      st.email
                                    }}</span>
                                  </div>
                                  <div class="widget-subheading">
                                    <span
                                      class="text-capitalize badge badge-pill badge-secondary"
                                      >{{ st.sex }}</span
                                    >
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div class="badge badge-danger">
                                    {{ st.lin ? st.lin : "_" }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td>{{ st.dob }}</td>
                          <td>{{ st.sess_name }}</td>
                          <td>{{ st.class_name + " " + st.armname }}</td>
                          <td>{{ st.stname }}</td>
                          <td>{{ st.lganame }}</td>
                          <td>
                            <div
                              class="badge mb-3"
                              :class="{
                                'badge-success': st.is_verified == 'true',
                                'badge-danger': st.is_verified == 'false',
                              }"
                            >
                              {{ st.is_verified }}
                            </div>
                            <br />
                            <div
                              class="badge"
                              v-if="st.is_merged == 'true'"
                              :class="{
                                'badge-secondary': st.is_merged == 'true',
                              }"
                            >
                              <i>Merged Record</i>
                            </div>
                          </td>
                          <td>
                            <div
                              class="ml-1 badge badge-pill badge-success"
                              :class="{
                                'badge-success':
                                  st.lin_req_status == 'approved',
                                'badge-danger': st.lin_req_status == 'rejected',
                                'badge-warning': st.lin_req_status == 'pending',
                              }"
                            >
                              {{ st.lin_req_status }}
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
                                    v-if="
                                      st.is_verified == 'true' &&
                                      st.learner_id != null
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                  >
                                    <span></span>
                                  </button>
                                  <!-- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      st.is_verified == 'true' &&
                                      st.learner_id == null
                                    "
                                    @click="changeRequestStatus(st)"
                                  >
                                    <span
                                      ><strong
                                        >Cancel Request For LIN</strong
                                      ></span
                                    >
                                  </button>
                                  <button
                                    v-if="st.is_verified == 'false'"
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="changeRequestStatus(st)"
                                  >
                                    <span
                                      ><strong>Request For LIN</strong></span
                                    >
                                  </button> -->
                                  <button
                                    v-if="
                                      $page.props.auth.user.user_type_id == 1
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('view-student');
                                      setCurrent(st);
                                    "
                                  >
                                    <span
                                      ><strong>View Learner Info</strong></span
                                    >
                                    <!-- @click="EditLearnerInfo(st)" -->
                                  </button>
                                  <button
                                    v-if="
                                      st.lin_req_status == 'pending' ||
                                      st.lin_req_status == 'rejected'
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('edit-student');
                                      setCurrent(st);
                                    "
                                  >
                                    <span
                                      ><strong>Edit Learner Info</strong></span
                                    >
                                    <!-- @click="EditLearnerInfo(st)" -->
                                  </button>
                                  <button
                                    v-if="
                                      st.lin_req_status == 'rejected'
                                    "
                                    @click="
                                      viewCurrent(st.reason);
                                      $bvModal.show('view-reason');
                                    "
                                   type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                  >
                                  <strong>
                                    View Reason
                                  </strong>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                          </td>
                          <!-- <td>{{ st.lname + ' '+ st.fname}}</td> -->
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="alert alert-info text-center" v-else>
                    <h3>No record found</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <pagination
              :links="all_student_request.students.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination>
          </div>
        </div>
      </div>
    </transition>
    <b-modal size="lg" id="add-student" hide-footer :title="'Add Learner Info'">
      <AddStudent
        @student-added="getAllLinRequestStudent"
        :my_modal="this.$bvModal"
        :session_id="filters.session_id"
      />
    </b-modal>
    <b-modal
      size="lg"
      id="view-student"
      hide-footer
      :title="'View Student Info'"
    >
      <ViewInfo
        @student-added="getAllLinRequestStudent"
        :my_modal="this.$bvModal"
        :session_id="filters.session_id"
        :form="current"
      />
    </b-modal>
    <b-modal
      size="lg"
      id="edit-student"
      hide-footer
      :title="'Edit Learner Info'"
    >
      <EditInfo
        @student-added="getAllLinRequestStudent"
        :my_modal="this.$bvModal"
        :session_id="filters.session_id"
        :form="current"
      />
    </b-modal>
    <b-modal
      size="lg"
      id="view-all-student-analytic-approve"
      hide-footer
      :title="'Learners with LIN'"
    >
      <div>
        <!-- {{ anal_student }} -->
        <div v-if="anal_student_ap.length > 0">
          <!-- {{ anal_student }} -->
          <div>
            <table class="table table-striped">
              <tbody>
                <tr v-for="(stu, i) in anal_student_ap" :key="i">
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.sex }} {{ stu.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ stu.learner_id }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ stu.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="alert alert-info text-center" v-else>
          <h3>No record found</h3>
        </div>
      </div>
    </b-modal>
    <b-modal
      size="lg"
      id="view-all-student-analytic-pend"
      hide-footer
      :title="'Learners with No LIN'"
    >
      <div>
        <div v-if="anal_student_pend.length > 0">
          <!-- {{ anal_student_pend }} -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <tbody>
                <tr v-for="(stu, i) in anal_student_pend" :key="i">
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.sex }} {{ stu.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ stu.learner_id }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ stu.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="alert alert-info text-center" v-else>
          <h3>No record found</h3>
        </div>
      </div>
    </b-modal>
    <b-modal
      size="lg"
      id="view-all-student-analytic-rej"
      hide-footer
      :title="'Rejected LIN'"
    >
      <div>
        <!-- {{ anal_student }} -->
        <div v-if="anal_student_rej.length > 0">
          <!-- {{ anal_student }} -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <tbody>
                <tr v-for="(stu, i) in anal_student_rej" :key="i">
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.sex }} {{ stu.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ stu.learner_id }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ stu.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="alert alert-info text-center" v-else>
          <h3>No record found</h3>
        </div>
      </div>
    </b-modal>
    <b-modal
      size="lg"
      id="view-reason"
      hide-footer
      :title="'View Reason For Rejection'"
    >
      <ViewReason
        :my_modal="this.$bvModal"
        :reason="reason_detail"
        @student-form-approved="getStudent(url)"
      />
    </b-modal>
  </div>
</template>

<script>
import vueEasyPrint from "vue-easy-print";
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import AddStudent from "./Partials/AddStudent.vue";
import ViewInfo from "./Partials/ViewInfo.vue";
import EditInfo from "./Partials/EditInfo.vue";
import ViewReason from "./Partials/ViewReason.vue"

import vSelect from "vue-select";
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
    vueEasyPrint,
    AddStudent,
    ViewInfo,
    EditInfo,
    ViewReason

    // BarChat,
    // ToggleButton,
  },
  data() {
    return {
      session_term: {},
      student_analytics: [],
      heading: "School LIN Request",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      filters: {
        session_id: "",
        school_code: this.$page.props.auth.school.school_code,
      },
      loading: false,
      loading1: false,
      all_student_request: {},
      form: {},
      current: {},
      anal_student: {},
      anal_student_ap: {},
      anal_student_pend: {},
      anal_student_rej: {},
      reason_detail:""
    };
  },
  methods: {
    viewCurrent(data){
this.reason_detail = data
	},
    // dropContent(data) {
    //   if (data && data.tot_approved_lin_student) {
    //     this.anal_student_ap = data.tot_approved_lin_student;
    //   }

    //   if (data && data.tot_pending_lin_student) {
    //     this.anal_student_pend = data.tot_pending_lin_student;
    //   }
    //   if (data && data.tot_rejected_lin_student) {
    //     this.anal_student_rej = data.tot_rejected_lin_student;
    //   }
    //   console.log(data);
    // },
    getAllSessions() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session_term = res.data;
          this.filters.session_id = this.$page.props.active_session.session.id;
          this.getAllLinRequestStudent();
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    changeRequestStatus(st) {
      this.$swal({
        icon: "info",
        title:
          st.is_verified == "true" && st.learner_id == null
            ? "You want to cancel request LIN for this student"
            : "You want to request LIN for this student",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(route("lin_manager.client.request_lin_status"), {
              filters: this.filters,
              id: st.lin_req_id,
            })
            .then((res) => {
              this.loading = false;
              toastr["success"](res.data.message, "Success");
              this.getAllLinRequestStudent();
              // this.loading = false;
            })
            .catch((err) => {
              // this.loading = false;
              this.$swal("Error", err.response.data.message, "error");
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
    getAllLinRequestStudent(filters = null, url = false) {
      this.loading1 = true;
      let uri = url
        ? url
        : route("lin_manager.client.get_all_students_requests");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          // this.loading1 = true;
          this.all_student_request = res.data;
          this.anal_student_ap = res.data.analytics.tot_approved_lin_student;
          this.anal_student_rej = res.data.analytics.tot_rejected_lin_student;
          this.anal_student_pend = res.data.analytics.tot_pending_lin_student;
        })
        .catch((err) => {
          // this.loading1 = false;
        })
        .finally(() => {
          this.loading1 = false;
        });
    },
    getNextPage(k) {
      this.getAllLinRequestStudent(this.filters, k);
    },
    requestLin() {
      this.loading = true;
      this.$swal({
        icon: "info",
        title: "You want to request LIN for all student",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(route("lin_manager.client.request_lin"), {
              filters: this.filters,
            })
            .then((res) => {
              this.loading = true;
              toastr["success"](res.data.message, "Success");
              this.getAllLinRequestStudent();
              this.loading = false;
            })
            .catch((err) => {
              this.$swal("Error", "Network error", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    setCurrent(data) {
      this.current = data;
    },
  },
  computed: {},
  mounted() {
    this.getAllSessions();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
table th,
.table td {
  vertical-align: middle !important;
}

.text-info {
  color: #023cc1 !important;
}

.text-primary {
  color: #0a160b !important;
}

.pointer:hover {
  color: rgb(75, 108, 26);
  cursor: pointer;
  text-decoration: underline;
}

.action_div .dropdown-toggle::after {
  display: none !important;
}
</style>
