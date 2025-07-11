<template>
  <div class="row">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-md-12">
      <div class="row mb-3 mt-3">
        <div class="col-md-4">
          <div
            class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">LIN Processed</strong>
                  </div>
                </div>
                <span
                  class="text-dark"
                  style="cursor: pointer"
                  @click="
                    status = 'approved';
                    getAnalyticsStu();
                    $bvModal.show('view-all-student-analytic');
                  "
                  >Learners : (<strong
                    >{{ Number(analytics.tot_approved_lin).toLocaleString() }}
                    out of
                    {{ Number(analytics.tot_lin_request).toLocaleString() }}
                    Approved</strong
                  >)</span
                >
                <div
                  class="widget-content-wrapper"
                  style="cursor: pointer"
                  @click="
                    status = 'approved';
                    getAnalyticsStu();
                    $bvModal.show('view-all-student-analytic');
                  "
                >
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.tot_approved_lin_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          analytics.tot_approved_lin_percentage + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + analytics.tot_approved_lin_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div
            class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">LIN Processed</strong>
                  </div>
                </div>
                <span
                  class="text-dark"
                  style="cursor: pointer"
                  @click="
                    status = 'pending';
                    getAnalyticsStu();
                    $bvModal.show('view-all-student-analytic');
                  "
                  >Learners : (<strong
                    >{{ Number(analytics.tot_pending_lin).toLocaleString() }}
                    out of
                    {{ Number(analytics.tot_lin_request).toLocaleString() }}
                    Pending</strong
                  >)</span
                >
                <div
                  class="widget-content-wrapper"
                  style="cursor: pointer"
                  @click="
                    status = 'pending';
                    getAnalyticsStu();
                    $bvModal.show('view-all-student-analytic');
                  "
                >
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.tot_pending_lin_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          analytics.tot_pending_lin_percentage + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + analytics.tot_pending_lin_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div
            class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">LIN Processed</strong>
                  </div>
                </div>
                <span
                  class="text-dark"
                  style="cursor: pointer"
                  @click="
                    status = 'rejected';
                    getAnalyticsStu();
                    $bvModal.show('view-all-student-analytic');
                  "
                  >Learners : (<strong
                    >{{ Number(analytics.tot_rejected_lin).toLocaleString() }}
                    out of
                    {{ Number(analytics.tot_lin_request).toLocaleString() }}
                    Rejected</strong
                  >)</span
                >
                <div
                  class="widget-content-wrapper"
                  style="cursor: pointer"
                  @click="
                    status = 'rejected';
                    getAnalyticsStu();
                    $bvModal.show('view-all-student-analytic');
                  "
                >
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.tot_rejected_lin_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          analytics.tot_rejected_lin_percentage + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + analytics.tot_rejected_lin_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <div class="row my-3">
            <div class="col-md-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Status.</span>
                </div>
                <select
                  name="lgas"
                  v-model="filter.status"
                  id=""
                  @change="getStudent()"
                  class="form-control custom-select"
                >
                  <option value="">--select--</option>
                  <option value="pending">Pending</option>
                  <option value="approved">Approved</option>
                  <option value="rejected">Rejected</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="input-group">
                <input
                  type="text"
                  v-model="filter.search"
                  class="form-control"
                  id=""
                  placeholder="Search by Name"
                />
                <div class="input-group-append">
                  <button class="btn btn-primary" @click="getStudent()">
                    search
                  </button>
                </div>
              </div>
            </div>
          </div>
          <button
            class="btn btn-danger float-right my-3 mx-3"
            @click="$bvModal.show('reason')"
          >
            Reject All
          </button>
          <button class="btn btn-primary float-right my-3" @click="approve()">
            Process All
          </button>
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="20%">Basic Info</th>
                  <th width="7%">Name Verification</th>
                  <th width="5%">Status</th>
                  <th width="5%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(stu, index) in students.data" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                            <div class="avatar-icon">
                              <img :src="stu && stu.image" alt="Avatar" />
                            </div>
                          </div>
                        </div>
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
                  <td>
                    <div
                      class="badge mb-3"
                      :class="{
                        'badge-success': stu.is_verified == 'true',
                        'badge-danger': stu.is_verified == 'false',
                      }"
                    >
                      {{ stu.is_verified }}
                    </div>
                    <br />
                    <div
                      class="badge"
                      v-if="stu.is_merged == 'true'"
                      :class="{
                        'badge-secondary': stu.is_merged == 'true',
                      }"
                    >
                      <i>Merged Record</i>
                    </div>
                  </td>
                  <td>
                    <div
                      class="badge"
                      :class="{
                        'badge-success': stu.lin_status == 'approved',
                        'badge-warning': stu.lin_status == 'pending',
                        'badge-danger': stu.lin_status == 'rejected',
                      }"
                    >
                      {{ stu.lin_status }}
                    </div>
                  </td>

                  <td>
                    <div
                      v-if="
                        $page.props.auth.user.user_type_id == 1 &&
                        $page.props.auth.user.ministry_staff.staff_type !=
                          'zonal'
                      "
                      class="btn-actions-pane-right text-capitalize actions-icon-btn"
                    >
                      <!-- v-if="stu.learner_id = ''" -->
                      <b-dropdown
                        toggle-class="btn-icon btn-icon-only"
                        variant="link"
                        right
                      >
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <div>
                          <!-- <button type="button" tabindex="0" class="dropdown-item"
														@click=" $bvModal.show('merge'); current = stu">
														<i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
														<span>Verify Learner </span>
													</button>
													<button type="button" tabindex="0" class="dropdown-item"
														@click="reject(); current = stu">
														<i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
														<span>Reject Learner </span>
													</button> -->
                          <button
                            type="button"
                            v-if="stu.learner_id == null"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                              current = stu;
                              $bvModal.show('view-student');
                            "
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span>Process LIN</span>
                          </button>
                        </div>
                      </b-dropdown>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <b-modal
            id="merge"
            size="xl"
            hide-footer
            :title="`Approve Application Form`"
          >
            <Approve
              :my_modal="this.$bvModal"
              :student="current"
              @student-form-approved="getStudent(url)"
            />
          </b-modal>
          <b-modal
            size="lg"
            id="view-student"
            hide-footer
            :title="'Learner Info'"
          >
            <ViewInfo
              :my_modal="this.$bvModal"
              :form="current"
              @student-form-approved="getStudent(url)"
            />
          </b-modal>
          <b-modal
            size="lg"
            id="view-all-student-analytic"
            hide-footer
            :title="status + ' ' + 'Learners'"
          >
            <div>
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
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
        </div>

        <div class="text-right card-footer">
          <pagination
            :links="students.links"
            v-on:fetchDataFrom="getNextPage($event)"
          ></pagination>
        </div>
      </div>
    </div>
    <b-modal
      size="lg"
      id="reason"
      hide-footer
      :title="'Give Reason For Rejection'"
    >
      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body">
          <div class="col-md-12 my-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Reason</span>
              </div>
              <textarea
                rows="1"
                class="form-control"
                v-model="reason"
              ></textarea>
            </div>
          </div>
        </div>
        <div class="d-block text-right card-footer">
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm"
            @click="closerej"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="btn btn-primary btn-sm"
            :disabled="reason == ''"
            @click="reject()"
          >
            Give Reason
          </button>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import ViewInfo from "./ViewInfo.vue";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Approve from "./ApproveApplication.vue";
