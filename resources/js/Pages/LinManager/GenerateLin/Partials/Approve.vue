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
                <span class="text-dark"
                  >Learners : (<strong
                    >{{ Number(analytics.tot_approved_lin).toLocaleString() }}
                    out of
                    {{ Number(analytics.tot_lin_request).toLocaleString() }}
                    Approved</strong
                  >)</span
                >
                <div class="widget-content-wrapper">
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
                <span class="text-dark"
                  >Learners : (<strong
                    >{{ Number(analytics.tot_pending_lin).toLocaleString() }}
                    out of
                    {{ Number(analytics.tot_lin_request).toLocaleString() }}
                    Pending</strong
                  >)</span
                >
                <div class="widget-content-wrapper">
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
                <span class="text-dark"
                  >Learners : (<strong
                    >{{ Number(analytics.tot_rejected_lin).toLocaleString() }}
                    out of
                    {{ Number(analytics.tot_lin_request).toLocaleString() }}
                    Rejected</strong
                  >)</span
                >
                <div class="widget-content-wrapper">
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
            <div class="col-md-5">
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
          <button class="btn btn-primary float-right my-3" @click="generate()">
            Approve All
          </button>
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="20%">Basic Info</th>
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
                      class="badge"
                      :class="{
                        'badge-success': stu.lin_status == 'approved',
                        'badge-warning': stu.lin_status == 'pending',
                        'badge-danger': stu.lin_status == 'rejected',
                      }"
                    >
                      {{ stu.lin_status }}
                    </div>
                    <div
                      class="badge"
                      v-if="stu.is_merged == 'true'"
                      :class="{
                        'badge-secondary': stu.is_merged == 'true',
                      }"
                    >
                      Merged Record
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
                          <!-- <button type="button" tabindex="0" class="dropdown-item"
														@click=" $bvModal.show('merge'); current = stu">
														<i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
														<span>Approve LIN Request</span>
													</button>
													<button type="button" tabindex="0" class="dropdown-item"
														@click="reject(); current = stu">
														<i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
														<span>Reject Application</span>
													</button> -->
                          <button
                            type="button"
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
                            <span>Approve LIN</span>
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
              @student-form-approved="refresh()"
            />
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
      currentPg: 1,
    };
  },
  methods: {
    refresh() {
      console.log(12333);
      if (this.currentPg) {
        this.getStudent(this.currentPg);
      } else {
        this.getStudent(false);
      }
    },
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
              route("lin_manager.admin.reject_lin", { id: this.current.id })
            )
            .then((res) => {
              // if (res.data.status) {
              this.$swal("Success", res.data.message, "success");
              this.getStudent(this.currentPg);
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
    getStudent(url = false) {
      this.loading = true;
      let uri = url ? url : route("lin_manager.admin.generate_lin.getstudents");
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
          console.log(66556566);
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
    generate() {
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
              this.route("lin_manager.admin.generate_lin.generate_lin", {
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
  },
  mounted() {
    this.getStudent();
  },
};
</script>

<style></style>