library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faTh);
export default {
  props: {
    my_modal: Object,
    school: Object,
    filters: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    Approve,
    ViewInfo,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      errorMsg: "",
      resemblance: [],
      analytics: {},
      students: {},
      current: {},
      filter: {},
      anal_student_ap: {},
      status: "",
      reason: "",
      reason_detail: "",
      currentPg: null,
    };
  },
  methods: {
    reject() {
      this.loading = true;
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              route("lin_manager.admin.reject_lin", {
                id: this.current.id,
                reason: this.reason,
              })
            )
            .then((res) => {
              // if (res.data.status) {
              this.$swal("Success", res.data.message, "success");
              this.getStudent(this.currentPg);
              this.my_modal.hide("reason");

              // } else {
              //   this.$swal("Error", res.data.message, "error");
              // }
            })
            .catch((err) => {
              console.log(err);
              this.$swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.loading = false;
              this.loading_text = "";
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    closeMe() {
      this.my_modal.hide("approve");
    },
    closerej() {
      this.my_modal.hide("reason");
    },
    getAnalyticsStu(status) {
      let uri = route("lin_manager.admin.getanastudents");
      let payload = {
        school_code: this.school.school_code,
        session_id: this.filters.session_id,
        filters: this.filter,
        status: this.status,
      };
      axios
        .post(uri, payload)
        .then((res) => {
          this.anal_student_ap = res.data.students;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getStudent(url = false) {
      this.loading = true;
      let uri = url ? url : route("lin_manager.admin.getstudents");
      let payload = {
        school_code: this.school.school_code,
        session_id: this.filters.session_id,
        filters: this.filter,
      };
      axios
        .post(uri, payload)
        .then((res) => {
          this.students = res.data.students;
          this.analytics = res.data.analytics;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getStudent(k);
      this.currentPg = k;
    },
    approve() {
      this.loading = true;
      let payload = {
        session_id: this.filters.session_id,
      };
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              this.route("lin_manager.admin.approve", {
                school_code: this.school.school_code,
              }),
              payload
            )
            .then((res) => {
              toastr.success(res.data.message);
              this.getStudent(this.currentPg);
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
              this.getStudent(this.currentPg);
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    reject() {
      this.loading = true;
      let payload = {
        session_id: this.filters.session_id,
      };
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              this.route("lin_manager.admin.reject_all", {
                school_code: this.school.school_code,
                reason: this.reason,
              }),
              payload
            )
            .then((res) => {
              toastr.success(res.data.message);
              this.my_modal.hide("reason");
              this.reason = "";
              this.getStudent(this.currentPg);
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
              this.getStudent(this.currentPg);
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    closerej() {
      this.my_modal.hide("reason");
    },
  },
  mounted() {
    this.getStudent();
  },
};
</script>

<style></style>
